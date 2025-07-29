<?php

use yii\helpers\Html;


$this->title = '📊 Reports Center';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-index container mt-4">

    <div class="card shadow-lg mb-4">
        <div class="card-header text-white" style="background: #1d2b64">
            <h4 class="mb-0">📅 Export Income Reports</h4>
        </div>
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4">
                    <h6 class="fw-bold">📌 Daily Reports</h6>
                    <?= Html::a('📄 PDF', ['export', 'type' => 'daily', 'format' => 'pdf'], ['class' => 'btn btn-danger btn-sm mb-2']) ?>
                    <?= Html::a('📊 Excel', ['export', 'type' => 'daily', 'format' => 'excel'], ['class' => 'btn btn-success btn-sm']) ?>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold">🗓️ Weekly Reports</h6>
                    <?= Html::a('📄 PDF', ['export', 'type' => 'weekly', 'format' => 'pdf'], ['class' => 'btn btn-danger btn-sm mb-2']) ?>
                    <?= Html::a('📊 Excel', ['export', 'type' => 'weekly', 'format' => 'excel'], ['class' => 'btn btn-success btn-sm']) ?>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold">📆 Monthly Reports</h6>
                    <?= Html::a('📄 PDF', ['export', 'type' => 'monthly', 'format' => 'pdf'], ['class' => 'btn btn-danger btn-sm mb-2']) ?>
                    <?= Html::a('📊 Excel', ['export', 'type' => 'monthly', 'format' => 'excel'], ['class' => 'btn btn-success btn-sm']) ?>
                </div>
            </div>

            <hr class="my-4">

            <div class="text-muted small">Click any button to instantly generate and download a report.</div>

        </div>
    </div>

</div>

<style>
    .reports-index .btn {
        width: 100px;
    }
</style>
