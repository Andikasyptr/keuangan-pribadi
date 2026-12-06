<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = ['user_id', 'name', 'target_amount', 'target_date', 'notes', 'is_emergency_fund'];

    protected $casts = [
        'target_date' => 'date',
        'target_amount' => 'float',
        'is_emergency_fund' => 'boolean',
    ];

    public function contributions() { return $this->hasMany(GoalContribution::class); }

    /** Pakai withSum('contributions as saved_amount','amount') agar hemat query. */
    public function getSavedAmountAttribute(): float
    {
        return (float) ($this->attributes['saved_amount'] ?? $this->contributions()->sum('amount'));
    }

    public function getPercentAttribute(): float
    {
        return $this->target_amount > 0 ? min(100, round($this->saved_amount / $this->target_amount * 100, 1)) : 0;
    }

    public function getRemainingAttribute(): float
    {
        return max($this->target_amount - $this->saved_amount, 0);
    }

    public function getMonthsLeftAttribute(): int
    {
        return max((int) ceil(now()->diffInMonths($this->target_date, false)), 0);
    }

    /** Setoran per bulan yang dibutuhkan agar target tercapai tepat waktu. */
    public function getRequiredMonthlyAttribute(): float
    {
        return ceil($this->remaining / max($this->months_left, 1));
    }
}