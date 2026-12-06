@extends('layouts.app')

@section('content')
<div id="page-admin" class="page active">
  <h1 style="margin-top:32px">Админ-панель</h1>
  <p class="text-muted" style="margin-bottom:24px;">Управление заказами, складом экипировки и журналом действий.</p>

  <div class="profile-card">
    <div class="avatar" style="background:#090434;">A</div>
    <div class="profile-info"><h2>Администратор</h2><p>Управление заказами и экипировкой</p></div>
  </div>

  <div class="admin-section">
    <h2>Заказы</h2>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead>
          <tr><th>ID</th><th>Клиент</th><th>Услуга</th><th>Дата</th><th>Сумма</th><th>Статус</th><th>Действия</th></tr>
        </thead>
        <tbody id="adminOrdersTable"></tbody>
      </table>
    </div>
  </div>

  <div class="admin-section">
    <h2>Учёт экипировки</h2>
    <p class="subtitle">Количество по каждой модели. Поле «Всего» можно изменить и нажать «Сохранить».</p>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead>
          <tr><th>ID</th><th>Название</th><th>Модели / количество</th><th>Всего</th><th>В аренде</th><th>Доступно</th><th>Действия</th></tr>
        </thead>
        <tbody id="adminEquipmentTable"></tbody>
      </table>
    </div>

    <form class="admin-form" id="addEquipmentForm">
      <div><label>Название</label><input type="text" name="name" placeholder="Горные лыжи (детские)" required></div>
      <div><label>Цена, €/день</label><input type="number" name="price" min="1" placeholder="900" required></div>
      <div><label>Всего единиц</label><input type="number" name="total" min="1" placeholder="10" required></div>
      <div><label>URL картинки</label><input type="url" name="img" placeholder="https://... (необязательно)"></div>
      <div><label>Описание</label><input type="text" name="desc" placeholder="Краткое описание (необязательно)"></div>
      <div><button type="submit" class="btn-primary">Добавить</button></div>
    </form>

    <div style="margin-top:20px;">
      <button class="btn-primary" style="background:#dc3545;" onclick="resetEquipment()">Сбросить склад к заводским</button>
    </div>
  </div>

  <div class="admin-section">
    <h2>Управление статусами склонов</h2>
    <p class="subtitle">Измените статус трассы и нажмите «Сохранить».</p>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead><tr><th>ID</th><th>Название</th><th>Уровень</th><th>Длина</th><th>Статус</th></tr></thead>
        <tbody id="adminSlopesTable"></tbody>
      </table>
    </div>
    <div style="margin-top:20px;">
      <button class="btn-primary" style="background:#28a745;" onclick="saveSlopes()">Сохранить</button>
    </div>
  </div>

  <div class="admin-section">
    <h2>Журнал действий</h2>
    <p class="subtitle">Каждое изменение можно отменить кнопкой «Отменить».</p>
    <div style="overflow-x:auto;">
      <table class="table-admin">
        <thead><tr><th>Дата</th><th>Тип</th><th>Описание</th><th>Действия</th></tr></thead>
        <tbody id="adminLogTable"></tbody>
      </table>
    </div>
    <div style="margin-top:20px;">
      <button class="btn-primary" style="background:#6c757d;" onclick="clearLog()">Очистить журнал</button>
    </div>
  </div>
</div>
@endsection