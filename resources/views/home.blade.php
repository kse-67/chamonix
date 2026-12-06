@extends('layouts.app')

@section('content')
<div id="page-home" class="page active">
  <div class="main-hero" id="mainHero">
    <div class="hero-slide active" style="background-image:url('/pic/монблан1.png')">
      <div class="hero-text"><p class="hero-top">Горнолыжная база</p><h1>Chamonix-Mont-Blanc</h1></div>
    </div>
    <div class="hero-slide" style="background-image:url('/pic/монблан2.png')">
      <div class="hero-text"><p class="hero-top">Новый сезон</p><h1>Зимний сезон 2026/2027</h1></div>
    </div>
    <div class="hero-slide" style="background-image:url('/pic/монблан3.png')">
      <div class="hero-text"><p class="hero-top">Обучение</p><h1>Уроки с профессионалами</h1></div>
    </div>
  </div>

  <div class="widget-row">
    <div class="widget-card"><div class="widget-icon"><i class="fas fa-temperature-low"></i></div><h3>Погода на вершине</h3><p>-5°C / ясно</p><span class="text-muted">В долине +2°C</span></div>
    <div class="widget-card">
      <div class="widget-icon" style="color:#e67e22;"><i class="fas fa-mountain"></i></div>
      <h3>Уровень лавинной опасности</h3><p>Умеренный (2 из 5)</p>
      <span style="color:#d35400;font-weight:600"><i class="fas fa-exclamation-triangle"></i> Соблюдайте осторожность</span>
    </div>
    <div class="widget-card"><div class="widget-icon"><i class="fas fa-flag-checkered"></i></div><h3>Статус трасс</h3><p>9/10 трасс открыты</p><span style="color:#1A2A3A;font-weight:600">Подъёмники работают</span></div>
  </div>

  <h2 style="text-align:left; margin-bottom:24px; font-size:36px;">Выберите ски-пасс или экипировку</h2>
  <div class="promo-grid">
    <div class="promo-tile dark-blue wide" onclick="window.location.href='/skipass'">
      <div class="promo-icon"><i class="fas fa-person-skiing"></i></div>
      <div><h3>Катайтесь дольше — платите меньше!</h3><p>Многодневные ски-пассы с выгодой до 20%</p></div>
      <button class="btn-white">Выбрать даты</button>
    </div>
    <div class="promo-tile" onclick="window.location.href='/skipass'">
      <div class="promo-icon"><i class="fas fa-person-snowboarding"></i></div>
      <div><h3>Сезонные ски-пассы</h3><p>Твой безлимитный пропуск в зиму</p></div>
      <button class="btn-white">Купить</button>
    </div>
    <div class="promo-tile" onclick="window.location.href='/equipment'">
      <div class="promo-icon"><span class="emoji-icon">🎿</span></div>
      <div><h3>Прокат экипировки</h3><p>Лыжи, сноуборды и защита по лучшим ценам</p></div>
      <button class="btn-white">Выбрать снаряжение</button>
    </div>
    <div class="promo-tile" onclick="window.location.href='/skipass'">
      <div class="promo-icon"><i class="fas fa-calendar-day"></i></div>
      <div><h3>Ски-пасс выходного дня</h3><p>Всего 2 дня — максимум впечатлений</p></div>
      <button class="btn-white">Купить</button>
    </div>
    <div class="promo-tile" onclick="window.location.href='/skipass'">
      <div class="promo-icon"><i class="fas fa-snowflake"></i></div>
      <div><h3>Абонемент для новичков</h3><p>Занятия с инструктором и мягкие трассы</p></div>
      <button class="btn-white">Подробнее</button>
    </div>
  </div>

  <h2 style="text-align:left; margin-bottom:24px; font-size:36px;">Наши инструкторы</h2>
  <div class="instructors-grid">
    <div class="instructor-card"><img src="/pic/inst1.png" alt="Алексей Морозов"><h3>Алексей Морозов</h3><p>Горные лыжи · 10 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst2.png" alt="Елена Волкова"><h3>Елена Волкова</h3><p>Сноуборд · 8 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst3.png" alt="Дмитрий Соколов"><h3>Дмитрий Соколов</h3><p>Фрирайд · 12 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst4.png" alt="Мария Иванова"><h3>Мария Иванова</h3><p>Сноуборд · 6 лет опыта</p><div class="stars">★★★★★</div></div>
    <div class="instructor-card"><img src="/pic/inst5.png" alt="Сергей Козлов"><h3>Сергей Козлов</h3><p>Фрирайд · 9 лет опыта</p><div class="stars">★★★★★</div></div>
  </div>

  <h2 style="text-align:left; margin-bottom:24px; font-size:36px;">Как забронировать</h2>
  <div class="steps-grid">
    <div class="step-card"><div class="step-number">01</div><div class="step-icon"><i class="fas fa-calendar-check"></i></div><h3>Выберите даты и услугу</h3><p>Ски-пасс, экипировка или урок с инструктором — настройте параметры в конструкторе.</p></div>
    <div class="step-card"><div class="step-number">02</div><div class="step-icon"><i class="fas fa-layer-group"></i></div><h3>Укажите модель</h3><p>В модальном окне видно, сколько единиц каждой модели доступно прямо сейчас.</p></div>
    <div class="step-card"><div class="step-number">03</div><div class="step-icon"><i class="fas fa-credit-card"></i></div><h3>Оплатите онлайн</h3><p>Картой прямо в личном кабинете — без кассы и очередей.</p></div>
    <div class="step-card"><div class="step-number">04</div><div class="step-icon"><i class="fas fa-circle-check"></i></div><h3>Забирайте на базе</h3><p>Покажите номер заказа на стойке — снаряжение и ски-пасс будут ждать вас.</p></div>
  </div>

  <div class="info-block"><h2>Почему выбирают Шамони?</h2><p>Шамони — это уникальное сочетание дикой природы Альп и комфорта мирового уровня. Здесь вас ждут захватывающие дух пейзажи, богатая история первых зимних Олимпийских игр, а также лучшие рестораны и спа-центры. Независимо от вашего уровня подготовки, вы найдёте трассы и активности по душе.</p></div>
</div>
@endsection