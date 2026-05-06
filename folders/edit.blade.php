@extends('layouts.app')
@section('title', 'Редактировать папку')
@section('content')

<div class="row justify-content-center">
<div class="col-md-7">

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('folders.show', $folder) }}" class="text-muted text-decoration-none">&larr; Назад</a>
    <h4 class="mb-0">Редактировать папку</h4>
</div>

<div class="card mb-4">
<div class="card-body">
<form method="POST" action="{{ route('folders.update', $folder) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Название</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $folder->name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description', $folder->description) }}</textarea>
    </div>

    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Язык оригинала</label>
            <select name="source_language" class="form-select">
                @foreach(['en'=>'Английский','ru'=>'Русский','de'=>'Немецкий','fr'=>'Французский','es'=>'Испанский','it'=>'Итальянский'] as $code => $lang)
                <option value="{{ $code }}" {{ $folder->source_language===$code?'selected':'' }}>{{ $lang }}</option>
                @endforeach
            </select>
        </div>
        <div class="col">
            <label class="form-label">Язык перевода</label>
            <select name="target_language" class="form-select">
                @foreach(['ru'=>'Русский','en'=>'Английский','de'=>'Немецкий','fr'=>'Французский','es'=>'Испанский','it'=>'Итальянский'] as $code => $lang)
                <option value="{{ $code }}" {{ $folder->target_language===$code?'selected':'' }}>{{ $lang }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Цвет</label><br>
        @foreach(['#0d6efd','#198754','#dc3545','#ffc107','#0dcaf0','#6f42c1','#fd7e14','#20c997'] as $c)
        <label class="me-2" style="cursor:pointer">
            <input type="radio" name="color" value="{{ $c }}" {{ $folder->color===$c?'checked':'' }}>
            <span style="display:inline-block;width:24px;height:24px;border-radius:50%;background:{{ $c }}"></span>
        </label>
        @endforeach
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark">Сохранить</button>
        <a href="{{ route('folders.show', $folder) }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
</div>
</div>

<div class="card border-danger">
<div class="card-body">
    <h6 class="text-danger mb-2">Удаление папки</h6>
    <p class="text-muted small mb-3">Все карточки в папке будут удалены безвозвратно.</p>
    <form method="POST" action="{{ route('folders.destroy', $folder) }}"
          onsubmit="return confirm('Удалить папку и все карточки?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm">Удалить папку</button>
    </form>
</div>
</div>

</div>
</div>
@endsection
