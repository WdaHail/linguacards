@extends('layouts.app')
@section('title', 'Сессия завершена')
@section('content')

<div class="row justify-content-center">
<div class="col-md-5 text-center py-5">
    <h3 class="mb-2">Сессия завершена</h3>
    <p class="text-muted mb-4">Вы прошли все карточки в папке <strong>{{ $folder->name }}</strong></p>

    @php
        $nextCard = $folder->cards()->where('status', '!=', 'mastered')->orderBy('next_review_at')->first();
    @endphp

    @if($nextCard && $nextCard->next_review_at)
    <div class="alert alert-secondary">
        Следующий повтор: <strong>{{ $nextCard->next_review_at->diffForHumans() }}</strong>
    </div>
    @endif

    <div class="d-flex gap-2 justify-content-center">
        <a href="{{ route('folders.show', $folder) }}" class="btn btn-dark">Вернуться к папке</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">На главную</a>
    </div>
</div>
</div>
@endsection
