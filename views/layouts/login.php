<?php
use yii\helpers\Html;

$this->title = 'Login';
\yii\web\YiiAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>

    <!-- Favicon / Tab Logo -->
    <link rel="icon" type="image/png" href="<?= Yii::getAlias('@web') ?>/images/logo.png">

    <?php $this->head() ?>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('/images/gn.jpg');
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-size: contain;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center center;
        }

        .login-card {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .login-card h2 {
            margin-bottom: 10px;
            text-align: center;
            color: #1d3557;
        }

        .login-card p {
            text-align: center;
            margin-bottom: 25px;
            color: #6c757d;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        .form-group label {
            font-weight: 500;
            color: #333;
        }

        .btn-primary {
            background-color: #1d3557;
            color: #fff;
            border: none;
            padding: 10px;
            width: 100%;
            font-weight: bold;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #457b9d;
        }

        .checkbox label {
            color: #555;
        }

        .error-summary {
            color: red;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<div class="login-card">
    <?= $content ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
