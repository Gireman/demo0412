<?php

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Аренда';
?>

<div class="rental-form container-form">

<h1><?= Html::encode($this->title) ?></h1><br>
    <?php $form = ActiveForm::begin([
        'layout' => 'horizontal',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'col-lg-4 col-form-label mr-lg-3'],
            'inputOptions' => ['class' => 'col-lg-7 form-control'],
            'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
        ],
    ]); ?>

    <?php if (Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя'])->label('Пользователь') ?>
    <?php endif; ?>

    <!--<?= $form->field($model, 'user_id')->textInput() ?>--<

    <!--<?= $form->field($model, 'bike_id')->textInput() ?>-->

    <?= $form->field($model, 'bike_id')->dropDownList($bikes, ['prompt' => 'Выберите велосипед'])->label('Велосипед') ?>

    <?= $form->field($model, 'start_time')->input('date')->label('Начало аренды') ?>

    <?= $form->field($model, 'end_time')->input('date')->label('Конец аренды') ?>

    <!--<?= $form->field($model, 'status_id')->textInput() ?>-->

    <div class="form-group">
        <?= Html::submitButton('Арендовать', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
