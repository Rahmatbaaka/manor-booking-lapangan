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
        $weekend_open = (int) config('booking.operating_hours.weekend.open_hour', 7);
        $weekend_close = (int) config('booking.operating_hours.weekend.close_hour', 22);
        $weekday_hours = config('booking.operating_hours.weekday');
        $weekend_hours = config('booking.operating_hours.weekend');
        $day_rate = (int) config('booking.rates.day_rate', 75000);
        $night_rate = (int) config('booking.rates.night_rate', 100000);
        $night_start_hour = (int) config('booking.rates.night_start_hour', 18);

        $start_time_options = [];
        for ($hour = $weekend_open; $hour < $weekend_close; $hour++) {
            $start_time_options[] = sprintf('%02d:00', $hour);
        }

        $selected_court_id = $request->query('court_id');
        $selected_date = $request->query('date', now()->toDateString());
        $selected_start_time = $request->query('start_time');

        return view('user.booking_create', compact(
            'courts',
            'venue_setting',
            'start_time_options',
            'weekday_hours',
            'weekend_hours',
            'day_rate',
            'night_rate',
            'night_start_hour',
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

        $price_breakdown = $this->booking_service->get_price_breakdown(
            (int) substr($booking->start_time, 0, 2),
            (int) substr($booking->end_time, 0, 2)
        );

        return view('user.booking_payment', compact('booking', 'payment_methods', 'price_breakdown'));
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
        $price_breakdown = $this->booking_service->get_price_breakdown(
            (int) substr($booking->start_time, 0, 2),
            (int) substr($booking->end_time, 0, 2)
        );

        $pdf = Pdf::loadView('user.receipt_pdf', compact('booking', 'venue_setting', 'price_breakdown'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("struk-{$booking->invoice_code}.pdf");
    }
}
