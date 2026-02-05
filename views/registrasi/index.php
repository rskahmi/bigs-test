<?php

use app\models\Registrasi;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Registrasi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="registrasi-index container">

    <h1 class="my-4"><?= Html::encode($this->title) ?></h1>

    <div class="mb-3">
        <?= Html::a('Tambah Registrasi', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
        'summaryOptions' => ['class' => 'text-muted'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'no_registrasi',
                'label' => 'No Registrasi',
                
            ],
            [
                'attribute' => 'no_rekam_medis',
                'label' => 'No Rekam Medis',
                
            ],
            [
                'attribute' => 'nama_pasien',
                'label' => 'Nama Pasien',
                
            ],
            [
                'attribute' => 'tanggal_lahir',
                'format' => ['date', 'php:d-m-Y'],
                'label' => 'Tanggal Lahir',
                
            ],
            [
                'attribute' => 'nik',
                'label' => 'NIK',
                
            ],

            [
                'class' => ActionColumn::class,
                'header' => 'Aksi',
                'template' => '{input} {detail} {update} {delete}',
                'buttons' => [
                    'input' => function ($url, $model, $key) {
                        return Html::a(
                            '<i class="fas fa-file-medical"></i> Input',
                            ['data-form/create', 'id_registrasi' => $model->id_registrasi],
                            ['class' => 'btn btn-success btn-sm', 'title' => 'Input Data Form']
                        );
                    },
                    'detail' => function ($url, $model, $key) {
                        return Html::a(
                            '<i class="fas fa-info-circle"></i> Detail',
                            ['data-form/index', 'id_registrasi' => $model->id_registrasi],
                            ['class' => 'btn btn-info btn-sm', 'title' => 'Detail Data Form']
                        );
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a(
                            '<i class="fas fa-edit"></i> Edit',
                            $url,
                            ['class' => 'btn btn-warning btn-sm', 'title' => 'Edit Registrasi']
                        );
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a(
                            '<i class="fas fa-trash"></i> Hapus',
                            $url,
                            [
                                'class' => 'btn btn-danger btn-sm',
                                'title' => 'Hapus Registrasi',
                                'data-confirm' => 'Apakah Anda yakin ingin menghapus data ini?',
                                'data-method' => 'post',
                            ]
                        );
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    if ($action === 'input') {
                        return ['data-form/create', 'id_registrasi' => $model->id_registrasi];
                    }
                    if ($action === 'detail') {
                        return ['data-form/index', 'id_registrasi' => $model->id_registrasi];
                    }
                    return [$action, 'id' => $model->id_registrasi];
                },
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
