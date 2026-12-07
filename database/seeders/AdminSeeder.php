<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'admin@keuanganku.com']);

        $user->name = 'Administrator';
        $user->password = 'Admin#Keuanganku2026'; // di-hash otomatis oleh cast 'hashed'
        $user->email_verified_at ??= now();

        $user->forceFill([
            'role'            => 'admin',
            'plan'            => 'pro',
            'plan_expires_at' => null,
        ])->save();

        $this->command?->info("Admin siap: {$user->email}");
    }
}