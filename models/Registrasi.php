<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "registrasi".
 *
 * @property string $id_registrasi
 * @property string|null $no_registrasi
 * @property string|null $no_rekam_medis
 * @property string|null $nama_pasien
 * @property string|null $tanggal_lahir
 * @property string|null $nik
 * @property string|null $create_by
 * @property string|null $create_time_at
 * @property string|null $update_by
 * @property string|null $update_time_at
 */
class Registrasi extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'registrasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['no_rekam_medis', 'nama_pasien', 'tanggal_lahir', 'nik'], 'required'],
            [['tanggal_lahir'], 'safe'],
            [['nik'], 'string', 'max' => 20],
            [['nama_pasien',], 'string', 'max' => 255],
            [['no_rekam_medis'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_registrasi' => 'Id Registrasi',
            'no_registrasi' => 'No Registrasi',
            'no_rekam_medis' => 'No Rekam Medis',
            'nama_pasien' => 'Nama Pasien',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nik' => 'Nik',
            'create_by' => 'Create By',
            'create_time_at' => 'Create Time At',
            'update_by' => 'Update By',
            'update_time_at' => 'Update Time At',
        ];
    }

    public static function generateNoRegistrasi()
    {
        $tanggal = date('Ymd');
        $count = self::find()
            ->where(['like', 'no_registrasi', "REG-$tanggal%", false])
            ->count();

        $urutan = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "REG-$tanggal-$urutan";
    }

    public static function primaryKey()
    {
        return ['id_registrasi'];
    }

    public function getDataForms()
    {
        return $this->hasMany(DataForm::class, ['id_registrasi' => 'id_registrasi']);
    }


}
