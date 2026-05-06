@extends('layouts.app')
@section('title', 'Новая карточка')
@section('content')

<div class="row justify-content-center">
<div class="col-md-7">

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('folders.show', $folder) }}" class="text-muted text-decoration-none">&larr; {{ $folder->name }}</a>
    <h4 class="mb-0">Новая карточка</h4>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
<div class="card-body">
<form method="POST" action="{{ route('folders.cards.store', $folder) }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">{{ strtoupper($folder->source_language) }} — Слово / фраза <span class="text-danger">*</span></label>
        <input type="text" name="front" class="form-control" value="{{ old('front') }}" required autofocus>
    </div>

    <div class="mb-3">
        <label class="form-label">{{ strtoupper($folder->target_language) }} — Перевод <span class="text-danger">*</span></label>
        <textarea name="back" class="form-control" rows="2" required>{{ old('back') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Пример предложения</label>
        <input type="text" name="example" class="form-control" value="{{ old('example') }}">
    </div>

    <div class="mb-4">
        <label class="form-label">Произношение / транскрипция</label>
        <input type="text" name="pronunciation" class="form-control" value="{{ old('pronunciation') }}" placeholder="/epl/">
    </div>

    <div class="d-flex gap-2">
        <button type="submit" name="add_more" value="1" class="btn btn-outline-secondary">+ Добавить ещё</button>
        <button type="submit" class="btn btn-dark">Сохранить</button>
        <a href="{{ route('folders.show', $folder) }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
</div>
</div>

</div>
</div>
@endsection
