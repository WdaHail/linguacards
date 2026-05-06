<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    public function folders()
    {
        return $this->hasMany(Folder::class);
    }

    public function getDueCardsCountAttribute(): int
    {
        return Card::whereHas('folder', fn($q) => $q->where('user_id', $this->id))
            ->where(fn($q) => $q->whereNull('next_review_at')
                ->orWhere('next_review_at', '<=', now()))
            ->where('status', '!=', 'mastered')
            ->count();
    }
}
