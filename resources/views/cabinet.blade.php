@extends('layouts.app')

@section('content')
<div id="page-cabinet" class="page active">
  <h1 style="margin-top:32px">Личный кабинет</h1>
  <div class="profile-card">
    <div class="avatar" id="profileAvatar">U</div>
    <div class="profile-info">
      <h2 id="profileName">Пользователь</h2>
      <p><i class="fas fa-envelope"></i> <span id="profileEmail">email@example.com</span></p>
    </div>
    <div class="profile-actions">
      <a class="btn-danger" onclick="logout()" style="background:#dc3545; color:#fff; border:none; padding:10px 20px; border-radius:30px; cursor:pointer; font-weight:600;"><i class="fas fa-sign-out-alt"></i> Выйти</a>
    </div>
  </div>

  <h2 style="font-size:24px; margin-bottom:20px;">Текущий заказ</h2>
  <div class="orders-list" id="currentOrderList"></div>

  <div id="payButtonContainer" style="display:none; margin-top:24px; text-align:center;">
    <button class="btn-primary" style="padding:16px 40px; font-size:18px; background:#28a745;" onclick="showPaymentForm()">Оплатить заказы на сумму <span id="totalToPay"></span></button>
  </div>

  <div id="paymentSection" style="display:none; margin-top:30px;">
    <h2 style="font-size:24px; margin-bottom:20px;">Оплата заказов</h2>
    <div class="auth-wrap" style="margin:0; max-width:100%;">
      <form id="paymentForm">
        <label>Номер карты</label><input type="text" placeholder="0000 0000 0000 0000" required>
        <div style="display:flex; gap:15px;">
          <div style="flex:1;"><label>Срок действия</label><input type="text" placeholder="ММ/ГГ" required></div>
          <div style="flex:1;"><label>CVV</label><input type="password" placeholder="***" maxlength="3" required></div>
        </div>
        <label>Имя держателя карты</label><input type="text" placeholder="IVAN PETROV" required>
        <button type="submit" class="btn-primary" style="margin-top:10px; background:#28a745;">Оплатить</button>
      </form>
    </div>
  </div>

  <h2 style="font-size:24px; margin:40px 0 20px;">История заказов</h2>
  <div class="orders-list" id="userOrdersList"></div>
</div>
@endsection