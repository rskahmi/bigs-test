<?php
use yii\helpers\Html;

/** @var $model app\models\DataForm */

// pastikan data array
$data = is_array($model->data)
    ? $model->data
    : json_decode($model->data, true);

$data = is_array($data) ? $data : [];

/* ================= MAPPING LABEL ================= */
$labels = [
    'poliklinik' => 'Poliklinik',
    'cara_masuk' => 'Cara Masuk',
    'anamnesis' => 'Anamnesis',
    'keluhan_utama' => 'Keluhan Utama',
    'keadaan_umum' => 'Keadaan Umum',
    'warna_kulit' => 'Warna Kulit',
    'kesadaran' => 'Kesadaran',

    'tandavital_td' => 'TD',
    'tandavital_p' => 'P',
    'tandavital_n' => 'N',
    'tandavital_s' => 'Suhu',

    'fungsional_alatbantu' => 'Alat Bantu',
    'fungsional_prothesa' => 'Prothesa',
    'fungsional_cacattubuh' => 'Cacat Tubuh',
    'fungsional_adl' => 'ADL',
    'fungsional_riwayatjatuh' => 'Riwayat Jatuh',

    'antrapometri_beratbadan' => 'Berat Badan (kg)',
    'antrapometri_tinggibadan' => 'Tinggi Badan (cm)',
    'antrapometri_panjangbadan' => 'Panjang Badan (cm)',
    'antrapometri_lingkarkepala' => 'Lingkar Kepala (cm)',
    'antrapometri_imt' => 'IMT',

    'statusgizi' => 'Status Gizi',
    'riwayatpenyakitsekarang' => 'Riwayat Penyakit Sekarang',
    'riwayatpenyakitsebelumnya' => 'Riwayat Penyakit Sebelumnya',
    'riwayatpenyakitkeluarga' => 'Riwayat Penyakit Keluarga',

    'riwayat_operasi' => 'Riwayat Operasi',
    'operasi_apa' => 'Operasi Apa',
    'operasi_kapan' => 'Kapan Operasi',

    'riwayat_rawat' => 'Riwayat Pernah Dirawat',
    'penyakit_apa' => 'Penyakit Apa',
    'rawat_kapan' => 'Kapan Dirawat',
];

/* ================= MAPPING VALUE ================= */
$valueMap = [
    'cara_masuk' => [
        'jalantanpabantuan' => 'Jalan tanpa bantuan',
        'kursitanpabantuan' => 'Kursi tanpa bantuan',
        'tempattidurdorong' => 'Tempat tidur dorong',
        'lainlain' => 'Lain-lain',
    ],
    'anamnesis' => [
        'Auto' => 'Autoanamnesis',
        'Aloa' => 'Aloanamnesis',
    ],
    'keadaan_umum' => [
        'tidaktampaksakit' => 'Tidak tampak sakit',
        'sakitringan' => 'Sakit ringan',
        'sedang' => 'Sedang',
        'berat' => 'Berat',
    ],
    'warna_kulit' => [
        'normal' => 'Normal',
        'sianosis' => 'Sianosis',
        'pucat' => 'Pucat',
        'kemerahan' => 'Kemerahan',
    ],
    'kesadaran' => [
        'composmetis' => 'Composmetis',
        'apatis' => 'Apatis',
        'somnolent' => 'Somnolent',
        'sopor' => 'Sopor',
        'soporokoma' => 'Soporokoma',
        'koma' => 'Koma',
    ],
    'fungsional_adl' => [
        'mandiri' => 'Mandiri',
        'dibantu' => 'Dibantu',
    ],
    'statusgizi' => [
        'ideal' => 'Ideal',
        'kurang' => 'Kurang',
        'obesitas' => 'Obesitas / Overweight',
    ],
];
?>

<style>
.detail-box {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 20px;
    background: #fafafa;
}
.table-detail {
    width: 100%;
    border-collapse: collapse;
}
.table-detail th {
    background: #f0f0f0;
    width: 30%;
    text-align: left;
}
.table-detail th,
.table-detail td {
    border: 1px solid #ccc;
    padding: 8px;
}
.action-btn {
    margin-bottom: 15px;
    display: flex;
    gap: 10px;
}
</style>

<h2>Detail Data Form</h2>
<hr>

<!-- ACTION BUTTON -->
<div class="action-btn">
    <?= Html::a(
        '← Kembali',
        ['index', 'id_registrasi' => $model->id_registrasi],
        ['class' => 'btn btn-secondary']
    ) ?>

    <?= Html::a(
        '🖨 Print PDF',
        ['print', 'id_form_data' => $model->id_form_data],
        ['class' => 'btn btn-danger', 'target' => '_blank']
    ) ?>
</div>

<!-- ================= DATA PASIEN ================= -->
<div class="detail-box">
    <h4>Data Pasien</h4>
    <table class="table-detail">
        <tr>
            <th>No Registrasi</th>
            <td><?= Html::encode($model->registrasi->no_registrasi ?? '-') ?></td>
        </tr>
        <tr>
            <th>Nama Pasien</th>
            <td><?= Html::encode($model->registrasi->nama_pasien ?? '-') ?></td>
        </tr>
        <tr>
            <th>No Rekam Medis</th>
            <td><?= Html::encode($model->registrasi->no_rekam_medis ?? '-') ?></td>
        </tr>
        <tr>
            <th>Tanggal Dibuat</th>
            <td><?= Html::encode($model->create_time) ?></td>
        </tr>
    </table>
</div>

<!-- ================= DATA PENGKAJIAN ================= -->
<div class="detail-box">
    <h4>Data Pengkajian</h4>
    <table class="table-detail">
        <?php foreach ($labels as $key => $label): ?>
            <?php if (!isset($data[$key]) || $data[$key] === '') continue; ?>
            <tr>
                <th><?= Html::encode($label) ?></th>
                <td>
                    <?php
                    $val = $data[$key];

                    if (isset($valueMap[$key][$val])) {
                        echo Html::encode($valueMap[$key][$val]);
                    } elseif (is_array($val)) {
                        echo Html::encode(implode(', ', $val));
                    } else {
                        echo Html::encode($val);
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
