<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "data_form".
 *
 * @property string $id_form_data
 * @property string|null $id_form
 * @property string|null $id_registrasi
 * @property string|null $data
 * @property bool|null $is_delete
 * @property string|null $create_by
 * @property string|null $update_by
 * @property string|null $create_time
 * @property string|null $update_time_at
 */
class DataForm extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_form';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // ID
            [['id_form', 'id_registrasi'], 'integer'],

            // Primary key (kalau auto increment, boleh dihapus required)
            [['id_form_data']],

            // JSON / data bebas
            [['data'], 'safe'],

            // Boolean
            [['is_delete'], 'boolean'],

            // User tracking
            [['create_by', 'update_by'], 'string'],

            // Timestamp
            [['create_time', 'update_time_at'], 'safe'],

            // Unique
            [['id_form_data'], 'unique'],
        ];
    }


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_form_data' => 'Id Form Data',
            'id_form' => 'Id Form',
            'id_registrasi' => 'Id Registrasi',
            'data' => 'Data',
            'is_delete' => 'Is Delete',
            'create_by' => 'Create By',
            'update_by' => 'Update By',
            'create_time' => 'Create Time',
            'update_time_at' => 'Update Time At',
        ];
    }

    public function getRegistrasi()
    {
        return $this->hasOne(\app\models\Registrasi::class, ['id_registrasi' => 'id_registrasi']);
    }

    

}
