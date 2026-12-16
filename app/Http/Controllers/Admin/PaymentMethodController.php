<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of payment methods.
     */
    public function index(): View
    {
        $payment_methods = PaymentMethod::latest()->get();

        return view('admin.payment_methods.index', compact('payment_methods'));
    }

    /**
     * Show the form for creating a new payment method.
     */
    public function create(): View
    {
        return view('admin.payment_methods.create');
    }

    /**
     * Store a newly created payment method in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated_data = $request->validate([
            'provider_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder_name' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated_data['is_active'] = $request->boolean('is_active');

        PaymentMethod::create($validated_data);

        return redirect()
            ->route('admin.payment_methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified payment method.
     */
    public function edit(PaymentMethod $payment_method): View
    {
        return view('admin.payment_methods.edit', compact('payment_method'));
    }

    /**
     * Update the specified payment method in storage.
     */
    public function update(Request $request, PaymentMethod $payment_method): RedirectResponse
    {
        $validated_data = $request->validate([
            'provider_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder_name' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated_data['is_active'] = $request->boolean('is_active');

        $payment_method->update($validated_data);

        return redirect()
            ->route('admin.payment_methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified payment method from storage.
     */
    public function destroy(PaymentMethod $payment_method): RedirectResponse
    {
        $payment_method->delete();

        return redirect()
            ->route('admin.payment_methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
