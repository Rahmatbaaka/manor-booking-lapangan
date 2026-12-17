<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\VenueSetting;
use App\Services\BookingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly BookingService $booking_service) {}

    /**
     * Display all bookings with status filters and search.
     */
    public function index(Request $request): View
    {
        $this->booking_service->expire_overdue_bookings();

        $selected_status = $request->query('status');
        $search_query = trim((string) $request->query('q', ''));

        $bookings = Booking::with(['user', 'court.sport_category', 'payment_method', 'verifier'])
            ->when($selected_status, fn ($query) => $query->where('status', $selected_status))
            ->when($search_query !== '', function ($query) use ($search_query): void {
                $query->where(function ($sub_query) use ($search_query): void {
                    $sub_query->where('invoice_code', 'like', "%{$search_query}%")
                        ->orWhereHas('user', fn ($user_query) => $user_query->where('name', 'like', "%{$search_query}%"));
                });
            })
            ->latest()
            ->get();

        $status_counts = [
            'all' => Booking::count(),
            'waiting_verification' => Booking::where('status', 'waiting_verification')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'pending_payment' => Booking::where('status', 'pending_payment')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
            'expired' => Booking::where('status', 'expired')->count(),
        ];

        return view('admin.bookings.index', compact(
            'bookings',
            'selected_status',
            'search_query',
            'status_counts'
        ));
    }

    /**
     * Show detailed booking view with payment proof preview and verification actions.
     */
    public function show(Booking $booking): View
    {
        $this->booking_service->expire_overdue_bookings();

        $booking->refresh()->load(['user', 'court.sport_category', 'payment_method', 'verifier']);
        $price_breakdown = $this->booking_service->get_price_breakdown(
            (int) substr($booking->start_time, 0, 2),
            (int) substr($booking->end_time, 0, 2)
        );

        return view('admin.bookings.show', compact('booking', 'price_breakdown'));
    }

    /**
     * Approve a booking waiting for payment verification.
     */
    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $validated_data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->booking_service->approve_booking(
            $booking,
            $request->user(),
            $validated_data['admin_note'] ?? null
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', "Booking {$booking->invoice_code} berhasil di-ACC. Struk PDF kini dapat diunduh oleh penyewa.");
    }

    /**
     * Reject a booking with an admin note and release the time slot.
     */
    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $validated_data = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $this->booking_service->reject_booking(
            $booking,
            $request->user(),
            $validated_data['admin_note']
        );

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', "Booking {$booking->invoice_code} telah ditolak dan slot jadwal dibuka kembali.");
    }

    /**
     * Download the PDF receipt for an approved booking from the admin panel.
     */
    public function download_receipt(Booking $booking): Response
    {
        if ($booking->status !== 'approved') {
            abort(403, 'Struk hanya tersedia untuk booking berstatus approved.');
        }

        $booking->load(['user', 'court.sport_category', 'payment_method', 'verifier']);
        $venue_setting = VenueSetting::first();
        $price_breakdown = $this->booking_service->get_price_breakdown(
            (int) substr($booking->start_time, 0, 2),
            (int) substr($booking->end_time, 0, 2)
        );

        $pdf = Pdf::loadView('user.receipt_pdf', compact('booking', 'venue_setting', 'price_breakdown'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("struk-{$booking->invoice_code}.pdf");
    }
}
