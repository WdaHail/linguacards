<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewLog extends Model
{
    protected $fillable = [
        'card_id', 'quality', 'interval_before', 'interval_after',
        'easiness_before', 'easiness_after',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
