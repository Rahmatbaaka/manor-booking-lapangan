<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtUnavailability;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\VenueSetting;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Mark overdue pending_payment bookings as expired so slots are released.
     */
    public function expire_overdue_bookings(): int
    {
        return Booking::where('status', 'pending_payment')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<=', now())
            ->update(['status' => 'expired']);
    }

    /**
     * Find an overlapping admin unavailability block for the given court, date, and time range.
     */
    public function find_blocking_unavailability(
        int $court_id,
        string $booking_date,
        string $start_time,
        string $end_time,
        bool $lock_for_update = false
    ): ?CourtUnavailability {
        $query = CourtUnavailability::whereDate('unavailable_date', $booking_date)
            ->where(function ($court_query) use ($court_id): void {
                $court_query->whereNull('court_id')
                    ->orWhere('court_id', $court_id);
            })
            ->where('start_time', '<', $end_time)
            ->where('end_time', '>', $start_time);

        if ($lock_for_update) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * Check whether the requested court, date, and time range are free from admin blocks and conflicting bookings.
     */
    public function check_schedule_availability(
        int $court_id,
        string $booking_date,
        string $start_time,
        string $end_time,
        bool $lock_for_update = false
    ): bool {
        if ($this->find_blocking_unavailability($court_id, $booking_date, $start_time, $end_time, $lock_for_update)) {
            return false;
        }

        $query = Booking::where('court_id', $court_id)
            ->whereDate('booking_date', $booking_date)
            ->where(function ($status_query): void {
                $status_query->whereIn('status', ['approved', 'waiting_verification'])
                    ->orWhere(function ($pending_query): void {
                        $pending_query->where('status', 'pending_payment')
                            ->where('payment_deadline', '>', now());
                    });
            })
            ->where('start_time', '<', $end_time)
            ->where('end_time', '>', $start_time);

        if ($lock_for_update) {
            $query->lockForUpdate();
        }

        return ! $query->exists();
    }

    /**
     * Create a new booking inside an atomic database transaction with pessimistic row locking.
     *
     * @param  array{court_id: int|string, booking_date: string, start_time: string, duration_hours: int|string}  $data
     *
     * @throws ValidationException
     */
    public function create_booking(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data): Booking {
            $this->expire_overdue_bookings();

            $court = Court::with('sport_category')
                ->whereKey((int) $data['court_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($court->status !== 'available' || ! $court->sport_category?->is_active) {
                throw ValidationException::withMessages([
                    'court_id' => 'Unit lapangan sedang dalam perawatan (maintenance) atau tidak aktif.',
                ]);
            }

            $booking_date = Carbon::parse($data['booking_date'])->toDateString();
            $duration_hours = (int) $data['duration_hours'];
            $start_carbon = Carbon::createFromFormat('Y-m-d H:i', $booking_date.' '.substr($data['start_time'], 0, 5));
            $end_carbon = $start_carbon->copy()->addHours($duration_hours);

            if ($start_carbon->lt(now()->addHour())) {
                throw ValidationException::withMessages([
                    'start_time' => 'Pemesanan minimal dilakukan 1 jam sebelum waktu mulai main (H-1 jam).',
                ]);
            }

            $venue_setting = VenueSetting::first();
            $open_time = substr((string) ($venue_setting?->open_time ?? '08:00:00'), 0, 5);
            $close_time = substr((string) ($venue_setting?->close_time ?? '22:00:00'), 0, 5);

            $open_carbon = Carbon::createFromFormat('Y-m-d H:i', $booking_date.' '.$open_time);
            $close_carbon = Carbon::createFromFormat('Y-m-d H:i', $booking_date.' '.$close_time);

            if ($start_carbon->lt($open_carbon) || $end_carbon->gt($close_carbon)) {
                throw ValidationException::withMessages([
                    'start_time' => "Jam pemesanan harus berada di dalam jam operasional venue ({$open_time} – {$close_time} WIB).",
                ]);
            }

            $start_time_sql = $start_carbon->format('H:i:s');
            $end_time_sql = $end_carbon->format('H:i:s');

            $blocking_unavailability = $this->find_blocking_unavailability(
                $court->id,
                $booking_date,
                $start_time_sql,
                $end_time_sql,
                lock_for_update: true
            );

            if ($blocking_unavailability) {
                throw ValidationException::withMessages([
                    'start_time' => "Jadwal pada jam tersebut diblokir oleh Admin ({$blocking_unavailability->reason}).",
                ]);
            }

            $is_available = $this->check_schedule_availability(
                $court->id,
                $booking_date,
                $start_time_sql,
                $end_time_sql,
                lock_for_update: true
            );

            if (! $is_available) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal pada unit lapangan dan rentang jam tersebut sudah terbooking atau sedang menunggu pembayaran.',
                ]);
            }

            return Booking::create([
                'invoice_code' => $this->generate_unique_invoice_code(),
                'user_id' => $user->id,
                'court_id' => $court->id,
                'booking_date' => $booking_date,
                'start_time' => $start_time_sql,
                'end_time' => $end_time_sql,
                'duration_hours' => $duration_hours,
                'total_price' => $court->hourly_rate * $duration_hours,
                'status' => 'pending_payment',
                'payment_deadline' => now()->addMinutes(30),
            ]);
        });
    }

    /**
     * Save the selected payment method and uploaded transfer proof, transitioning status to waiting_verification.
     *
     * @throws ValidationException
     */
    public function submit_payment_proof(
        Booking $booking,
        PaymentMethod $payment_method,
        UploadedFile $proof_file
    ): Booking {
        return DB::transaction(function () use ($booking, $payment_method, $proof_file): Booking {
            $locked_booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked_booking->status !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'payment_proof' => 'Pesanan ini tidak lagi berada pada status menunggu pembayaran.',
                ]);
            }

            if ($locked_booking->payment_deadline && $locked_booking->payment_deadline->isPast()) {
                $locked_booking->update(['status' => 'expired']);

                throw ValidationException::withMessages([
                    'payment_proof' => 'Batas waktu pembayaran (30 menit) telah berakhir. Silakan buat pemesanan ulang.',
                ]);
            }

            if (! $payment_method->is_active) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Metode pembayaran yang dipilih sudah tidak aktif.',
                ]);
            }

            $stored_path = $proof_file->store('payment_proofs', 'public');

            if ($locked_booking->payment_proof_path) {
                Storage::disk('public')->delete($locked_booking->payment_proof_path);
            }

            $locked_booking->update([
                'payment_method_id' => $payment_method->id,
                'payment_proof_path' => $stored_path,
                'status' => 'waiting_verification',
            ]);

            return $locked_booking->fresh(['user', 'court.sport_category', 'payment_method']);
        });
    }

    /**
     * Approve a booking awaiting verification after admin checks the payment proof.
     *
     * @throws ValidationException
     */
    public function approve_booking(Booking $booking, User $admin, ?string $admin_note = null): Booking
    {
        return DB::transaction(function () use ($booking, $admin, $admin_note): Booking {
            $locked_booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked_booking->status !== 'waiting_verification') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pesanan berstatus menunggu verifikasi yang dapat di-ACC.',
                ]);
            }

            $has_approved_conflict = Booking::where('court_id', $locked_booking->court_id)
                ->whereKeyNot($locked_booking->id)
                ->whereDate('booking_date', $locked_booking->booking_date->toDateString())
                ->where('status', 'approved')
                ->where('start_time', '<', $locked_booking->end_time)
                ->where('end_time', '>', $locked_booking->start_time)
                ->lockForUpdate()
                ->exists();

            if ($has_approved_conflict) {
                throw ValidationException::withMessages([
                    'status' => 'Terdapat jadwal approved lain yang bentrok pada slot waktu ini.',
                ]);
            }

            $locked_booking->update([
                'status' => 'approved',
                'admin_note' => $admin_note,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $locked_booking->fresh(['user', 'court.sport_category', 'payment_method', 'verifier']);
        });
    }

    /**
     * Reject a booking and release the reserved schedule slot.
     *
     * @throws ValidationException
     */
    public function reject_booking(Booking $booking, User $admin, string $admin_note): Booking
    {
        return DB::transaction(function () use ($booking, $admin, $admin_note): Booking {
            $locked_booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked_booking->status, ['waiting_verification', 'pending_payment'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan dengan status saat ini tidak dapat ditolak.',
                ]);
            }

            $locked_booking->update([
                'status' => 'rejected',
                'admin_note' => $admin_note,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $locked_booking->fresh(['user', 'court.sport_category', 'payment_method', 'verifier']);
        });
    }

    /**
     * Generate a unique invoice code in MNR-YYYYMMDD-XXXX format.
     */
    private function generate_unique_invoice_code(): string
    {
        $date_prefix = 'MNR-'.now()->format('Ymd').'-';
        $today_count = Booking::where('invoice_code', 'like', $date_prefix.'%')->count() + 1;

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $sequence = str_pad((string) ($today_count + $attempt), 4, '0', STR_PAD_LEFT);
            $candidate = $date_prefix.$sequence;

            if (! Booking::where('invoice_code', $candidate)->exists()) {
                return $candidate;
            }
        }

        return $date_prefix.Str::upper(Str::random(4));
    }
}
