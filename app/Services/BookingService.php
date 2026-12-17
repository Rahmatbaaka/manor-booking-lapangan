<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtUnavailability;
use App\Models\PaymentMethod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Get operating hours for the given date (Mon-Fri 15:00-22:00, Sat-Sun 07:00-22:00).
     *
     * @return array{open_hour: int, close_hour: int, open_time: string, close_time: string, is_weekend: bool}
     */
    public function get_operating_hours(Carbon $date): array
    {
        $is_weekend = $date->isWeekend();
        $schedule = config('booking.operating_hours.'.($is_weekend ? 'weekend' : 'weekday'));

        $open_hour = (int) ($schedule['open_hour'] ?? ($is_weekend ? 7 : 15));
        $close_hour = (int) ($schedule['close_hour'] ?? 22);

        return [
            'open_hour' => $open_hour,
            'close_hour' => $close_hour,
            'open_time' => sprintf('%02d:00', $open_hour),
            'close_time' => sprintf('%02d:00', $close_hour),
            'is_weekend' => $is_weekend,
        ];
    }

    /**
     * Get the hourly rate for a specific starting hour (07:00-18:00 = 75.000, 18:00-22:00 = 100.000).
     */
    public function get_slot_price(int $hour): int
    {
        $night_start_hour = (int) config('booking.rates.night_start_hour', 18);
        $day_rate = (int) config('booking.rates.day_rate', 75000);
        $night_rate = (int) config('booking.rates.night_rate', 100000);

        return $hour >= $night_start_hour ? $night_rate : $day_rate;
    }

    /**
     * Calculate total booking price iteratively per hour across day and night boundaries.
     */
    public function calculate_booking_price(int $start_hour, int $end_hour): int
    {
        $total_price = 0;

        for ($hour = $start_hour; $hour < $end_hour; $hour++) {
            $total_price += $this->get_slot_price($hour);
        }

        return $total_price;
    }

    /**
     * Get a detailed day/night hour and subtotal breakdown for a booking time range.
     *
     * @return array{day_hours: int, night_hours: int, day_rate: int, night_rate: int, day_subtotal: int, night_subtotal: int, total_price: int}
     */
    public function get_price_breakdown(int $start_hour, int $end_hour): array
    {
        $night_start_hour = (int) config('booking.rates.night_start_hour', 18);
        $day_rate = (int) config('booking.rates.day_rate', 75000);
        $night_rate = (int) config('booking.rates.night_rate', 100000);

        $day_hours = 0;
        $night_hours = 0;

        for ($hour = $start_hour; $hour < $end_hour; $hour++) {
            if ($hour >= $night_start_hour) {
                $night_hours++;
            } else {
                $day_hours++;
            }
        }

        $day_subtotal = $day_hours * $day_rate;
        $night_subtotal = $night_hours * $night_rate;

        return [
            'day_hours' => $day_hours,
            'night_hours' => $night_hours,
            'day_rate' => $day_rate,
            'night_rate' => $night_rate,
            'day_subtotal' => $day_subtotal,
            'night_subtotal' => $night_subtotal,
            'total_price' => $day_subtotal + $night_subtotal,
        ];
    }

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
        bool $lock_for_update = false,
        ?int $exclude_booking_id = null
    ): bool {
        if ($this->find_blocking_unavailability($court_id, $booking_date, $start_time, $end_time, $lock_for_update)) {
            return false;
        }

        $query = Booking::where('court_id', $court_id)
            ->whereDate('booking_date', $booking_date)
            ->when($exclude_booking_id, fn ($q) => $q->whereKeyNot($exclude_booking_id))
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
                ->where('id', (int) $data['court_id'])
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

            if ($start_carbon->minute !== 0) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jam mulai pemesanan harus berupa jam bulat (menit 00).',
                ]);
            }

            if ($start_carbon->lt(now()->addHour())) {
                throw ValidationException::withMessages([
                    'start_time' => 'Pemesanan minimal dilakukan 1 jam sebelum waktu mulai main (H-1 jam).',
                ]);
            }

            $operating_hours = $this->get_operating_hours($start_carbon);
            $start_hour = $start_carbon->hour;
            $end_hour = $start_hour + $duration_hours;

            if ($start_hour < $operating_hours['open_hour'] || $end_hour > $operating_hours['close_hour']) {
                throw ValidationException::withMessages([
                    'start_time' => "Jam pemesanan harus berada di dalam jam operasional hari tersebut ({$operating_hours['open_time']} – {$operating_hours['close_time']} WIB).",
                ]);
            }

            $start_time_sql = sprintf('%02d:00:00', $start_hour);
            $end_time_sql = sprintf('%02d:00:00', $end_hour);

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

            $total_price = $this->calculate_booking_price($start_hour, $end_hour);
            $deadline_minutes = (int) config('booking.payment_deadline_minutes', 30);

            return Booking::create([
                'invoice_code' => $this->generate_unique_invoice_code(),
                'user_id' => $user->id,
                'court_id' => $court->id,
                'booking_date' => $booking_date,
                'start_time' => $start_time_sql,
                'end_time' => $end_time_sql,
                'duration_hours' => $duration_hours,
                'total_price' => $total_price,
                'status' => 'pending_payment',
                'payment_deadline' => now()->addMinutes($deadline_minutes),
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
        $this->expire_overdue_bookings();

        return DB::transaction(function () use ($booking, $payment_method, $proof_file): Booking {
            $locked_booking = Booking::where('id', $booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            Court::where('id', $locked_booking->court_id)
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

            $is_slot_still_available = $this->check_schedule_availability(
                $locked_booking->court_id,
                $locked_booking->booking_date->toDateString(),
                $locked_booking->start_time,
                $locked_booking->end_time,
                lock_for_update: true,
                exclude_booking_id: $locked_booking->id
            );

            if (! $is_slot_still_available) {
                throw ValidationException::withMessages([
                    'payment_proof' => 'Slot jadwal ini sudah diambil oleh pengguna lain atau diblokir Admin.',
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
            $locked_booking = Booking::where('id', $booking->id)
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
            $locked_booking = Booking::where('id', $booking->id)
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
