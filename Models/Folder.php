<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    protected $fillable = ['user_id', 'name', 'color', 'source_language', 'target_language', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function getDueCardsCountAttribute(): int
    {
        return $this->cards()
            ->where(fn($q) => $q->whereNull('next_review_at')
                ->orWhere('next_review_at', '<=', now()))
            ->where('status', '!=', 'mastered')
            ->count();
    }

    public function getStatsAttribute(): array
    {
        $cards = $this->cards;
        return [
            'total'    => $cards->count(),
            'new'      => $cards->where('status', 'new')->count(),
            'learning' => $cards->where('status', 'learning')->count(),
            'review'   => $cards->where('status', 'review')->count(),
            'mastered' => $cards->where('status', 'mastered')->count(),
        ];
    }
}
