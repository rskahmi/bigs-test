<?php

use app\models\DataForm;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Data Forms';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="data-form-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [

            ['class' => 'yii\grid\SerialColumn'],
            'id_form_data',

            [
                'label' => 'No Registrasi',
                'value' => fn ($model) => $model->registrasi->no_registrasi ?? '-'
            ],
            [
                'label' => 'Nama Pasien',
                'value' => fn ($model) => $model->registrasi->nama_pasien ?? '-'
            ],

            // ===============================
            // RINGKASAN DATA (SUDAH DIMAPPING)
            // ===============================
            [
                'label' => 'Ringkasan Data',
                'format' => 'ntext',
                'value' => function ($model) {

                    $data = is_array($model->data)
                        ? $model->data
                        : json_decode($model->data, true);

                    if (!is_array($data)) {
                        return '-';
                    }

                    // === MAPPING SESUAI FORM ===
                    $caraMasukMap = [
                        'jalantanpabantuan'   => 'Jalan tanpa bantuan',
                        'kursitanpabantuan'  => 'Kursi tanpa bantuan',
                        'tempattidurdorong'  => 'Tempat tidur dorong',
                        'lainlain'           => 'Lain-lain',
                    ];

                    $anamnesisMap = [
                        'Auto' => 'Autoanamnesis',
                        'Aloa' => 'Aloanamnesis',
                    ];

                    $caraMasuk = $caraMasukMap[$data['cara_masuk'] ?? '']
                        ?? ($data['cara_masuk'] ?? '-');

                    $anamnesis = $anamnesisMap[$data['anamnesis'] ?? '']
                        ?? ($data['anamnesis'] ?? '-');

                    return
                        "Poliklinik : " . ($data['poliklinik'] ?? '-') . "\n" .
                        "Cara Masuk : " . $caraMasuk . "\n" .
                        "Anamnesis  : " . $anamnesis;
                }
            ],

            [
                'attribute' => 'create_time',
                'label' => 'Tanggal Dibuat',
                'format' => ['datetime', 'php:d-m-Y H:i:s'],
            ],

            // ===============================
            // ACTION BUTTON (TEXT ONLY)
            // ===============================
            [
                'class' => ActionColumn::class,
                'template' => '{detail} {update} {delete} {print}',
                'buttons' => [

                    'detail' => fn ($url, $model) =>
                        Html::a('Detail', ['detail', 'id_form_data' => $model->id_form_data], [
                            'class' => 'btn btn-info btn-sm'
                        ]),

                    'update' => fn ($url, $model) =>
                        Html::a('Update', ['update', 'id_form_data' => $model->id_form_data], [
                            'class' => 'btn btn-warning btn-sm'
                        ]),

                    'delete' => fn ($url, $model) =>
                        Html::a('Hapus', ['delete', 'id_form_data' => $model->id_form_data], [
                            'class' => 'btn btn-danger btn-sm',
                            'data-confirm' => 'Apakah anda yakin ingin menghapus data ini?',
                            'data-method' => 'post',
                        ]),

                    'print' => fn ($url, $model) =>
                        Html::a('Print', ['print', 'id_form_data' => $model->id_form_data], [
                            'class' => 'btn btn-primary btn-sm',
                            'target' => '_blank',
                        ]),
                ],
            ],
        ],
    ]); ?>

</div>
