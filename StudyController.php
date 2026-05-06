<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Folder;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    public function start(Folder $folder)
    {
        $this->authorize('view', $folder);

        $dueCards = $folder->cards()
            ->where(fn($q) => $q->whereNull('next_review_at')
                ->orWhere('next_review_at', '<=', now()))
            ->where('status', '!=', 'mastered')
            ->inRandomOrder()
            ->get();

        if ($dueCards->isEmpty()) {
            return redirect()->route('folders.show', $folder)
                ->with('info', 'Нет карточек для повторения! Возвращайтесь позже 🎉');
        }

        session(['study_queue_' . $folder->id => $dueCards->pluck('id')->toArray()]);

        return redirect()->route('study.card', $folder);
    }

    public function card(Folder $folder)
    {
        $this->authorize('view', $folder);

        $queue = session('study_queue_' . $folder->id, []);

        if (empty($queue)) {
            session()->forget('study_queue_' . $folder->id);
            return view('study.complete', compact('folder'));
        }

        $cardId = $queue[0];
        $card   = Card::find($cardId);

        if (!$card) {
            array_shift($queue);
            session(['study_queue_' . $folder->id => $queue]);
            return redirect()->route('study.card', $folder);
        }

        $progress = [
            'current' => count(session('study_queue_original_' . $folder->id, $queue)) - count($queue) + 1,
            'total'   => count(session('study_queue_original_' . $folder->id, $queue)),
        ];
        session(['study_queue_original_' . $folder->id => session('study_queue_original_' . $folder->id, $queue)]);

        return view('study.card', compact('folder', 'card', 'queue', 'progress'));
    }

    public function review(Request $request, Folder $folder, Card $card)
    {
        $this->authorize('view', $folder);

        $request->validate(['quality' => 'required|integer|min:0|max:5']);

        $card->applyReview((int) $request->quality);

        $queue = session('study_queue_' . $folder->id, []);
        $queue = array_values(array_filter($queue, fn($id) => $id !== $card->id));

        // Если провал — добавить обратно в конец
        if ($request->quality < 3 && count($queue) > 0) {
            $queue[] = $card->id;
        }

        session(['study_queue_' . $folder->id => $queue]);

        return redirect()->route('study.card', $folder);
    }

    public function dashboard()
    {
        $user    = auth()->user();
        $folders = $user->folders()->with('cards')->get();

        $stats = [
            'total_cards'  => 0,
            'due_today'    => 0,
            'mastered'     => 0,
            'streak'       => $this->calculateStreak(),
        ];

        foreach ($folders as $folder) {
            $stats['total_cards'] += $folder->cards->count();
            $stats['due_today']   += $folder->due_cards_count;
            $stats['mastered']    += $folder->cards->where('status', 'mastered')->count();
        }

        $recentActivity = \App\Models\ReviewLog::whereHas('card.folder', fn($q) => $q->where('user_id', $user->id))
            ->with('card')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('folders', 'stats', 'recentActivity'));
    }

    private function calculateStreak(): int
    {
        $userId = auth()->id();
        $streak = 0;
        $day    = now()->startOfDay();

        while (true) {
            $hasReview = \App\Models\ReviewLog::whereHas('card.folder', fn($q) => $q->where('user_id', $userId))
                ->whereBetween('created_at', [$day, $day->copy()->endOfDay()])
                ->exists();

            if (!$hasReview) break;
            $streak++;
            $day->subDay();
        }

        return $streak;
    }
}
