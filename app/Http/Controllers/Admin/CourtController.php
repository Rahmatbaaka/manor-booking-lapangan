<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\SportCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourtController extends Controller
{
    /**
     * Display a listing of courts.
     */
    public function index(): View
    {
        $courts = Court::with('sport_category')
            ->latest()
            ->get();

        return view('admin.courts.index', compact('courts'));
    }

    /**
     * Show the form for creating a new court.
     */
    public function create(): View
    {
        $sport_categories = SportCategory::orderBy('name')->get();

        return view('admin.courts.create', compact('sport_categories'));
    }

    /**
     * Store a newly created court in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated_data = $request->validate([
            'sport_category_id' => ['required', 'exists:sport_categories,id'],
            'court_name' => ['required', 'string', 'max:100'],
            'hourly_rate' => ['required', 'integer', 'min:1000'],
            'facilities' => ['nullable', 'string'],
            'status' => ['required', 'in:available,maintenance'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated_data['image_path'] = $request->file('image')->store('courts', 'public');
        }

        unset($validated_data['image']);

        Court::create($validated_data);

        return redirect()
            ->route('admin.courts.index')
            ->with('success', 'Unit lapangan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified court.
     */
    public function edit(Court $court): View
    {
        $sport_categories = SportCategory::orderBy('name')->get();

        return view('admin.courts.edit', compact('court', 'sport_categories'));
    }

    /**
     * Update the specified court in storage.
     */
    public function update(Request $request, Court $court): RedirectResponse
    {
        $validated_data = $request->validate([
            'sport_category_id' => ['required', 'exists:sport_categories,id'],
            'court_name' => ['required', 'string', 'max:100'],
            'hourly_rate' => ['required', 'integer', 'min:1000'],
            'facilities' => ['nullable', 'string'],
            'status' => ['required', 'in:available,maintenance'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_image') && $court->image_path) {
            Storage::disk('public')->delete($court->image_path);
            $validated_data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($court->image_path) {
                Storage::disk('public')->delete($court->image_path);
            }
            $validated_data['image_path'] = $request->file('image')->store('courts', 'public');
        }

        unset($validated_data['image'], $validated_data['remove_image']);

        $court->update($validated_data);

        return redirect()
            ->route('admin.courts.index')
            ->with('success', 'Unit lapangan berhasil diperbarui.');
    }

    /**
     * Remove the specified court from storage.
     */
    public function destroy(Court $court): RedirectResponse
    {
        if ($court->image_path) {
            Storage::disk('public')->delete($court->image_path);
        }

        $court->delete();

        return redirect()
            ->route('admin.courts.index')
            ->with('success', 'Unit lapangan berhasil dihapus.');
    }
}
