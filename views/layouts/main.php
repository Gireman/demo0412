<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

AppAsset::register($this);

// Мобильное меню («бургер»): закрывается по Esc и по клику вне меню
$this->registerJs(<<<'JS'
(function () {
    var $menu = $('.navbar-collapse');
    function closeMenu() {
        if ($menu.hasClass('show')) { $menu.collapse('hide'); }
    }
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { closeMenu(); } });
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.navbar').length) { closeMenu(); }
    });
})();
JS
);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head class="site-header">
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <?php
    NavBar::begin([
        'brandLabel' => '<span class = "logo">ВелоТропа</span>',
        'brandUrl' => ['/site/index'],
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-dark fixed-top',
        ],
    ]);
    echo Nav::widget([
        'options' => ['class' => 'main-nav'],
        'items' => [
            ['label' => 'Главная', 'url' => ['/site/index'], 'linkOptions' => ['style' => 'color: #414942;']],
            //['label' => 'О нас', 'url' => ['/site/about'], 'linkOptions' => ['style' => 'color: #414942;']],
            ['label' => 'Электровелосипеды', 'url' => ['/rental/index'], 'linkOptions' => ['style' => 'color: #414942;']],
            ['label' => 'Админ-панель', 'url' => ['/admin/index'], 'linkOptions' => ['style' => 'color: #414942;'],
                'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin(),],
            Yii::$app->user->isGuest ? (
                //Html::tag('label', 'Войти', ['class' => 'btn btn-accent'])
                ['label' => 'Войти', 'url' => ['/site/login'], 'linkOptions' => ['class' => 'btn btn-nav']]
            ) : (
                '<li>'
                . Html::beginForm(['/site/logout'], 'post', ['class' => 'form-inline'])
                . Html::submitButton('Выйти', ['class' => 'btn btn-nav'])
                . Html::endForm()
                . '</li>'
            )
        ],
    ]);
    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0">
    <div class="container">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="footer mt-auto py-3">
    <div class="container">
        <p class="float-left">&copy; ВелоТропа <?= date('Y') ?></p>
        <p class="float-right">Создано Vaxxot</p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
