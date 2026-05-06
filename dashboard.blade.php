@extends('layouts.app')
@section('title', 'Главная')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Добро пожаловать, {{ auth()->user()->name }}</h4>
    <a href="{{ route('folders.create') }}" class="btn btn-dark btn-sm">+ Новая папка</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold">{{ $stats['total_cards'] }}</div>
                <div class="text-muted small">Всего карточек</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-warning">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-warning">{{ $stats['due_today'] }}</div>
                <div class="text-muted small">К повторению</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-success">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-success">{{ $stats['mastered'] }}</div>
                <div class="text-muted small">Выучено</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold">{{ $stats['streak'] }}</div>
                <div class="text-muted small">Дней подряд</div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Мои папки</h5>
    <a href="{{ route('folders.index') }}" class="text-muted small">Все папки</a>
</div>

@if($folders->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <p class="mb-3">Папок пока нет. Создайте первую папку со словами.</p>
        <a href="{{ route('folders.create') }}" class="btn btn-dark btn-sm">Создать папку</a>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($folders->take(6) as $folder)
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="card-title mb-0">{{ $folder->name }}</h6>
                        <small class="text-muted">{{ strtoupper($folder->source_language) }} → {{ strtoupper($folder->target_language) }}</small>
                    </div>
                    @if($folder->due_cards_count > 0)
                    <span class="badge bg-warning text-dark">{{ $folder->due_cards_count }}</span>
                    @endif
                </div>
                <p class="text-muted small mb-3">{{ $folder->cards_count }} карточек</p>
                <div class="d-flex gap-2">
                    @if($folder->due_cards_count > 0)
                    <form method="POST" action="{{ route('study.start', $folder) }}" class="flex-fill">
                        @csrf
                        <button class="btn btn-dark btn-sm w-100">Учить</button>
                    </form>
                    @endif
                    <a href="{{ route('folders.show', $folder) }}" class="btn btn-outline-secondary btn-sm flex-fill">Открыть</a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
