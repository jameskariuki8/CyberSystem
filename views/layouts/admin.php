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
      margin: 0;
    }

    .navbar {
      background: linear-gradient(to right, #1d2b64, #f8cdda);
      padding: 12px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      flex-wrap: wrap;
    }

    .navbar-brand {
      font-size: 1.5rem;
      font-weight: bold;
    }

    .navbar-menu {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .navbar-menu a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.3s ease;
    }

    .navbar-menu a:hover {
      opacity: 0.8;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      gap: 4px;
      cursor: pointer;
    }

    .hamburger div {
      width: 25px;
      height: 3px;
      background: white;
    }

    @media (max-width: 768px) {
      .navbar-menu {
        display: none;
        flex-direction: column;
        width: 100%;
        background: #1d2b64;
        padding: 10px 0;
      }

      .navbar-menu.show {
        display: flex;
      }

      .hamburger {
        display: flex;
      }
    }

    .admin-content {
      padding: 20px 40px;
    }
  </style>
</head>
<body>
<?php $this->beginBody() ?>

<div class="admin-header">
    CYBER MANAGEMENT DASHBOARD
</div>

<div class="admin-content">
    <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? []]) ?>
    <?= $content ?>
</div>

<script>
  function toggleMenu() {
    const menu = document.getElementById('navbarMenu');
    menu.classList.toggle('show');
  }
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
