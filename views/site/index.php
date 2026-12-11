<?php

/* @var $this yii\web\View */

use yii\helpers\Url;

$this->title = 'ВелоТропа';
?>



<!-- Hero -->
<section class="container section">
      <div class="split">
        <div class="hero-text">
          <h1>Тихие лесные тропы на электровелосипеде</h1>
          <p>Выбирайте готовый маршрут по заповедному лесу или парку. Бесшумный электромотор мягко помогает на подъёмах, чтобы вы просто дышали хвойным воздухом.</p>

          <div class="hero-actions">
            <button type="button" class="btn btn-accent">Выбрать маршрут</button>
          </div>
        </div>

        <figure class="hero-figure">
          <img src="<?= Url::to('@web/images/first.jpg') ?>">
        </figure>
      </div>
    </section>

    <!-- Популярные эко-тропы -->
    <section id="routes" class="band band-lg">
      <div class="container">
        <div class="section-head">
          <div>
            <h2>Проверенные эко-тропы для неспешных прогулок</h2>
            
          </div>
          <a href="#bikes" class="link">
            Все маршруты
            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="cards">
          <article class="card">
            <img src="<?= Url::to('@web/images/second.jpg') ?>">
            <div class="card-body">
              <div class="card-text">
                <h3>Сосновый берег</h3>
                <p>Ровная утоптанная тропа вдоль реки, деревянные смотровые площадки и тихие скамейки у воды.</p>
              </div>
              <div class="card-footer" style="background-color: rgba(0, 0, 0, 0);">
                <span class="mono">~1 ч 20 мин</span>
                <a href="#bikes" class="link">Открыть трек</a>
              </div>
            </div>
          </article>

          <article class="card">
            <img src="<?= Url::to('@web/images/third.jpg') ?>">
            <div class="card-body">
              <div class="card-text">
                <h3>Заповедные озёра</h3>
                <p>Круговой маршрут мимо трёх лесных озёр с деревянными гатями, папоротниками и точкой отдыха.</p>
              </div>
              <div class="card-footer" style="background-color: rgba(0, 0, 0, 0);">
                <span class="mono">~2 ч 00 мин</span>
                <a href="#bikes" class="link">Открыть трек</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Технологии и парк электровелосипедов -->
    <section id="bikes" class="container section">
      <div class="split">
        <img class="bikes-photo" src="<?= Url::to('@web/images/fourth.jpg') ?>">

        <div class="bikes-text">
          <div class="intro">
            <h2>Технологии, которые берегут силы и лес</h2>
            
          </div>

          <article class="bike-card">
            <header>
              <h3>Forest Cruiser E-250</h3>
            </header>
            <p>Прямая комфортная посадка, корзина для термоса и встроенный навигатор по эко-тропам.</p>
            <footer>
              <div class="price">
                <span class="mono">650 ₽ / час</span>
              </div>
              <button type="button" class="btn btn-primary">
                Забронировать байк
              </button>
            </footer>
          </article>
        </div>
      </div>
    </section>

