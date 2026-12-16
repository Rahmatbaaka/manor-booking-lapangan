<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\CourtUnavailability;
use App\Models\VenueSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourtUnavailabilityController extends Controller
{
    /**
     * Display a listing of admin schedule blocks.
     */
    public function index(): View
    {
        $unavailabilities = CourtUnavailability::with(['court.sport_category', 'creator'])
            ->orderByDesc('unavailable_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.unavailabilities.index', compact('unavailabilities'));
    }

    /**
     * Show the form for creating a new schedule unavailability block.
     */
    public function create(): View
    {
        $courts = Court::with('sport_category')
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

        $time_options = [];
        for ($hour = $open_hour; $hour <= $close_hour; $hour++) {
            $time_options[] = sprintf('%02d:00', $hour);
        }

        return view('admin.unavailabilities.create', compact('courts', 'time_options'));
    }

    /**
     * Store a newly created schedule unavailability block.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'court_id' => $request->input('court_id') ?: null,
            'start_time' => substr((string) $request->input('start_time'), 0, 5),
            'end_time' => substr((string) $request->input('end_time'), 0, 5),
        ]);

        $validated_data = $request->validate([
            'court_id' => ['nullable', 'integer', 'exists:courts,id'],
            'unavailable_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['required', 'string', 'max:150'],
        ]);

        $validated_data['start_time'] .= ':00';
        $validated_data['end_time'] .= ':00';
        $validated_data['created_by'] = $request->user()->id;

        CourtUnavailability::create($validated_data);

        return redirect()
            ->route('admin.unavailabilities.index')
            ->with('success', 'Jadwal blokir / kegiatan berhasil ditambahkan.');
    }

    /**
     * Remove the specified schedule unavailability block.
     */
    public function destroy(CourtUnavailability $unavailability): RedirectResponse
    {
        $unavailability->delete();

        return redirect()
            ->route('admin.unavailabilities.index')
            ->with('success', 'Blokir jadwal berhasil dihapus dan slot dibuka kembali.');
    }
}
