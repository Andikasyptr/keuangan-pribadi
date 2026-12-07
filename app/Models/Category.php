<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'bucket', 'color'];

    public const BUCKETS = [
        'needs'   => 'Kebutuhan Pokok',
        'wants'   => 'Keinginan',
        'savings' => 'Tabungan & Investasi',
        'debt'    => 'Cicilan & Utang',
    ];

    public function transactions() { return $this->hasMany(Transaction::class); }
    public function budgets()      { return $this->hasMany(Budget::class); }

    /** Kategori bawaan saat user baru mendaftar. */
    public static function seedDefaults(User $user): void
    {
        $rows = [
            ['Gaji', 'income', null, '#10b981'],
            ['Bonus & THR', 'income', null, '#14b8a6'],
            ['Usaha / Freelance', 'income', null, '#06b6d4'],
            ['Hasil Investasi', 'income', null, '#84cc16'],

            ['Makanan & Kebutuhan Dapur', 'expense', 'needs', '#f59e0b'],
            ['Sewa / KPR', 'expense', 'needs', '#f97316'],
            ['Listrik, Air & Internet', 'expense', 'needs', '#eab308'],
            ['Transportasi', 'expense', 'needs', '#fb923c'],
            ['Kesehatan & Asuransi', 'expense', 'needs', '#ef4444'],
            ['Pendidikan', 'expense', 'needs', '#a855f7'],
            ['Zakat & Donasi', 'expense', 'needs', '#78716c'],

            ['Makan di Luar', 'expense', 'wants', '#ec4899'],
            ['Hiburan & Langganan', 'expense', 'wants', '#d946ef'],
            ['Belanja Pribadi', 'expense', 'wants', '#f472b6'],
            ['Liburan & Hobi', 'expense', 'wants', '#c084fc'],

            ['Dana Darurat', 'expense', 'savings', '#059669'],
            ['Tabungan Tujuan', 'expense', 'savings', '#0d9488'],
            ['Investasi', 'expense', 'savings', '#2563eb'],

            ['Cicilan & Utang', 'expense', 'debt', '#64748b'],
            ['Biaya Admin & Bank', 'expense', 'needs', '#94a3b8'],
        ];

        foreach ($rows as [$name, $type, $bucket, $color]) {
            static::firstOrCreate(
                ['user_id' => $user->id, 'name' => $name, 'type' => $type],
                ['bucket' => $bucket, 'color' => $color]
            );
        }
    }
}