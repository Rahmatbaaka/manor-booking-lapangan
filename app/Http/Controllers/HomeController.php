<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtUnavailability;
use App\Models\SportCategory;
use App\Models\VenueSetting;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly BookingService $booking_service) {}
    /**
     * Display the public landing page with venue info, courts, and daily schedule matrix.
     */
    public function index(Request $request): View
    {
        $selected_date = $this->resolve_selected_date($request->query('date'));
        $selected_category_slug = $request->query('category');

        $venue_setting = VenueSetting::first();

        $sport_categories = SportCategory::where('is_active', true)
            ->withCount([
                'courts' => fn ($query) => $query->where('status', 'available'),
            ])
            ->orderBy('name')
            ->get();

        $all_active_courts = Court::with('sport_category')
            ->whereHas('sport_category', fn ($query) => $query->where('is_active', true))
            ->orderBy('sport_category_id')
            ->orderBy('court_name')
            ->get();

        $courts = $selected_category_slug
            ? $all_active_courts->filter(
                fn (Court $court) => $court->sport_category?->slug === $selected_category_slug
            )->values()
            : $all_active_courts;

        $time_slots = $this->build_hourly_time_slots($selected_date);

        [$schedule_matrix, $blocked_reasons] = $this->build_schedule_matrix(
            $all_active_courts,
            $selected_date,
            $time_slots
        );

        $available_courts_count = $all_active_courts->where('status', 'available')->count();
        $min_hourly_rate = (int) config('booking.rates.day_rate', 75000);
        $night_hourly_rate = (int) config('booking.rates.night_rate', 100000);

        return view('public.home', compact(
            'venue_setting',
            'sport_categories',
            'courts',
            'all_active_courts',
            'selected_date',
            'selected_category_slug',
            'time_slots',
            'schedule_matrix',
            'blocked_reasons',
            'available_courts_count',
            'min_hourly_rate',
            'night_hourly_rate'
        ));
    }

    /**
     * Parse and validate the requested schedule date, defaulting to today.
     */
    private function resolve_selected_date(mixed $raw_date): string
    {
        if (is_string($raw_date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw_date) === 1) {
            try {
                return Carbon::createFromFormat('Y-m-d', $raw_date)->toDateString();
            } catch (\Throwable) {
                return now()->toDateString();
            }
        }

        return now()->toDateString();
    }

    /**
     * Generate 1-hour time slots based on weekday/weekend operating hours and day/night rates.
     *
     * @return array<int, array{start: string, end: string, label: string, price: int, price_label: string}>
     */
    private function build_hourly_time_slots(string $selected_date): array
    {
        $operating_hours = $this->booking_service->get_operating_hours(Carbon::parse($selected_date));
        $open_hour = $operating_hours['open_hour'];
        $close_hour = $operating_hours['close_hour'];

        $slots = [];

        for ($hour = $open_hour; $hour < $close_hour; $hour++) {
            $start_time = sprintf('%02d:00:00', $hour);
            $end_time = sprintf('%02d:00:00', $hour + 1);
            $price = $this->booking_service->get_slot_price($hour);

            $slots[] = [
                'start' => $start_time,
                'end' => $end_time,
                'label' => sprintf('%02d:00', $hour),
                'price' => $price,
                'price_label' => ($price / 1000).'k',
            ];
        }

        return $slots;
    }

    /**
     * Build availability status and admin block reasons per court and hourly slot for the selected date.
     *
     * @param  \Illuminate\Support\Collection<int, Court>  $courts
     * @param  array<int, array{start: string, end: string, label: string}>  $time_slots
     * @return array{0: array<int, array<string, string>>, 1: array<int, array<string, string>>}
     */
    private function build_schedule_matrix($courts, string $selected_date, array $time_slots): array
    {
        $court_ids = $courts->pluck('id')->all();
        $min_booking_time = now()->addHour();

        $active_bookings = empty($court_ids)
            ? collect()
            : Booking::whereIn('court_id', $court_ids)
                ->whereDate('booking_date', $selected_date)
                ->where(function ($query): void {
                    $query->whereIn('status', ['approved', 'waiting_verification'])
                        ->orWhere(function ($pending_query): void {
                            $pending_query->where('status', 'pending_payment')
                                ->where('payment_deadline', '>', now());
                        });
                })
                ->get(['court_id', 'start_time', 'end_time', 'status'])
                ->groupBy('court_id');

        $unavailabilities = CourtUnavailability::whereDate('unavailable_date', $selected_date)
            ->get(['court_id', 'start_time', 'end_time', 'reason']);

        $matrix = [];
        $blocked_reasons = [];

        foreach ($courts as $court) {
            $court_bookings = $active_bookings->get($court->id, collect());
            $court_blocks = $unavailabilities->filter(
                fn (CourtUnavailability $block) => $block->court_id === null || $block->court_id === $court->id
            );

            foreach ($time_slots as $slot) {
                if ($court->status === 'maintenance') {
                    $matrix[$court->id][$slot['start']] = 'maintenance';

                    continue;
                }

                $overlapping_block = $court_blocks->first(
                    fn (CourtUnavailability $block) => $block->start_time < $slot['end'] && $block->end_time > $slot['start']
                );

                if ($overlapping_block) {
                    $matrix[$court->id][$slot['start']] = 'blocked';
                    $blocked_reasons[$court->id][$slot['start']] = $overlapping_block->reason;

                    continue;
                }

                $overlapping_bookings = $court_bookings->filter(
                    fn (Booking $booking) => $booking->start_time < $slot['end'] && $booking->end_time > $slot['start']
                );

                if ($overlapping_bookings->contains('status', 'approved')) {
                    $matrix[$court->id][$slot['start']] = 'booked';

                    continue;
                }

                if ($overlapping_bookings->contains('status', 'waiting_verification')) {
                    $matrix[$court->id][$slot['start']] = 'pending';

                    continue;
                }

                if ($overlapping_bookings->contains('status', 'pending_payment')) {
                    $matrix[$court->id][$slot['start']] = 'waiting_payment';

                    continue;
                }

                $slot_start_carbon = Carbon::createFromFormat('Y-m-d H:i:s', $selected_date.' '.$slot['start']);

                if ($slot_start_carbon->lt($min_booking_time)) {
                    $matrix[$court->id][$slot['start']] = 'closed';
                } else {
                    $matrix[$court->id][$slot['start']] = 'available';
                }
            }
        }

        return [$matrix, $blocked_reasons];
    }
}
