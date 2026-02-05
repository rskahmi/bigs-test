<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $formData */
/** @var integer $id_form_data */

$this->title = 'Update Data Form';
$this->params['breadcrumbs'][] = ['label' => 'Data Forms', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="data-form-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <form method="post">
        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
               value="<?= Yii::$app->request->csrfToken ?>">

        <!-- POLIKLINIK -->
        <div class="form-group">
            <label>Poliklinik</label>
            <input type="text" name="formData[poliklinik]" class="form-control" required
                   value="<?= Html::encode($formData['poliklinik'] ?? '') ?>">
        </div>

        <!-- CARA MASUK -->
        <div class="form-group">
            <label>Cara Masuk</label>
            <?= Html::dropDownList(
                'formData[cara_masuk]',
                $formData['cara_masuk'] ?? null,
                [
                    'jalantanpabantuan' => 'Jalan tanpa bantuan',
                    'kursitanpabantuan' => 'Kursi tanpa bantuan',
                    'tempattidurdorong' => 'Tempat tidur dorong',
                    'lainlain' => 'Lain-lain'
                ],
                ['class' => 'form-control', 'prompt' => '-- Pilih Cara Masuk --']
            ) ?>
        </div>

        <!-- ANAMNESIS -->
        <div class="form-group">
            <label>Anamnesis Alergi</label>
            <?= Html::dropDownList(
                'formData[anamnesis]',
                $formData['anamnesis'] ?? null,
                [
                    'Auto' => 'Autoanamnesis',
                    'Aloa' => 'Aloanemnesis',
                ],
                ['class' => 'form-control', 'prompt' => '-- Pilih Anamnesis --']
            ) ?>
        </div>

        <!-- KELUHAN UTAMA -->
        <div class="form-group">
            <label>Keluhan Utama</label>
            <input type="text" name="formData[keluhan_utama]" class="form-control" required
                   value="<?= Html::encode($formData['keluhan_utama'] ?? '') ?>">
        </div>

        <!-- KEADAAN UMUM -->
        <div class="form-group">
            <label>Keadaan Umum</label>
            <?= Html::dropDownList(
                'formData[keadaan_umum]',
                $formData['keadaan_umum'] ?? null,
                [
                    'tidaktampaksakit' => 'Tidak tampak sakit',
                    'sakitringan' => 'Sakit ringan',
                    'sedang' => 'Sedang',
                    'berat' => 'Berat',
                ],
                ['class' => 'form-control', 'prompt' => '-- Pilih Keadaan Umum --']
            ) ?>
        </div>

        <!-- WARNA KULIT -->
        <div class="form-group">
            <label>Warna Kulit</label>
            <?= Html::dropDownList(
                'formData[warna_kulit]',
                $formData['warna_kulit'] ?? null,
                [
                    'normal' => 'Normal',
                    'sianosis' => 'Sianosis',
                    'pucat' => 'Pucat',
                    'kemerahan' => 'Kemerahan',
                ],
                ['class' => 'form-control', 'prompt' => '-- Pilih Warna Kulit --']
            ) ?>
        </div>

        <!-- KESADARAN -->
        <div class="form-group">
            <label>Kesadaran</label>
            <?= Html::dropDownList(
                'formData[kesadaran]',
                $formData['kesadaran'] ?? null,
                [
                    'composmetis' => 'Composmetis',
                    'apatis' => 'Apatis',
                    'somnolent' => 'Somnolent',
                    'sopor' => 'Sopor',
                    'soporokoma' => 'Soporokoma',
                    'koma' => 'Koma',
                ],
                ['class' => 'form-control', 'prompt' => '-- Pilih Kesadaran --']
            ) ?>
        </div>

        <!-- TANDA VITAL -->
        <div class="form-group">
            <label>Tanda Vital - TD</label>
            <input type="text" name="formData[tandavital_td]" class="form-control" required
                   value="<?= Html::encode($formData['tandavital_td'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tanda Vital - P</label>
            <input type="text" name="formData[tandavital_p]" class="form-control" required
                   value="<?= Html::encode($formData['tandavital_p'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tanda Vital - N</label>
            <input type="text" name="formData[tandavital_n]" class="form-control" required
                   value="<?= Html::encode($formData['tandavital_n'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tanda Vital - S</label>
            <input type="text" name="formData[tandavital_s]" class="form-control" required
                   value="<?= Html::encode($formData['tandavital_s'] ?? '') ?>">
        </div>

        <!-- FUNGSIONAL -->
        <div class="form-group">
            <label>Alat Bantu</label>
            <input type="text" name="formData[fungsional_alatbantu]" class="form-control"
                   value="<?= Html::encode($formData['fungsional_alatbantu'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Prothesa</label>
            <input type="text" name="formData[fungsional_prothesa]" class="form-control"
                   value="<?= Html::encode($formData['fungsional_prothesa'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Cacat Tubuh</label>
            <input type="text" name="formData[fungsional_cacattubuh]" class="form-control"
                   value="<?= Html::encode($formData['fungsional_cacattubuh'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>ADL</label>
            <?= Html::dropDownList(
                'formData[fungsional_adl]',
                $formData['fungsional_adl'] ?? null,
                ['mandiri' => 'Mandiri','dibantu' => 'Dibantu'],
                ['class' => 'form-control', 'prompt' => '-- Pilih ADL --']
            ) ?>
        </div>

        <div class="form-group">
            <label>Riwayat Jatuh</label>
            <?= Html::dropDownList(
                'formData[fungsional_riwayatjatuh]',
                $formData['fungsional_riwayatjatuh'] ?? null,
                ['+' => '+','-' => '-'],
                ['class' => 'form-control', 'prompt' => '-- Pilih Riwayat Jatuh --']
            ) ?>
        </div>

        <!-- BERAT & TINGGI BADAN -->
        <div class="form-group">
            <label>Berat Badan (kg)</label>
            <input type="number" id="bb" name="formData[antrapometri_beratbadan]" class="form-control"
                   value="<?= Html::encode($formData['antrapometri_beratbadan'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Tinggi Badan (cm)</label>
            <input type="number" id="tb" name="formData[antrapometri_tinggibadan]" class="form-control"
                   value="<?= Html::encode($formData['antrapometri_tinggibadan'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Panjang Badan (cm)</label>
            <input type="number" name="formData[antrapometri_panjangbadan]" class="form-control"
                   value="<?= Html::encode($formData['antrapometri_panjangbadan'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Lingkar Kepala (cm)</label>
            <input type="number" name="formData[antrapometri_lingkarkepala]" class="form-control"
                   value="<?= Html::encode($formData['antrapometri_lingkarkepala'] ?? '') ?>">
        </div>

        <!-- IMT OTOMATIS -->
        <div class="form-group">
            <label>IMT</label>
            <input type="text" id="imt" name="formData[antrapometri_imt]" class="form-control" readonly
                   value="<?= Html::encode($formData['antrapometri_imt'] ?? '') ?>">
        </div>

        <!-- STATUS GIZI -->
        <div class="form-group">
            <label>Status Gizi</label>
            <?= Html::dropDownList(
                'formData[statusgizi]',
                $formData['statusgizi'] ?? null,
                ['ideal'=>'Ideal','kurang'=>'Kurang','obesitas'=>'Obesitas / Overweight'],
                ['class' => 'form-control','prompt'=>'-- Pilih Status Gizi --']
            ) ?>
        </div>

        <!-- RIWAYAT PENYAKIT SEKARANG -->
        <div class="form-group">
            <label>Riwayat Penyakit Sekarang</label>
            <input type="text" name="formData[riwayatpenyakitsekarang]" class="form-control" required
                   value="<?= Html::encode($formData['riwayatpenyakitsekarang'] ?? '') ?>">
        </div>

        <!-- RIWAYAT PENYAKIT SEBELUMNYA -->
        <div class="form-group">
            <label>Riwayat Penyakit Sebelumnya</label>
            <?= Html::dropDownList(
                'formData[riwayatpenyakitsebelumnya]',
                $formData['riwayatpenyakitsebelumnya'] ?? null,
                ['dm'=>'DM','hipertensi'=>'Hipertensi','jantung'=>'Jantung','lainlain'=>'Lain-lain'],
                ['class' => 'form-control','prompt'=>'-- Pilih Riwayat Penyakit Sebelumnya --']
            ) ?>
        </div>

        <!-- RIWAYAT OPERASI -->
        <div class="form-group">
            <label>Riwayat Penyakit</label>
            <select id="riwayat_operasi" name="formData[riwayat_operasi]" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="Tidak" <?= ($formData['riwayat_operasi']??'')=='Tidak'?'selected':'' ?>>Tidak</option>
                <option value="Ya" <?= ($formData['riwayat_operasi']??'')=='Ya'?'selected':'' ?>>Ya</option>
            </select>
        </div>

        <div id="detail_operasi" style="display:<?= ($formData['riwayat_operasi']??'')=='Ya'?'block':'none' ?>;">
            <div class="form-group">
                <label>Operasi Apa</label>
                <input type="text" name="formData[operasi_apa]" class="form-control"
                       value="<?= Html::encode($formData['operasi_apa'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Kapan Operasi</label>
                <input type="date" name="formData[operasi_kapan]" class="form-control"
                       value="<?= Html::encode($formData['operasi_kapan'] ?? '') ?>">
            </div>
        </div>

        <!-- RIWAYAT PERNAH DIRAWAT -->
        <div class="form-group">
            <label>Riwayat Pernah Dirawat di RS</label>
            <select id="riwayat_rawat" name="formData[riwayat_rawat]" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="Tidak" <?= ($formData['riwayat_rawat']??'')=='Tidak'?'selected':'' ?>>Tidak</option>
                <option value="Ya" <?= ($formData['riwayat_rawat']??'')=='Ya'?'selected':'' ?>>Ya</option>
            </select>
        </div>

        <div id="detail_rawat" style="display:<?= ($formData['riwayat_rawat']??'')=='Ya'?'block':'none' ?>;">
            <div class="form-group">
                <label>Penyakit Apa</label>
                <input type="text" name="formData[penyakit_apa]" class="form-control"
                       value="<?= Html::encode($formData['penyakit_apa'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Kapan Dirawat</label>
                <input type="date" name="formData[rawat_kapan]" class="form-control"
                       value="<?= Html::encode($formData['rawat_kapan'] ?? '') ?>">
            </div>
        </div>

        <br>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>

</div>

<script>
    // HITUNG IMT
    function hitungIMT() {
        let bb = parseFloat(document.getElementById('bb').value);
        let tb = parseFloat(document.getElementById('tb').value);

        if (bb > 0 && tb > 0) {
            let tbMeter = tb / 100;
            let imt = bb / (tbMeter * tbMeter);
            let kategori = '';
            if (imt < 18.5) kategori = 'Kurus';
            else if (imt <= 25) kategori = 'Normal';
            else if (imt <= 27) kategori = 'Gemuk';
            else kategori = 'Obesitas';
            document.getElementById('imt').value = imt.toFixed(2) + ' (' + kategori + ')';
        } else {
            document.getElementById('imt').value = '';
        }
    }

    document.getElementById('bb')?.addEventListener('input', hitungIMT);
    document.getElementById('tb')?.addEventListener('input', hitungIMT);

    // DETAIL OPERASI & RAWAT
    document.getElementById('riwayat_operasi')?.addEventListener('change', function () {
        document.getElementById('detail_operasi').style.display = this.value === 'Ya' ? 'block' : 'none';
    });
    document.getElementById('riwayat_rawat')?.addEventListener('change', function () {
        document.getElementById('detail_rawat').style.display = this.value === 'Ya' ? 'block' : 'none';
    });
</script>
