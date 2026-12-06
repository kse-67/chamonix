@extends('layouts.app')

@section('content')
<div id="page-booking" class="page active">
  <h1 style="margin-top:32px">Оформление заказа</h1>
  <div style="display:flex; justify-content:center; align-items:center; min-height:300px; padding:40px 20px;">
     <div style="text-align:center;">
        <i class="fas fa-check-circle" style="font-size:64px; color:#28a745; margin-bottom:20px;"></i>
        <h2>Заказ успешно добавлен!</h2>
        <p style="margin-bottom:20px;">Вы можете отслеживать его статус в личном кабинете.</p>
        <button class="btn-primary" onclick="window.location.href='/cabinet'">Перейти в кабинет</button>
     </div>
  </div>
</div>
@endsection