<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\SportCategory;
use App\Models\VenueSetting;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin CMS overview dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_categories' => SportCategory::count(),
            'active_categories' => SportCategory::where('is_active', true)->count(),
            'total_courts' => Court::count(),
            'available_courts' => Court::where('status', 'available')->count(),
            'active_payment_methods' => PaymentMethod::where('is_active', true)->count(),
            'waiting_verification_bookings' => Booking::where('status', 'waiting_verification')->count(),
            'approved_bookings' => Booking::where('status', 'approved')->count(),
            'total_revenue' => (int) Booking::where('status', 'approved')->sum('total_price'),
        ];

        $venue_setting = VenueSetting::first();
        $recent_bookings = Booking::with(['user', 'court.sport_category', 'payment_method'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'venue_setting', 'recent_bookings'));
    }
}
