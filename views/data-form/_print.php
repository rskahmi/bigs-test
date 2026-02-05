<?php
$data = is_array($model->data) ? $model->data : json_decode($model->data, true);

function cek($val, $keyword)
{
    if (!$val) return '☐';
    return stripos($val, $keyword) !== false ? '☑' : '☐';
}
?>

<style>
body {
    font-family: sans-serif;
    font-size: 10px;
}
.title {
    text-align: center;
    font-weight: bold;
    font-size: 14px;
}
.subtitle {
    text-align: center;
    font-size: 11px;
}
.table {
    width: 100%;
    border-collapse: collapse;
}
.table td, .table th {
    border: 1px solid #000;
    padding: 3px;
    vertical-align: top;
}
.no-border td {
    border: none;
}
.checkbox {
    font-family: dejavusans;
}
.small {
    font-size: 9px;
}
</style>

<div class="title">PENGKAJIAN KEPERAWATAN</div>
<div class="subtitle">POLIKLINIK KEBIDANAN</div>

<br>

<table class="table no-border">
    <tr>
        <td width="65%">
            Nama Lengkap : <?= $model->registrasi->nama_pasien ?><br>
            Tanggal Lahir : <?= date('d-m-Y', strtotime($model->registrasi->tanggal_lahir)) ?><br>
            No. RM : <?= $model->registrasi->no_rekam_medis ?>
        </td>
        <td width="35%">
            Tanggal Pengkajian : <?= date('d-m-Y') ?><br>
            Jam : <?= date('H:i') ?><br>
            Poliklinik : <?= $data['poliklinik'] ?>
        </td>
    </tr>
</table>

<br>

<table class="table">
    <tr>
        <th width="4%">1</th>
        <th width="30%">Cara Masuk</th>
        <td>
    <span class="checkbox"><?= cek($data['cara_masuk'], 'jalantanpabantuan') ?></span> Jalan tanpa bantuan
    <span class="checkbox"><?= cek($data['cara_masuk'], 'kursitanpabantuan') ?></span> Kursi tanpa bantuan
    <span class="checkbox"><?= cek($data['cara_masuk'], 'tempattidurdorong') ?></span> Tempat tidur dorong
    <span class="checkbox"><?= cek($data['cara_masuk'], 'lainlain') ?></span> Lain-lain
</td>

    </tr>

    <tr>
    <th>2</th>
    <th>Anamnesis</th>
    <td>
        <?php
        $mapAnamnesis = [
            'Auto' => 'Autoanamnesis',
            'Aloa' => 'Aloanemnesis',
        ];

        echo $mapAnamnesis[$data['anamnesis']] ?? '-';
        ?>
    </td>
</tr>


    <tr>
        <th>3</th>
        <th>Keluhan Utama</th>
        <td><?= $data['keluhan_utama'] ?></td>
    </tr>

    <tr>
        <th rowspan="4">4</th>
        <th>Keadaan Umum</th>
        <td>
    <span class="checkbox"><?= cek($data['keadaan_umum'], 'tidaktampaksakit') ?></span> Tidak tampak sakit
    <span class="checkbox"><?= cek($data['keadaan_umum'], 'ringan') ?></span> Ringan
    <span class="checkbox"><?= cek($data['keadaan_umum'], 'sedang') ?></span> Sedang
    <span class="checkbox"><?= cek($data['keadaan_umum'], 'berat') ?></span> Berat
</td>

    </tr>

    <tr>
        <th>Warna Kulit</th>
        <td>
            <span class="checkbox"><?= cek($data['warna_kulit'], 'normal') ?></span> Normal
            <span class="checkbox"><?= cek($data['warna_kulit'], 'pucat') ?></span> Pucat
            <span class="checkbox"><?= cek($data['warna_kulit'], 'kemerahan') ?></span> Kemerahan
        </td>
    </tr>

    <tr>
        <th>Kesadaran</th>
        <td><?= $data['kesadaran'] ?></td>
    </tr>

    <tr>
        <th>Tanda Vital</th>
        <td>
            TD : <?= $data['tandavital_td'] ?> mmHg &nbsp;
            P : <?= $data['tandavital_p'] ?>/mnt &nbsp;
            N : <?= $data['tandavital_n'] ?>/mnt &nbsp;
            S : <?= $data['tandavital_s'] ?> °C
        </td>
    </tr>

    <tr>
        <th>5</th>
        <th>Fungsional</th>
        <td>
            Alat bantu : <?= $data['fungsional_alatbantu'] ?><br>
            Prothesa : <?= $data['fungsional_prothesa'] ?><br>
            Cacat tubuh : <?= $data['fungsional_cacattubuh'] ?><br>
            ADL : <?= $data['fungsional_adl'] ?><br>
            Riwayat jatuh : <?= $data['fungsional_riwayatjatuh'] ?>
        </td>
    </tr>

    <tr>
        <th>6</th>
        <th>Antrapometri</th>
        <td>
            BB : <?= $data['antrapometri_beratbadan'] ?> kg |
            TB : <?= $data['antrapometri_tinggibadan'] ?> cm |
            PB : <?= $data['antrapometri_panjangbadan'] ?> cm |
            LK : <?= $data['antrapometri_lingkarkepala'] ?> cm<br>
            IMT : <?= $data['antrapometri_imt'] ?? '-' ?>
        </td>
    </tr>

    <tr>
        <th>7</th>
        <th>Status Gizi</th>
        <td><?= $data['statusgizi'] ?></td>
    </tr>

    <tr>
        <th>8</th>
        <th>Riwayat Penyakit</th>
        <td>
            Sekarang : <?= $data['riwayatpenyakitsekarang'] ?><br>
            Sebelumnya : <?= $data['riwayatpenyakitsebelumnya'] ?><br>
            Keluarga : <?= $data['riwayatpenyakitkeluarga'] ?>
        </td>
    </tr>

    <tr>
        <th>9</th>
        <th>Riwayat Operasi</th>
        <td>
            <?= $data['riwayat_operasi'] ?><br>
            Operasi : <?= $data['operasi_apa'] ?> (<?= $data['operasi_kapan'] ?>)
        </td>
    </tr>

    <tr>
        <th>10</th>
        <th>Riwayat Rawat</th>
        <td>
            <?= $data['riwayat_rawat'] ?><br>
            Penyakit : <?= $data['penyakit_apa'] ?> (<?= $data['rawat_kapan'] ?>)
        </td>
    </tr>
</table>
