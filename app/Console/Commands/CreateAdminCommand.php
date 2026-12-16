<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create 
                            {--name= : Nama lengkap admin} 
                            {--email= : Email login admin} 
                            {--password= : Password admin} 
                            {--phone= : Nomor WhatsApp admin}';

    protected $description = 'Membuat atau memperbarui akun dengan role admin';

    public function handle(): int
    {
        $admin_name = $this->option('name') ?: $this->ask('Masukkan nama admin');
        $admin_email = $this->option('email') ?: $this->ask('Masukkan email admin');
        $admin_password = $this->option('password') ?: $this->secret('Masukkan password admin');
        $phone_number = $this->option('phone') ?: $this->ask('Masukkan nomor WhatsApp (opsional)', '081234567890');

        $user = User::firstOrNew(['email' => $admin_email]);
        $user->forceFill([
            'name' => $admin_name,
            'phone_number' => $phone_number,
            'role' => 'admin',
            'email_verified_at' => $user->email_verified_at ?? now(),
            'password' => Hash::make($admin_password),
        ])->save();

        $this->info("Akun admin berhasil dibuat: {$user->name} ({$user->email})");

        return self::SUCCESS;
    }
}