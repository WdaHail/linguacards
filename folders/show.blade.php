@extends('layouts.app')
@section('title', $folder->name)
@section('content')

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <a href="{{ route('folders.index') }}" class="text-muted text-decoration-none small">&larr; Папки</a>
        <h4 class="mb-0 mt-1">{{ $folder->name }}</h4>
        <small class="text-muted">{{ strtoupper($folder->source_language) }} &rarr; {{ strtoupper($folder->target_language) }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('folders.edit', $folder) }}" class="btn btn-outline-secondary btn-sm">Изменить</a>
        @if($dueCount > 0)
        <form method="POST" action="{{ route('study.start', $folder) }}">
            @csrf
            <button class="btn btn-dark btn-sm">Учить ({{ $dueCount }})</button>
        </form>
        @endif
    </div>
</div>

{{-- Stats row --}}
<div class="row g-2 mb-4">
    @foreach([
        ['Всего','total','secondary'],
        ['Новых','new','primary'],
        ['Изучаю','learning','warning'],
        ['Выучено','mastered','success'],
    ] as [$label, $key, $color])
    <div class="col-6 col-md-3">
        <div class="card text-center border-{{ $color }}">
            <div class="card-body py-2">
                <div class="fw-bold fs-5 text-{{ $color }}">{{ $stats[$key] }}</div>
                <div class="text-muted small">{{ $label }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Add card form --}}
<div class="card mb-4">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" id="addTab">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#single">Добавить карточку</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#bulk">Массовый ввод</button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="single">
                <form method="POST" action="{{ route('folders.cards.store', $folder) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="front" class="form-control form-control-sm"
                                   placeholder="{{ strtoupper($folder->source_language) }}: слово / фраза" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="back" class="form-control form-control-sm"
                                   placeholder="{{ strtoupper($folder->target_language) }}: перевод" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="example" class="form-control form-control-sm"
                                   placeholder="Пример (необязательно)">
                        </div>
                        <div class="col-md-1 d-flex gap-1">
                            <button type="submit" name="add_more" value="1" class="btn btn-outline-secondary btn-sm" title="Добавить ещё">+</button>
                            <button type="submit" class="btn btn-dark btn-sm">OK</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade" id="bulk">
                <p class="text-muted small mb-2">Каждая строка: <code>слово — перевод</code> или <code>word | translation</code></p>
                <form method="POST" action="{{ route('folders.cards.bulk', $folder) }}">
                    @csrf
                    <textarea name="cards_text" class="form-control form-control-sm mb-2" rows="5"
                              placeholder="apple — яблоко&#10;book — книга&#10;house — дом"></textarea>
                    <button type="submit" class="btn btn-dark btn-sm">Импортировать</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Cards list --}}
@if($cards->isEmpty())
<p class="text-muted text-center py-4">Карточек пока нет. Добавьте первую выше.</p>
@else
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <span class="small fw-semibold">Карточки ({{ $cards->total() }})</span>
    </div>
    <div class="list-group list-group-flush">
        @foreach($cards as $card)
        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
            <div>
                <strong class="small">{{ $card->front }}</strong>
                <span class="text-muted mx-1">—</span>
                <span class="small">{{ $card->back }}</span>
                @if($card->example)
                <div class="text-muted small fst-italic">{{ $card->example }}</div>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge badge-{{ $card->status }} d-none d-sm-inline">{{ ['new'=>'новая','learning'=>'изучаю','review'=>'повтор','mastered'=>'выучено'][$card->status] }}</span>
                <a href="{{ route('folders.cards.edit', [$folder, $card]) }}" class="btn btn-outline-secondary btn-sm">Изм.</a>
                <form method="POST" action="{{ route('folders.cards.destroy', [$folder, $card]) }}"
                      onsubmit="return confirm('Удалить карточку?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">X</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
<div class="mt-3">{{ $cards->links() }}</div>
@endif
@endsection
