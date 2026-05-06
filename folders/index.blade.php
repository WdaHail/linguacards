@extends('layouts.app')
@section('title', 'Папки')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Папки <span class="text-muted fs-6 fw-normal">({{ $folders->count() }})</span></h4>
    <a href="{{ route('folders.create') }}" class="btn btn-dark btn-sm">+ Новая папка</a>
</div>

@if($folders->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <p class="mb-3">Папок пока нет.</p>
        <a href="{{ route('folders.create') }}" class="btn btn-dark btn-sm">Создать первую папку</a>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($folders as $folder)
    @php $stats = $folder->stats; @endphp
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-2"
                 style="border-left: 4px solid {{ $folder->color }}">
                <div>
                    <strong>{{ $folder->name }}</strong><br>
                    <small class="text-muted">{{ strtoupper($folder->source_language) }} &rarr; {{ strtoupper($folder->target_language) }}</small>
                </div>
                @if($folder->due_cards_count > 0)
                <span class="badge bg-warning text-dark">{{ $folder->due_cards_count }} к повтору</span>
                @endif
            </div>
            <div class="card-body">
                @if($folder->description)
                <p class="text-muted small mb-2">{{ $folder->description }}</p>
                @endif

                @if($stats['total'] > 0)
                <div class="progress mb-2">
                    <div class="progress-bar bg-success" style="width: {{ $stats['total'] > 0 ? round($stats['mastered']/$stats['total']*100) : 0 }}%"></div>
                </div>
                <div class="d-flex gap-2 flex-wrap mb-3">
                    @if($stats['new'])<span class="badge badge-new">{{ $stats['new'] }} новых</span>@endif
                    @if($stats['learning'])<span class="badge badge-learning">{{ $stats['learning'] }} изучаю</span>@endif
                    @if($stats['review'])<span class="badge badge-review">{{ $stats['review'] }} повтор</span>@endif
                    @if($stats['mastered'])<span class="badge badge-mastered">{{ $stats['mastered'] }} выучено</span>@endif
                </div>
                @else
                <p class="text-muted small mb-3">Нет карточек</p>
                @endif

                <div class="d-flex gap-2">
                    @if($folder->due_cards_count > 0)
                    <form method="POST" action="{{ route('study.start', $folder) }}" class="flex-fill">
                        @csrf
                        <button class="btn btn-dark btn-sm w-100">Учить ({{ $folder->due_cards_count }})</button>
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
