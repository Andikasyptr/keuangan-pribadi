<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalContribution extends Model
{
    protected $fillable = ['goal_id', 'user_id', 'amount', 'contributed_at', 'note'];
    protected $casts = ['contributed_at' => 'date', 'amount' => 'float'];

    public function goal() { return $this->belongsTo(Goal::class); }
}