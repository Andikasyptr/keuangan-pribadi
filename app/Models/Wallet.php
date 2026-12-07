<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'opening_balance', 'color'];
    protected $casts = ['opening_balance' => 'float'];

    public const TYPES = ['bank' => 'Rekening Bank', 'cash' => 'Cash / Tunai', 'ewallet' => 'E-Wallet'];

    public function transactions() { return $this->hasMany(Transaction::class); }

    public static function seedDefaults(User $user): void
    {
        static::firstOrCreate(['user_id' => $user->id, 'name' => 'Rekening Utama'], ['type' => 'bank', 'color' => '#6366f1']);
        static::firstOrCreate(['user_id' => $user->id, 'name' => 'Cash'], ['type' => 'cash', 'color' => '#f59e0b']);
    }
}