<?php
use yii\helpers\Html;

/* @var $this yii\web\View */

$this->title = 'Админ-панель';
?>
<div class="admin-index">
    <br><h1><?= Html::encode($this->title) ?></h1><br>

    <div class="list-group">
        <?= Html::a('Пользователи', ['user/index'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Велосипеды', ['bike/index'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Аренда', ['rental/index'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Роли', ['role/index'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Статус аренды', ['rental-status/index'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Статус велосипеда', ['bike-status/index'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Тип велосипеда', ['bike-type/index'], ['class' => 'list-group-item list-group-item-action']) ?>
    </div>
</div>