<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SportCategoryController extends Controller
{
    /**
     * Display a listing of sport categories.
     */
    public function index(): View
    {
        $sport_categories = SportCategory::withCount('courts')
            ->latest()
            ->get();

        return view('admin.sport_categories.index', compact('sport_categories'));
    }

    /**
     * Show the form for creating a new sport category.
     */
    public function create(): View
    {
        return view('admin.sport_categories.create');
    }

    /**
     * Store a newly created sport category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $raw_slug = $request->input('slug') ?: $request->input('name');
        $request->merge([
            'slug' => Str::slug((string) $raw_slug),
        ]);

        $validated_data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'unique:sport_categories,slug'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated_data['is_active'] = $request->boolean('is_active');

        SportCategory::create($validated_data);

        return redirect()
            ->route('admin.sport_categories.index')
            ->with('success', 'Kategori olahraga berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified sport category.
     */
    public function edit(SportCategory $sport_category): View
    {
        return view('admin.sport_categories.edit', compact('sport_category'));
    }

    /**
     * Update the specified sport category in storage.
     */
    public function update(Request $request, SportCategory $sport_category): RedirectResponse
    {
        $raw_slug = $request->input('slug') ?: $request->input('name');
        $request->merge([
            'slug' => Str::slug((string) $raw_slug),
        ]);

        $validated_data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('sport_categories', 'slug')->ignore($sport_category->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated_data['is_active'] = $request->boolean('is_active');

        $sport_category->update($validated_data);

        return redirect()
            ->route('admin.sport_categories.index')
            ->with('success', 'Kategori olahraga berhasil diperbarui.');
    }

    /**
     * Remove the specified sport category and clean up any child court images.
     */
    public function destroy(SportCategory $sport_category): RedirectResponse
    {
        $court_image_paths = $sport_category->courts()
            ->whereNotNull('image_path')
            ->pluck('image_path');

        foreach ($court_image_paths as $image_path) {
            Storage::disk('public')->delete($image_path);
        }

        $sport_category->delete();

        return redirect()
            ->route('admin.sport_categories.index')
            ->with('success', 'Kategori olahraga beserta unit lapangan terkait berhasil dihapus.');
    }
}
