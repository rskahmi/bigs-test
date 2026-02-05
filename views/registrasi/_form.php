<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Registrasi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="registrasi-form">

    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'no_rekam_medis')->textInput() ?>
    <?= $form->field($model, 'nama_pasien')->textInput() ?>
    <?= $form->field($model, 'tanggal_lahir')->input('date') ?>
    <?= $form->field($model, 'nik')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
