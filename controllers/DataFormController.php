<?php

namespace app\controllers;

use Yii;
use app\models\DataForm;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DataFormController implements the CRUD actions for DataForm model.
 */
class DataFormController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all DataForm models.
     *
     * @return string
     */
    public function actionIndex($id_registrasi = null)
    {
        $query = DataForm::find()
            ->with('registrasi')
            ->where(['is_delete' => 0]);

        if ($id_registrasi !== null) {
            $query->andWhere(['id_registrasi' => $id_registrasi]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'id_registrasi' => $id_registrasi,
        ]);
    }





    /**
     * Displays a single DataForm model.
     * @param string $id_form_data Id Form Data
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_form_data)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_form_data),
        ]);
    }

    /**
     * Creates a new DataForm model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($id_registrasi)
    {
        $model = new DataForm();
        $model->id_registrasi = $id_registrasi;
        $model->id_form = 1; // misal 1 = form rawat jalan

        if (Yii::$app->request->isPost) {
            $formData = Yii::$app->request->post('formData');

            $model->data = [
                'poliklinik' => $formData['poliklinik'] ?? null,
                'cara_masuk' => $formData['cara_masuk'] ?? null,
                'anamnesis' => $formData['anamnesis'] ?? null,
                'keluhan_utama' => $formData['keluhan_utama'] ?? null,
                'keadaan_umum' => $formData['keadaan_umum'] ?? null,
                'warna_kulit' => $formData['warna_kulit'] ?? null,
                'kesadaran' => $formData['kesadaran'] ?? null,
                'tandavital_td' => $formData['tandavital_td'] ?? null,
                'tandavital_p' => $formData['tandavital_p'] ?? null,
                'tandavital_n' => $formData['tandavital_n'] ?? null,
                'tandavital_s' => $formData['tandavital_s'] ?? null,
                'fungsional_alatbantu' => $formData['fungsional_alatbantu'] ?? null,
                'fungsional_prothesa' => $formData['fungsional_prothesa'] ?? null,
                'fungsional_cacattubuh' => $formData['fungsional_cacattubuh'] ?? null,
                'fungsional_adl' => $formData['fungsional_adl'] ?? null,
                'fungsional_riwayatjatuh' => $formData['fungsional_riwayatjatuh'] ?? null,
                'antrapometri_beratbadan' => $formData['antrapometri_beratbadan'] ?? null,
                'antrapometri_tinggibadan' => $formData['antrapometri_tinggibadan'] ?? null,
                'antrapometri_panjangbadan' => $formData['antrapometri_panjangbadan'] ?? null,
                'antrapometri_lingkarkepala' => $formData['antrapometri_lingkarkepala'] ?? null,
                'antrapometri_imt' => $formData['antrapometri_imt'] ?? null,
                'statusgizi' => $formData['statusgizi'] ?? null,
                'riwayatpenyakitsekarang' => $formData['riwayatpenyakitsekarang'] ?? null,
                'riwayatpenyakitsebelumnya' => $formData['riwayatpenyakitsebelumnya'] ?? null,
                'riwayatpenyakit' => $formData['riwayatpenyakit'] ?? null,
                'riwayatpenyakitkeluarga' => $formData['riwayatpenyakitkeluarga'] ?? null,
                'riwayat_operasi' => $formData['riwayat_operasi'] ?? null,
                'operasi_apa' => $formData['operasi_apa'] ?? null,
                'operasi_kapan' => $formData['operasi_kapan'] ?? null,
                'riwayat_rawat' => $formData['riwayat_rawat'] ?? null,
                'penyakit_apa' => $formData['penyakit_apa'] ?? null,
                'rawat_kapan' => $formData['rawat_kapan'] ?? null,
            ];

            $model->create_by = Yii::$app->user->isGuest ? 0 : Yii::$app->user->id;
            $model->create_time = date('Y-m-d H:i:s');
            $model->is_delete = false;

            if ($model->save(false)) {
                return $this->redirect([
                    'index',
                    'id_registrasi' => $model->id_registrasi
                ]);
            }

        }

        return $this->render('create', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing DataForm model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id_form_data Id Form Data
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_form_data)
    {
        $model = $this->findModel($id_form_data);

        // Ambil data lama
        $formData = $model->data ?? [];

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('formData', []);

            // Masukkan nilai baru ke $model->data
            $model->data = [
    'poliklinik' => $post['poliklinik'] ?? null,
    'cara_masuk' => $post['cara_masuk'] ?? null,
    'anamnesis' => $post['anamnesis'] ?? null,
    'keluhan_utama' => $post['keluhan_utama'] ?? null,
    'keadaan_umum' => $post['keadaan_umum'] ?? null,
    'warna_kulit' => $post['warna_kulit'] ?? null,
    'kesadaran' => $post['kesadaran'] ?? null,
    'tandavital_td' => $post['tandavital_td'] ?? null,
    'tandavital_p' => $post['tandavital_p'] ?? null,
    'tandavital_n' => $post['tandavital_n'] ?? null,
    'tandavital_s' => $post['tandavital_s'] ?? null,
    'fungsional_alatbantu' => $post['fungsional_alatbantu'] ?? null,
    'fungsional_prothesa' => $post['fungsional_prothesa'] ?? null,
    'fungsional_cacattubuh' => $post['fungsional_cacattubuh'] ?? null,
    'fungsional_adl' => $post['fungsional_adl'] ?? null,
    'fungsional_riwayatjatuh' => $post['fungsional_riwayatjatuh'] ?? null,
    'antrapometri_beratbadan' => $post['antrapometri_beratbadan'] ?? null,
    'antrapometri_tinggibadan' => $post['antrapometri_tinggibadan'] ?? null,
    'antrapometri_panjangbadan' => $post['antrapometri_panjangbadan'] ?? null,
    'antrapometri_lingkarkepala' => $post['antrapometri_lingkarkepala'] ?? null,
    'antrapometri_imt' => $post['antrapometri_imt'] ?? null,
    'statusgizi' => $post['statusgizi'] ?? null,
    'riwayatpenyakitsekarang' => $post['riwayatpenyakitsekarang'] ?? null,
    'riwayatpenyakitsebelumnya' => $post['riwayatpenyakitsebelumnya'] ?? null,
    'riwayatpenyakit' => $post['riwayatpenyakit'] ?? null,
    'riwayatpenyakitkeluarga' => $post['riwayatpenyakitkeluarga'] ?? null,
    'riwayat_operasi' => $post['riwayat_operasi'] ?? null,
    'operasi_apa' => $post['operasi_apa'] ?? null,
    'operasi_kapan' => $post['operasi_kapan'] ?? null,
    'riwayat_rawat' => $post['riwayat_rawat'] ?? null,
    'penyakit_apa' => $post['penyakit_apa'] ?? null,
    'rawat_kapan' => $post['rawat_kapan'] ?? null,
];


            $model->update_by = Yii::$app->user->isGuest ? 0 : Yii::$app->user->id;
            $model->update_time_at = date('Y-m-d H:i:s');

            if ($model->save(false)) {
                return $this->redirect(['index', 'id_registrasi' => $model->id_registrasi]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'formData' => $formData,
        ]);
    }


    /**
     * Deletes an existing DataForm model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id_form_data Id Form Data
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_form_data)
    {
        $model = $this->findModel($id_form_data);

        // SIMPAN ID REGISTRASI SEBELUM DIHAPUS
        $idRegistrasi = $model->id_registrasi;

        // SOFT DELETE
        $model->is_delete = true;
        $model->update_time_at = date('Y-m-d H:i:s');
        $model->save(false);

        // KEMBALI KE DATAFORM PASIEN TERSEBUT
        return $this->redirect([
            'index',
            'id_registrasi' => $idRegistrasi
        ]);
    }



    /**
     * Finds the DataForm model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id_form_data Id Form Data
     * @return DataForm the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_form_data)
    {
        if (($model = DataForm::findOne(['id_form_data' => $id_form_data])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionDetail($id_form_data)
{
    $model = $this->findModel($id_form_data);
    return $this->render('detail', ['model' => $model]);
}




    public function actionPrint($id_form_data)
    {
        $model = $this->findModel($id_form_data);

        // Load library mPDF
        $mpdf = new \Mpdf\Mpdf();

        // Contoh konten PDF, sesuaikan dengan data
        $html = $this->renderPartial('_print', ['model' => $model]);

        $mpdf->WriteHTML($html);
        return $mpdf->Output('dataform-' . $model->id_form_data . '.pdf', 'I'); // Tampilkan di browser
    }



}
