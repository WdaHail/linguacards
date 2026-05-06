@extends('layouts.app')
@section('title', 'Новая папка')
@section('content')

<div class="row justify-content-center">
<div class="col-md-7">

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('folders.index') }}" class="text-muted text-decoration-none">&larr; Назад</a>
    <h4 class="mb-0">Новая папка</h4>
</div>

<div class="card">
<div class="card-body">
<form method="POST" action="{{ route('folders.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Название <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Английские слова B2...">
    </div>

    <div class="mb-3">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="2" placeholder="Необязательное описание">{{ old('description') }}</textarea>
    </div>

    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Язык оригинала</label>
            <select name="source_language" class="form-select">
                @foreach(['en'=>'Английский','ru'=>'Русский','de'=>'Немецкий','fr'=>'Французский','es'=>'Испанский','it'=>'Итальянский','ja'=>'Японский','zh'=>'Китайский'] as $code => $lang)
                <option value="{{ $code }}" {{ old('source_language','en')===$code?'selected':'' }}>{{ $lang }}</option>
                @endforeach
            </select>
        </div>
        <div class="col">
            <label class="form-label">Язык перевода</label>
            <select name="target_language" class="form-select">
                @foreach(['ru'=>'Русский','en'=>'Английский','de'=>'Немецкий','fr'=>'Французский','es'=>'Испанский','it'=>'Итальянский','ja'=>'Японский','zh'=>'Китайский'] as $code => $lang)
                <option value="{{ $code }}" {{ old('target_language','ru')===$code?'selected':'' }}>{{ $lang }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Цвет</label><br>
        @foreach(['#0d6efd','#198754','#dc3545','#ffc107','#0dcaf0','#6f42c1','#fd7e14','#20c997'] as $c)
        <label class="me-2" style="cursor:pointer">
            <input type="radio" name="color" value="{{ $c }}" class="d-none"
                   {{ old('color','#0d6efd')===$c?'checked':'' }}
                   onchange="document.getElementById('colorPreview').style.borderBottom='4px solid '+this.value">
            <span style="display:inline-block;width:28px;height:28px;border-radius:50%;background:{{ $c }};border:2px solid transparent;"
                  onclick="this.previousElementSibling.click()"></span>
        </label>
        @endforeach
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark">Создать</button>
        <a href="{{ route('folders.index') }}" class="btn btn-outline-secondary">Отмена</a>
    </div>
</form>
</div>
</div>

</div>
</div>
@endsection
