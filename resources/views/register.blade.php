@extends('layouts.app')

@section('content')
<div id="page-register" class="page active">
  <div class="auth-wrap">
    <h1>Регистрация</h1>
    <p class="sub">Создайте аккаунт для бронирования.</p>
    <form id="registerForm">
      <label>Имя и фамилия</label><input type="text" name="name" placeholder="Имя Фамилия" required>
      <label>Email</label><input type="email" name="email" placeholder="user@example.com" required>
      <label>Пароль</label><input type="password" name="password" placeholder="Минимум 6 символов" required>
      <button type="submit" class="btn-primary">Зарегистрироваться</button>
    </form>
    <div class="alt">Уже есть аккаунт? <a href="/login">Войти</a></div>
  </div>
</div>
@endsection