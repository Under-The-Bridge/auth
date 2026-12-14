@extends('layout')

@section('content')
    <h1>Вход</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Запомнить меня</label>
        </div>
        <button class="btn btn-primary" type="submit">Войти</button>
    </form>
    <p class="mt-3"><a href="{{ route('register') }}">Зарегистрироваться</a></p>
@endsection
