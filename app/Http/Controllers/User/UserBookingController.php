<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UploadPaymentProofRequest;
use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\VenueSetting;
use App\Services\BookingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class UserBookingController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly BookingService $booking_service) {}

    /**
     * Display the authenticated user's booking history.
     */
    public function index(Request $request): View
    {
        $this->booking_service->expire_overdue_bookings();

        $bookings = Booking::with(['court.sport_category', 'payment_method', 'verifier'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('user.booking_history', compact('bookings'));
    }

    /**
     * Show the court booking creation form.
     */
    public function create(Request $request): View
    {
        $courts = Court::with('sport_category')
            ->where('status', 'available')
            ->whereHas('sport_category', fn ($query) => $query->where('is_active', true))
            ->orderBy('sport_category_id')
            ->orderBy('court_name')
            ->get();

        $venue_setting = VenueSetting::first();
        $open_hour = (int) substr((string) ($venue_setting?->open_time ?? '08:00:00'), 0, 2);
        $close_hour = (int) substr((string) ($venue_setting?->close_time ?? '22:00:00'), 0, 2);

        if ($close_hour <= $open_hour) {
            $open_hour = 8;
            $close_hour = 22;
        }

        $start_time_options = [];
        for ($hour = $open_hour; $hour < $close_hour; $hour++) {
            $start_time_options[] = sprintf('%02d:00', $hour);
        }

        $selected_court_id = $request->query('court_id');
        $selected_date = $request->query('date', now()->toDateString());
        $selected_start_time = $request->query('start_time');

        return view('user.booking_create', compact(
            'courts',
            'venue_setting',
            'start_time_options',
            'selected_court_id',
            'selected_date',
            'selected_start_time'
        ));
    }

    /**
     * Store a newly created booking and redirect to the payment page.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = $this->booking_service->create_booking(
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('user.bookings.payment', $booking)
            ->with('success', "Pesanan {$booking->invoice_code} berhasil dibuat. Silakan lakukan pembayaran dan unggah bukti transfer sebelum batas waktu berakhir.");
    }

    /**
     * Display the payment method selection and proof upload page.
     */
    public function payment(Request $request, Booking $booking): View
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $this->booking_service->expire_overdue_bookings();
        $booking->refresh()->load(['court.sport_category', 'payment_method']);

        $payment_methods = PaymentMethod::where('is_active', true)
            ->orderBy('provider_name')
            ->get();

        return view('user.booking_payment', compact('booking', 'payment_methods'));
    }

    /**
     * Save the selected payment method and uploaded transfer proof.
     */
    public function upload_payment(UploadPaymentProofRequest $request, Booking $booking): RedirectResponse
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $payment_method = PaymentMethod::findOrFail($request->validated('payment_method_id'));

        $this->booking_service->submit_payment_proof(
            $booking,
            $payment_method,
            $request->file('payment_proof')
        );

        return redirect()
            ->route('user.bookings.index')
            ->with('success', 'Bukti pembayaran berhasil diunggah. Pesanan Anda sedang menunggu verifikasi Admin.');
    }

    /**
     * Download the official PDF receipt after the booking is approved.
     */
    public function download_receipt(Request $request, Booking $booking): Response
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke struk pesanan ini.');
        }

        if ($booking->status !== 'approved') {
            abort(403, 'Struk pembayaran hanya dapat diunduh setelah status booking disetujui (approved).');
        }

        $booking->load(['user', 'court.sport_category', 'payment_method', 'verifier']);
        $venue_setting = VenueSetting::first();

        $pdf = Pdf::loadView('user.receipt_pdf', compact('booking', 'venue_setting'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("struk-{$booking->invoice_code}.pdf");
    }
}
