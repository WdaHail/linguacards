@extends('layouts.app')
@section('title', 'Вход')
@section('content')

<div class="row justify-content-center">
<div class="col-md-4">
    <h4 class="mb-4 text-center">Вход</h4>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Запомнить меня</label>
                </div>
                <button type="submit" class="btn btn-dark w-100">Войти</button>
            </form>
        </div>
    </div>
    <div class="text-center mt-3 small">
        Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
    </div>
</div>
</div>
@endsection
