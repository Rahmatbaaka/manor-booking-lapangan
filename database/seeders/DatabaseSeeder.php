<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\VenueSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@manor.test']);
        $admin->forceFill([
            'name' => 'Admin Manor',
            'phone_number' => '081234567890',
            'role' => 'admin',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ])->save();

        $user = User::firstOrNew(['email' => 'user@manor.test']);
        $user->forceFill([
            'name' => 'User Penyewa',
            'phone_number' => '081298765432',
            'role' => 'user',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ])->save();

        VenueSetting::updateOrCreate(
            ['venue_name' => 'Manor Booking Lapangan'],
            [
                'description' => 'Pusat reservasi dan informasi lapangan olahraga resmi yang dikelola oleh Manajemen Olahraga — Fakultas Ilmu Keolahragaan dan Kesehatan (FIKK), Universitas Negeri Surabaya.',
                'address' => 'Kampus UNESA Lidah Wetan, Jl. Lidah Wetan, Kec. Lakarsantri, Surabaya, Jawa Timur 60213',
                'google_maps_url' => 'https://maps.google.com/?q=FIKK+UNESA+Lidah+Wetan+Surabaya',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'contact_whatsapp' => '6281234567890',
            ]
        );

        $basket_category = SportCategory::updateOrCreate(
            ['slug' => 'basket'],
            [
                'name' => 'Basket',
                'description' => 'Lapangan bola basket standar kompetensi dengan fasilitas ring FIBA dan pencahayaan optimal.',
                'is_active' => true,
            ]
        );

        $basket_courts = [
            [
                'court_name' => 'Lapangan Basket A',
                'hourly_rate' => 100000,
                'facilities' => 'Ring Standar FIBA, Papan Skor Digital, Lampu Sorot LED, Tribun Penonton',
                'image_path' => null,
                'status' => 'available',
            ],
            [
                'court_name' => 'Lapangan Basket B',
                'hourly_rate' => 100000,
                'facilities' => 'Ring Standar FIBA, Lampu Sorot LED, Area Bangku Cadangan, Lantai Plester Halus',
                'image_path' => null,
                'status' => 'available',
            ],
        ];

        foreach ($basket_courts as $court_data) {
            Court::updateOrCreate(
                [
                    'sport_category_id' => $basket_category->id,
                    'court_name' => $court_data['court_name'],
                ],
                $court_data
            );
        }

        $payment_methods = [
            [
                'provider_name' => 'Transfer Bank',
                'account_number' => '880012345678',
                'account_holder_name' => 'Manor Booking Lapangan',
                'is_active' => true,
            ],
            [
                'provider_name' => 'GoPay',
                'account_number' => '081234567890',
                'account_holder_name' => 'Manor Booking Lapangan',
                'is_active' => true,
            ],
            [
                'provider_name' => 'ShopeePay',
                'account_number' => '081234567890',
                'account_holder_name' => 'Manor Booking Lapangan',
                'is_active' => true,
            ],
        ];

        foreach ($payment_methods as $payment_method_data) {
            PaymentMethod::updateOrCreate(
                ['provider_name' => $payment_method_data['provider_name']],
                $payment_method_data
            );
        }
    }
}
