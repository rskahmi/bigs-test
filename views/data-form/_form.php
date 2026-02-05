<?php use yii\helpers\Html; ?>

<h3>Data Form</h3>

<form method="post">
    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
       value="<?= Yii::$app->request->csrfToken ?>">

    <!-- POLIKLINIK -->
    <div class="form-group">
        <label>Poliklinik</label>
        <input type="text" name="formData[poliklinik]" class="form-control" required>
    </div>

    <!-- CARA MASUK -->
    <div class="form-group">
        <label>Cara Masuk</label>
        <?= Html::dropDownList(
            'formData[cara_masuk]',
            null,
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
            null,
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
        <input type="text" name="formData[keluhan_utama]" class="form-control" required>
    </div>

    <!-- KEADAAN UMUM -->
    <div class="form-group">
        <label>Keadaan Umum</label>
        <?= Html::dropDownList(
            'formData[keadaan_umum]',
            null,
            [
                'tidaktampaksakit' => 'Tidak tampak sakit',
                'sakitringan' => 'Sakit ringan',
                'sedang' => 'Sedang',
                'berat' => 'Berat',
            ],
            ['class' => 'form-control', 'prompt' => '-- Pilih Keadaan Umum --']
        ) ?>
    </div>

    <!-- KEADAAN UMUM -->
    <div class="form-group">
        <label>Warna Kulit</label>
        <?= Html::dropDownList(
            'formData[warna_kulit]',
            null,
            [
                'normal' => 'Normal',
                'sianosis' => 'Sianosis',
                'pucat' => 'Pucat',
                'kemerahan' => 'Kemerahan',
            ],
            ['class' => 'form-control', 'prompt' => '-- Pilih Warna Kulit --']
        ) ?>
    </div>

     <!-- KEADAAN UMUM -->
    <div class="form-group">
        <label>Kesadaran</label>
        <?= Html::dropDownList(
            'formData[kesadaran]',
            null,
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
        <input type="text" name="formData[tandavital_td]" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Tanda Vital - P</label>
        <input type="text" name="formData[tandavital_p]" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Tanda Vital - N</label>
        <input type="text" name="formData[tandavital_n]" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Tanda Vital - S</label>
        <input type="text" name="formData[tandavital_s]" class="form-control" required>
    </div>

     <!-- FUNGSIONAL -->
    <div class="form-group">
        <label>Alat Bantu</label>
        <input type="text" name="formData[fungsional_alatbantu]" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Prothesa</label>
        <input type="text" name="formData[fungsional_prothesa]" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Cacat Tubuh</label>
        <input type="text" name="formData[fungsional_cacattubuh]" class="form-control" required>
    </div>

    <div class="form-group">
        <label>ADL</label>
        <?= Html::dropDownList(
            'formData[fungsional_adl]',
            null,
            [
                'mandiri' => 'Mandiri',
                'dibantu' => 'Dibantu',
            ],
            ['class' => 'form-control', 'prompt' => '-- Pilih ADL --']
        ) ?>
    </div>

    <div class="form-group">
        <label>Riwayat Jatuh</label>
        <?= Html::dropDownList(
            'formData[fungsional_riwayatjatuh]',
            null,
            [
                '+' => '+',
                '-' => '-',
            ],
            ['class' => 'form-control', 'prompt' => '-- Pilih Riwayat Jatuh --']
        ) ?>
    </div>

    <!-- BERAT & TINGGI BADAN -->
    <div class="form-group">
        <label>Berat Badan (kg)</label>
        <input type="number" id="bb" name="formData[antrapometri_beratbadan]" class="form-control">
    </div>

    <div class="form-group">
        <label>Tinggi Badan (cm)</label>
        <input type="number" id="tb" name="formData[antrapometri_tinggibadan]" class="form-control">
    </div>

    <div class="form-group">
        <label>Panjang Badan (cm)</label>
        <input type="number" name="formData[antrapometri_panjangbadan]" class="form-control">
    </div>

    <div class="form-group">
        <label>Lingkar Kepala (cm)</label>
        <input type="number" name="formData[antrapometri_lingkarkepala]" class="form-control">
    </div>

    <!-- IMT OTOMATIS -->
    <div class="form-group">
        <label>IMT</label>
        <input type="text" id="imt" name="formData[antrapometri_imt]" class="form-control" readonly>
    </div>



    <!-- STATUS GIZI -->
    <div class="form-group">
        <label>Status Gizi</label>
        <?= Html::dropDownList(
            'formData[statusgizi]',
            null,
            [
                'ideal' => 'Ideal',
                'kurang' => 'Kurang',
                'obesitas' => 'Obesitas / Overweight',
            ],
            ['class' => 'form-control', 'prompt' => '-- Pilih Status Gizi --']
        ) ?>
    </div>

    <!-- RIWAYAT PENYAKT SEKARANG -->
    <div class="form-group">
        <label>Riwayat Penyakit Sekarang</label>
        <input type="text" name="formData[riwayatpenyakitsekarang]" class="form-control" required>
    </div>

    <!-- RIWAYAT PENYAKIT SEBELUMNYA -->
    <div class="form-group">
        <label>Riwayat Penyakit Sebelumnya</label>
        <?= Html::dropDownList(
            'formData[riwayatpenyakitsebelumnya]',
            null,
            [
                'dm' => 'DM',
                'hipertensi' => 'Hipertensi',
                'jantung' => 'Jantung',
                'lainlain' => 'Lain-lain',
            ],
            ['class' => 'form-control', 'prompt' => '-- Pilih Riwayat Penyakit Sebelumnya --']
        ) ?>
    </div>

     <!-- RIWAYAT OPERASI -->
    <div class="form-group">
        <label>Riwayat Penyakit</label>
        <select id="riwayatpenyakit" name="formData[riwayatpenyakit]" class="form-control">
            <option value="">-- Pilih --</option>
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>

     <!-- RIWAYAT PENYAKIT KELUARGA -->
    <div class="form-group">
        <label>Riwayat Penyakit Keluarga</label>
        <input type="text" name="formData[riwayatpenyakitkeluarga]" class="form-control" required>
    </div>

    <!-- RIWAYAT OPERASI -->
    <div class="form-group">
        <label>Riwayat Operasi</label>
        <select id="riwayat_operasi" name="formData[riwayat_operasi]" class="form-control">
            <option value="">-- Pilih --</option>
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>

    <!-- DETAIL OPERASI -->
    <div id="detail_operasi" style="display:none;">
        <div class="form-group">
            <label>Operasi Apa</label>
            <input type="text" name="formData[operasi_apa]" class="form-control">
        </div>

        <div class="form-group">
            <label>Kapan Operasi</label>
            <input type="date" name="formData[operasi_kapan]" class="form-control">
        </div>
    </div>

    <!-- RIWAYAT OPERASI -->
    <div class="form-group">
        <label>Riwayat Pernah Dirawat di RS</label>
        <select id="riwayat_rawat" name="formData[riwayat_rawat]" class="form-control">
            <option value="">-- Pilih --</option>
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>
    </div>

     <!-- DETAIL OPERASI -->
    <div id="detail_rawat" style="display:none;">
        <div class="form-group">
            <label>Penyakit Apa</label>
            <input type="text" name="formData[penyakit_apa]" class="form-control">
        </div>

        <div class="form-group">
            <label>Kapan Dirawat</label>
            <input type="date" name="formData[rawat_kapan]" class="form-control">
        </div>
    </div>

    <br>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<!-- SCRIPT -->
<script>
    // HITUNG IMT
    function hitungIMT() {
        let bb = parseFloat(document.getElementById('bb').value);
        let tb = parseFloat(document.getElementById('tb').value);

        if (bb > 0 && tb > 0) {
            let tbMeter = tb / 100;
            let imt = bb / (tbMeter * tbMeter);
            let imtFix = imt.toFixed(2);

            let kategori = '';
            if (imt >= 18.5 && imt <= 25.0) {
                kategori = 'Normal';
            } else if (imt > 25.0 && imt <= 27.0) {
                kategori = 'Gemuk';
            } else if (imt < 18.5) {
                kategori = 'Kurus';
            } else if (imt > 27.0) {
                kategori = 'Obesitas';
            }

            // HASIL DALAM SATU FIELD
            document.getElementById('imt').value = imtFix + ' (' + kategori + ')';
        } else {
            document.getElementById('imt').value = '';
        }
    }

    // hitung otomatis
    document.getElementById('bb').addEventListener('input', hitungIMT);
    document.getElementById('tb').addEventListener('input', hitungIMT);

    // RIWAYAT OPERASI
    document.getElementById('riwayat_operasi').addEventListener('change', function () {
        document.getElementById('detail_operasi').style.display =
            this.value === 'Ya' ? 'block' : 'none';
    });

    // RIWAYAT RAWAT
    document.getElementById('riwayat_rawat').addEventListener('change', function () {
        document.getElementById('detail_rawat').style.display =
            this.value === 'Ya' ? 'block' : 'none';
    });
</script>
