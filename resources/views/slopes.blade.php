@extends('layouts.app')

@section('content')
<div id="page-slopes" class="page active">
  <h1 style="margin-top:32px">Трассы и подъемники</h1>
  <p class="text-muted" style="margin-bottom:24px;font-size:16px">Все трассы курорта — от зелёных для новичков до чёрных для экспертов.</p>
  <div class="filter-slopes">
    <button class="filter-btn active" data-level="all">Все трассы</button>
    <button class="filter-btn" data-level="green">Зелёные (Новички)</button>
    <button class="filter-btn" data-level="blue">Синие (Средние)</button>
    <button class="filter-btn" data-level="red">Красные (Продвинутые)</button>
    <button class="filter-btn" data-level="black">Чёрные (Эксперты)</button>
  </div>
  <div id="slopes-list"></div>
</div>
@endsection