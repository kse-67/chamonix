@extends('layouts.app')

@section('content')
<div id="page-login" class="page active">
  <div class="auth-wrap">
    <h1>Вход</h1>
    <p class="sub">Войдите, чтобы бронировать услуги.</p>
    <form id="loginForm">
      <label>Email</label><input type="email" name="email" placeholder="user@example.com" required>
      <label>Пароль</label><input type="password" name="password" placeholder="••••••••" required>
      <button type="submit" class="btn-primary">Войти</button>
    </form>
    <div class="alt">Нет аккаунта? <a href="/register">Зарегистрироваться</a></div>
  </div>
</div>
@endsection