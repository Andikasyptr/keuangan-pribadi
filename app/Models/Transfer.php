<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $fillable = ['user_id', 'from_wallet_id', 'to_wallet_id', 'amount', 'fee', 'fee_transaction_id', 'kind', 'transfer_date', 'note'];
    protected $casts = ['transfer_date' => 'date', 'amount' => 'float', 'fee' => 'float'];

    public function from() { return $this->belongsTo(Wallet::class, 'from_wallet_id'); }
    public function to()   { return $this->belongsTo(Wallet::class, 'to_wallet_id'); }
}