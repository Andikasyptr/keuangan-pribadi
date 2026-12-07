<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD');

        $user = User::firstOrNew(['email' => $email]);

        // Password hanya diisi saat akun baru, jadi menjalankan seeder
        // berulang tidak mereset password admin yang sudah ada.
        if (! $user->exists) {
            if (blank($password)) {
                $this->command?->error('ADMIN_PASSWORD belum diisi di .env, seeder dibatalkan.');

                return;
            }

            $user->password = $password; // di-hash otomatis oleh cast 'hashed'
        }

        $user->name = $user->name ?: 'Admin';
        $user->email_verified_at ??= now();

        // role & plan tidak ada di #[Fillable], jadi diisi lewat forceFill()
        $user->forceFill([
            'role' => 'admin',
            'plan' => 'premium',
        ])->save();

        $this->command?->info("Admin siap: {$user->email}");
    }
}