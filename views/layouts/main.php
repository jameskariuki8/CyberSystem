<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>

    <!-- Favicon / Tab Logo -->
    <link rel="icon" type="image/png" href="<?= Yii::getAlias('@web') ?>/images/logo.png">

    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => Html::img('@web/images/logo.jpeg', ['alt'=>'Logo', 'style'=>'height:40px; border-radius: 5px; margin-right: 8px;']) . 'Cybatech',
        'brandUrl' => Yii::$app->homeUrl,
        'brandOptions' => ['class' => 'd-flex align-items-center text-white fw-bold'],
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top',
        ],
    ]);

    $menuItems = [
        ['label' => 'Home', 'url' => ['/site/dashboard']],
        ['label' => 'Employees', 'url' => ['/employees']],
        ['label' => 'Services', 'url' => ['/services']],
        ['label' => 'Stock', 'url' => ['/stock']],
        ['label' => 'Sell Items', 'url' => ['/stock-sales']],
        ['label' => 'Expenses', 'url' => ['/expenses']],
        ['label' => 'Users', 'url' => ['/users']],
        ['label' => 'Reports', 'url' => ['/reports']],
        ['label' => 'Restocking History', 'url' => ['/stock-restock-log']],
    ];

    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
    } else {
        $menuItems[] = [
            'label' => '<span class="rounded-circle bg-light text-dark px-3 py-1">' . Html::encode(Yii::$app->user->identity->username) . '</span>',
            'encode' => false,
            'items' => [
                [
                    'label' => 'Logout',
                    'url' => ['/site/logout'],
                    'linkOptions' => ['data-method' => 'post'],
                ],
            ],
            'dropDownOptions' => ['class' => 'dropdown-menu dropdown-menu-end']
        ];
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto'],
        'items' => $menuItems,
    ]);

    NavBar::end();
    ?>
</header>


<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="footer mt-auto ">
    <div class="container d-flex justify-content-center align-items-center" style="height: 60px;">
        <p class="mb-0 text-center">&copy; Cybatech Solutions Company  <?= date('Y') ?></p>
    </div>
</footer>


<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
