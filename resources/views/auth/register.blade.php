@extends('layout')

@section('content')
    <h1>Регистрация</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Имя</label>
            <input class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="8" aria-describedby="password-hint" required>
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">Подтверждение пароля</label>
            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="role">Роль</label>
            <select class="form-select" id="role" name="role" required>
                <option value="student" @selected(old('role', 'student') === 'student')>Студент</option>
                <option value="teacher" @selected(old('role') === 'teacher')>Преподаватель</option>
            </select>
            @error('role') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary" type="submit">Зарегистрироваться</button>
    </form>
    <p class="mt-3"><a href="{{ route('login') }}">Уже есть аккаунт? Войти</a></p>
@endsection
