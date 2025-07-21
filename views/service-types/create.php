<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ServiceTypes $model */

$this->title = 'Create Service Types';
$this->params['breadcrumbs'][] = ['label' => 'Service Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-types-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
