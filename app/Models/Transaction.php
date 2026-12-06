<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['user_id', 'category_id', 'type', 'amount', 'transaction_date', 'description', 'payment_method'];

    protected $casts = ['transaction_date' => 'date', 'amount' => 'float'];

    public function category() { return $this->belongsTo(Category::class); }

    public function scopeForMonth($q, Carbon $month)
    {
        return $q->whereBetween('transactions.transaction_date', [
            $month->copy()->startOfMonth()->toDateString(),
            $month->copy()->endOfMonth()->toDateString(),
        ]);
    }
}