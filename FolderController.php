<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function index()
    {
        $folders = auth()->user()->folders()->withCount('cards')->get();
        $totalDue = 0;
        foreach ($folders as $f) {
            $f->due_cards_count = $f->due_cards_count;
            $totalDue += $f->due_cards_count;
        }
        return view('folders.index', compact('folders', 'totalDue'));
    }

    public function create()
    {
        return view('folders.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'color'           => 'required|string|max:7',
            'source_language' => 'required|string|max:10',
            'target_language' => 'required|string|max:10',
            'description'     => 'nullable|string|max:500',
        ]);
        auth()->user()->folders()->create($data);
        return redirect()->route('folders.index')->with('success', 'Папка создана!');
    }

    public function show(Folder $folder)
    {
        $this->authorize('view', $folder);
        $cards = $folder->cards()->orderBy('created_at', 'desc')->paginate(20);
        $stats = $folder->stats;
        $dueCount = $folder->due_cards_count;
        return view('folders.show', compact('folder', 'cards', 'stats', 'dueCount'));
    }

    public function edit(Folder $folder)
    {
        $this->authorize('update', $folder);
        return view('folders.edit', compact('folder'));
    }

    public function update(Request $request, Folder $folder)
    {
        $this->authorize('update', $folder);
        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'color'           => 'required|string|max:7',
            'source_language' => 'required|string|max:10',
            'target_language' => 'required|string|max:10',
            'description'     => 'nullable|string|max:500',
        ]);
        $folder->update($data);
        return redirect()->route('folders.show', $folder)->with('success', 'Папка обновлена!');
    }

    public function destroy(Folder $folder)
    {
        $this->authorize('delete', $folder);
        $folder->delete();
        return redirect()->route('folders.index')->with('success', 'Папка удалена.');
    }
}
