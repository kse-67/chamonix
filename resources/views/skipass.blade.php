@extends('layouts.app')

@section('content')
<div id="page-skipass" class="page active">
  <div class="page-hero" style="background-image:url('/pic/pass.png')">
    <h1>Ски-пассы</h1>
    <p>Настройте свой идеальный абонемент</p>
  </div>
  <div class="constructor-panel">
    <h2 style="font-size:22px; margin-bottom:20px;"><i class="fas fa-sliders-h" style="color:#FFC107; margin-right:10px;"></i>Параметры поездки</h2>
    <div class="constructor-grid">
      <div><label>Дата начала действия</label><input type="date" id="paramDate" value="2026-02-10" onchange="renderSkipasses()"></div>
      <div><label>Количество дней</label>
        <select id="paramDays" onchange="renderSkipasses()">
          <option value="1">1 день</option><option value="3" selected>3 дня</option><option value="5">5 дней</option><option value="7">7 дней</option><option value="season">Весь сезон</option>
        </select>
      </div>
      <div><label>Количество человек</label><input type="number" id="paramPersons" value="1" min="1" max="10" onchange="renderSkipasses()"></div>
    </div>
  </div>
  <h2 style="font-size:24px; margin-bottom:20px;">Доступные варианты</h2>
  <div class="skipass-filters" id="skipassFilters">
    <button class="active" data-filter="all">Все</button>
    <button data-filter="day">Дневные</button>
    <button data-filter="multi">Многодневные</button>
    <button data-filter="instructor">С инструктором</button>
    <button data-filter="family">Семейные</button>
    <button data-filter="special">Специальные</button>
  </div>
  <div class="skipass-list" id="skipassList"></div>
</div>
@endsection