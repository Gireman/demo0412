<?php

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Регистрация';
?>

<div class="user-form container-form">

<h1><?= Html::encode($this->title) ?></h1><br>

    <?php $form = ActiveForm::begin([
        'layout' => 'horizontal',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'col-lg-2 col-form-label mr-lg-3'],
            'inputOptions' => ['class' => 'col-lg-7 form-control'],
            'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
        ],
    ]); ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Почта') ?>

    <?= $form->field($model, 'password_hash')->passwordInput(['maxlength' => true])->label('Пароль') ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->label('Телефон') ?>

    <!--<?= $form->field($model, 'role_id')->textInput() ?>-->

    <div class="form-group">
        <?= Html::submitButton('Зарегестрироваться', ['class' => 'btn btn-primary',]) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <p>
        Уже зарегестрированы?
        <a href="<?= Url::to(['site/login']) ?>" style="color: green;">Войти</a>
    </p>

</div>
