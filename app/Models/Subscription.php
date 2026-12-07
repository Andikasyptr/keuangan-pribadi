<?php

namespace App\Models;

use App\Enums\BillingCycle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    public const STATUSES = [
        'active' => 'Aktif',
        'paused' => 'Dijeda',
        'cancelled' => 'Berhenti',
    ];

    protected $fillable = [
        'user_id', 'name', 'amount', 'billing_cycle', 'next_billing_date',
        'category', 'status', 'remind_days_before', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'billing_cycle' => BillingCycle::class,
            'next_billing_date' => 'date',
            'remind_days_before' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('status', 'active');
    }

    public function getMonthlyCostAttribute(): int
    {
        return (int) round($this->amount * $this->billing_cycle->monthlyFactor());
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'active' && $this->next_billing_date->isBefore(today());
    }

    public function getIsDueSoonAttribute(): bool
    {
        return $this->status === 'active'
            && ! $this->is_overdue
            && $this->next_billing_date->lte(today()->addDays($this->remind_days_before));
    }
}