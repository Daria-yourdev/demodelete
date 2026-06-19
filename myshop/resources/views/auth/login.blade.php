@extends('layout')

@section('content')
<h1 class="title">Вход</h1>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<form class="form" action="{{ route('login') }}" method="POST">
    @csrf

    <label>Логин</label>
    <input class="input" type="text" name="login" value="{{ old('login') }}">

    <label>Пароль</label>
    <input class="input" type="password" name="password">

    @error('login') <span class="error">{{ $message }}</span> @enderror

    <button class="btn" type="submit">Войти</button>

    <!-- Ссылка на регистрацию -->
    <a class="link" href="/register">Еще не зарегистрированы? Регистрация</a>
</form>
@endsection