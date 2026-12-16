<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VenueSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VenueSettingController extends Controller
{
    /**
     * Show the venue settings edit form.
     */
    public function edit(): View
    {
        $venue_setting = VenueSetting::first() ?? new VenueSetting([
            'venue_name' => 'Manor Booking Lapangan',
            'open_time' => '08:00',
            'close_time' => '22:00',
        ]);

        return view('admin.venue_settings', compact('venue_setting'));
    }

    /**
     * Update the venue profile, address, Google Maps URL, and operational hours.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'open_time' => substr((string) $request->input('open_time'), 0, 5),
            'close_time' => substr((string) $request->input('close_time'), 0, 5),
        ]);

        $validated_data = $request->validate([
            'venue_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'google_maps_url' => ['nullable', 'url', 'max:1000'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'contact_whatsapp' => ['nullable', 'string', 'max:20'],
        ]);

        $validated_data['open_time'] .= ':00';
        $validated_data['close_time'] .= ':00';

        $venue_setting = VenueSetting::first();

        if ($venue_setting) {
            $venue_setting->update($validated_data);
        } else {
            VenueSetting::create($validated_data);
        }

        return redirect()
            ->route('admin.venue_settings.edit')
            ->with('success', 'Profil dan pengaturan lokasi venue berhasil diperbarui.');
    }
}
