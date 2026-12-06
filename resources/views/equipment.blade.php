@extends('layouts.app')

@section('content')
<div id="page-equipment" class="page active">
  <div class="page-hero" style="background-image:url('/pic/ekip.png')">
    <h1>Экипировка</h1>
    <p>Аренда и бронирование снаряжения</p>
  </div>
  <div class="equip-grid" id="equipList"></div>
</div>

<!-- Модальное окно выбора модели -->
<div class="modal-overlay" id="modelModal">
  <div class="modal-content">
    <button class="modal-close" onclick="closeModal()">&times;</button>
    <h2 id="modalTitle" style="font-size:28px; margin-bottom:8px;">Выберите модель</h2>
    <p style="color:#6C757D; margin-bottom:20px;">Для бронирования выберите подходящий вариант экипировки.</p>
    <div class="model-options" id="modalOptions"></div>
    <div style="margin-top:32px; text-align:center;">
      <button class="btn-primary" style="width:100%;" onclick="confirmModelSelection()">Забронировать выбранное</button>
    </div>
  </div>
</div>
@endsection