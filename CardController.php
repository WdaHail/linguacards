<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Folder;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function create(Folder $folder)
    {
        $this->authorize('view', $folder);
        return view('cards.create', compact('folder'));
    }

    public function store(Request $request, Folder $folder)
    {
        $this->authorize('view', $folder);
        $data = $request->validate([
            'front'         => 'required|string|max:500',
            'back'          => 'required|string|max:1000',
            'example'       => 'nullable|string|max:1000',
            'pronunciation' => 'nullable|string|max:200',
        ]);
        $folder->cards()->create($data);
        if ($request->has('add_more')) {
            return redirect()->route('folders.cards.create', $folder)
                ->with('success', 'Карточка добавлена! Добавьте ещё.');
        }
        return redirect()->route('folders.show', $folder)->with('success', 'Карточка добавлена!');
    }

    public function edit(Folder $folder, Card $card)
    {
        $this->authorize('view', $folder);
        return view('cards.edit', compact('folder', 'card'));
    }

    public function update(Request $request, Folder $folder, Card $card)
    {
        $this->authorize('view', $folder);
        $data = $request->validate([
            'front'         => 'required|string|max:500',
            'back'          => 'required|string|max:1000',
            'example'       => 'nullable|string|max:1000',
            'pronunciation' => 'nullable|string|max:200',
        ]);
        $card->update($data);
        return redirect()->route('folders.show', $folder)->with('success', 'Карточка обновлена!');
    }

    public function destroy(Folder $folder, Card $card)
    {
        $this->authorize('view', $folder);
        $card->delete();
        return redirect()->route('folders.show', $folder)->with('success', 'Карточка удалена.');
    }

    public function bulkStore(Request $request, Folder $folder)
    {
        $this->authorize('view', $folder);
        $request->validate(['cards_text' => 'required|string']);

        $lines = explode("\n", trim($request->cards_text));
        $count = 0;
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            $parts = preg_split('/\s*[-–—|;]\s*/', $line, 2);
            if (count($parts) === 2) {
                $folder->cards()->create(['front' => trim($parts[0]), 'back' => trim($parts[1])]);
                $count++;
            }
        }
        return redirect()->route('folders.show', $folder)
            ->with('success', "Добавлено {$count} карточек!");
    }
}
