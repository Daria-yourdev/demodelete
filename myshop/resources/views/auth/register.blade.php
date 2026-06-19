@extends('layout')

@section('content')
<h1 class="title">Регистрация</h1>

<form class="form" action="{{ route('register') }}" method="POST">
    @csrf

    <label>ФИО</label>
    <input class="input" type="text" name="fio" value="{{ old('fio') }}">
    @error('fio') <span class="error">{{ $message }}</span> @enderror

    <label>Телефон</label>
    <input class="input" type="text" name="phone" value="{{ old('phone') }}">
    @error('phone') <span class="error">{{ $message }}</span> @enderror

    <label>E-mail</label>
    <input class="input" type="email" name="email" value="{{ old('email') }}">
    @error('email') <span class="error">{{ $message }}</span> @enderror

    <label>Логин</label>
    <input class="input" type="text" name="login" value="{{ old('login') }}">
    @error('login') <span class="error">{{ $message }}</span> @enderror

    <label>Пароль</label>
    <input class="input" type="password" name="password">
    @error('password') <span class="error">{{ $message }}</span> @enderror

    <button class="btn" type="submit">Зарегистрироваться</button>

    <!-- Ссылка на авторизацию -->
    <a class="link" href="/login">Уже зарегистрированы? Войти</a>
</form>
@endsection