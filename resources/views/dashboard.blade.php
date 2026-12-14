@extends('layout')

@section('content')
    <h1>Личный кабинет</h1>
    <p>Имя: {{ $user->name }}</p>
    <hr>
    <p>Email: {{ $user->email }}</p>
    <hr>
    <p>Роль: {{ $user->isTeacher() ? 'Преподаватель' : 'Студент' }}</p>
    <hr>
    <p>Дата регистрации: {{ $user->created_at->format('d.m.Y H:i') }}</p>
    <hr>
    <p>Последний вход: {{ $user->last_login_at->format('d.m.Y H:i') }}</p>
    <hr>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger" type="submit">Выйти</button>
    </form>
    <hr>
    @if ($users !== null)
        <h2>Список пользователей</h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Имя</th>
                        <th scope="col">Email</th>
                        <th scope="col">Роль</th>
                        <th scope="col">Последний вход</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->isTeacher() ? 'Преподаватель' : 'Студент' }}</td>
                            <td>{{ $user->last_login_at?->format('d.m.Y H:i') ?? 'Не входил' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
