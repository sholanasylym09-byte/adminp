@extends('layout')
@section('title','')
@section('content')
<form class="card login" method="post">@csrf
<small>ПАНЕЛЬ МОДЕРАТОРА</small><h1>Вход в аккаунт</h1>
<label>Телефон или email<input name="login" autocomplete="username" required autofocus></label>
<label>Пароль<input type="password" name="password" autocomplete="current-password" required></label>
<button>Войти →</button></form>
@endsection
