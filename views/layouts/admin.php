<?php
use yii\helpers\Html;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
  <meta charset="<?= Yii::$app->charset ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?= Html::csrfMetaTags() ?>
  <title><?= Html::encode($this->title) ?></title>
  <?php $this->head() ?>
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .admin-header {
      background: linear-gradient(to right, #1d2b64, #f8cdda);
      color: white;
      padding: 15px 30px;
      font-size: 1.6rem;
      font-weight: bold;
    }
    .admin-content {
      padding: 20px 40px;
    }
  </style>
</head>
<body>
<?php $this->beginBody() ?>

<!-- <div class="admin-header">
    CYBER MANAGEMENT DASHBOARD
</div> -->

<div class="admin-content">
    <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? []]) ?>
    <?= $content ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
