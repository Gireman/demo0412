<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $searchModel app\models\RentalSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Арендованные велосипеды';

// Админ видит все аренды, остальные только свои
$identity = Yii::$app->user->identity;
$roleName = $identity
    ? (new \yii\db\Query())->select('name')->from('role')->where(['id' => $identity->role_id])->scalar()
    : '';
$isAdmin = in_array(mb_strtolower((string) $roleName), ['admin', 'администратор', 'админ']);

$dataProvider->query->with(['bike', 'status']);
if (!$isAdmin) {
    $dataProvider->query->andWhere(['rental.user_id' => Yii::$app->user->id]);
}
$dataProvider->sort->defaultOrder = ['start_time' => SORT_DESC];

$rentals = $dataProvider->getModels();

// «21 декабря 13:15»
$formatDate = function ($value) {
    if (!$value) {
        return '—';
    }
    $months = [1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
        'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
    $time = strtotime($value);

    return date('j', $time) . ' ' . $months[(int) date('n', $time)] . ' ' . date('H:i', $time);
};

// В bike.image может быть ссылка, путь от корня или только имя файла
$imageUrl = function ($image) {
    if (preg_match('~^(https?://|/)~', $image)) {
        return $image;
    }

    return Yii::getAlias('@web/images/') . $image; // папка с фото в web/
};
?>
<div class="rental-index">

    <section class="section section-head">
        <div><br>
            <h1><?= Html::encode($this->title) ?></h1>
            <p>Отслеживайте велосипеды, которые вы арендовали. Или арендуйте новый прямо сейчас!</p>
        </div>
        <?= Html::a('Арендовать', ['create'], ['class' => 'btn btn-accent']) ?>
    </section>

    <section class="band" style="border-bottom: none;">
        <div class="container">
            <?php if (!$rentals): ?>
                <p><?= $isAdmin ? 'Аренд пока нет.' : 'У вас пока нет аренд.' ?></p>
            <?php else: ?>
                <div class="cards">
                    <?php foreach ($rentals as $rental): ?>
                        <?php $bike = $rental->bike; ?>
                        <article class="card">
                            <?php if ($bike && $bike->image): ?>
                                <?= Html::img($imageUrl($bike->image), ['alt' => $bike->name]) ?>
                            <?php endif; ?>

                            <div class="card-body">
                                <div class="card-text">
                                    <h3><?= Html::encode($bike ? $bike->name : 'Велосипед №' . $rental->bike_id) ?></h3>
                                    <dl>
                                        <div>
                                            <dt>Начало аренды</dt>
                                            <dd class="mono"><?= $formatDate($rental->start_time) ?></dd>
                                        </div>
                                        <div>
                                            <dt>Конец аренды</dt>
                                            <dd class="mono"><?= $formatDate($rental->end_time) ?></dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="card-footer">
                                    <?php if ($isAdmin): ?>
                                        <span class="user-id">ID пользователя: <?= Html::encode($rental->user_id) ?></span>
                                    <?php endif; ?>
                                    <span class="btn btn-primary"><?= Html::encode($rental->status ? $rental->status->status : '—') ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?= LinkPager::widget([
                    'pagination' => $dataProvider->pagination,
                    'pageCssClass' => 'page-item',
                    'prevPageCssClass' => 'page-item',
                    'nextPageCssClass' => 'page-item',
                    'linkOptions' => ['class' => 'page-link'],
                    'disabledListItemSubTagOptions' => ['class' => 'page-link'],
                ]) ?>
            <?php endif; ?>
        </div>
    </section>

</div>