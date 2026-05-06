<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'folder_id', 'front', 'back', 'example', 'pronunciation',
        'repetitions', 'easiness', 'interval', 'next_review_at',
        'last_reviewed_at', 'status',
    ];

    protected $casts = [
        'next_review_at'   => 'datetime',
        'last_reviewed_at' => 'datetime',
        'easiness'         => 'float',
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function reviewLogs()
    {
        return $this->hasMany(ReviewLog::class);
    }

    public function isDue(): bool
    {
        return $this->status !== 'mastered' &&
               ($this->next_review_at === null || $this->next_review_at->lte(now()));
    }

    /**
     * Алгоритм SM-2
     * quality: 0 = полный провал, 5 = идеально
     */
    public function applyReview(int $quality): void
    {
        $easinessBefore  = $this->easiness;
        $intervalBefore  = $this->interval;

        // Новый коэффициент легкости
        $newEasiness = $this->easiness + (0.1 - (5 - $quality) * (0.08 + (5 - $quality) * 0.02));
        $newEasiness = max(1.3, $newEasiness);

        if ($quality < 3) {
            // Неверный ответ — сброс
            $newRepetitions = 0;
            $newInterval    = 1;
        } else {
            $newRepetitions = $this->repetitions + 1;
            $newInterval = match ($newRepetitions) {
                1 => 1,
                2 => 6,
                default => (int) round($this->interval * $newEasiness),
            };
        }

        // Определяем статус
        $newStatus = match (true) {
            $newRepetitions === 0             => 'learning',
            $newRepetitions >= 1 && $newInterval < 21 => 'review',
            $newInterval >= 21                => 'mastered',
            default                           => 'review',
        };

        ReviewLog::create([
            'card_id'          => $this->id,
            'quality'          => $quality,
            'interval_before'  => $intervalBefore,
            'interval_after'   => $newInterval,
            'easiness_before'  => $easinessBefore,
            'easiness_after'   => $newEasiness,
        ]);

        $this->update([
            'repetitions'      => $newRepetitions,
            'easiness'         => $newEasiness,
            'interval'         => $newInterval,
            'last_reviewed_at' => now(),
            'next_review_at'   => now()->addDays($newInterval),
            'status'           => $newStatus,
        ]);
    }
}
