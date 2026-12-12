<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\User */

$this->title = 'Регистрация';
//$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-create">

    <!--<br><h1><?= Html::encode($this->title) ?></h1><br>-->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
