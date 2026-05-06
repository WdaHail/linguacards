@extends('layouts.app')
@section('title', 'Редактировать карточку')
@section('content')

<div class="row justify-content-center">
<div class="col-md-7">

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('folders.show', $folder) }}" class="text-muted text-decoration-none">&larr; {{ $folder->name }}</a>
    <h4 class="mb-0">Редактировать карточку</h4>
</div>

<div class="card">
<div class="card-body">
<form method="POST" action="{{ route('folders.cards.update', [$folder, $card]) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Слово / фраза</label>
        <input type="text" name="front" class="form-control" value="{{ old('front', $card->front) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Перевод</label>
        <textarea name="back" class="form-control" rows="2" required>{{ old('back', $card->back) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Пример предложения</label>
        <input type="text" name="example" class="form-control" value="{{ old('example', $card->example) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Произношение / транскрипция</label>
        <input type="text" name="pronunciation" class="form-control" value="{{ old('pronunciation', $card->pronunciation) }}">
    </div>

    <div class="mb-3 text-muted small">
        Статус: <strong>{{ $card->status }}</strong> &bull;
        Повторений: <strong>{{ $card->repetitions }}</strong> &bull;
        Интервал: <strong>{{ $card->interval }} дн.</strong>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark">Сохранить</button>
        <a href="{{ route('folders.show', $folder) }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
</div>
</div>

</div>
</div>
@endsection
