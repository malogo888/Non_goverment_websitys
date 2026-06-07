<?php

namespace backend\controllers;

use backend\models\Poverty;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;

/**
 * PovertyController implements the CRUD actions for Poverty model.
 */
class PovertyController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'create', 'update', 'delete', 'export', 'statistics'],
                        'allow' => true,
                        'roles' => ['@'], // Logged in users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST', 'GET'],
                ],
            ],
        ];
    }

    /**
     * Lists all Poverty records.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Poverty::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Poverty model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Poverty model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Poverty();
        $model->status = Poverty::STATUS_ACTIVE;

        if ($model->load(Yii::$app->request->post())) {
            // Calculate poverty level based on income and family size
            $model->calculatePovertyLevel();
            
            $model->created_by = Yii::$app->user->id;
            $model->updated_by = Yii::$app->user->id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Poverty record created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create poverty record.');
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Poverty model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // Recalculate poverty level
            $model->calculatePovertyLevel();
            
            $model->updated_by = Yii::$app->user->id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Poverty record updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update poverty record.');
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Poverty model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Poverty record deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * View statistics about poverty records
     * @return mixed
     */
    public function actionStatistics()
    {
        $totalRecords = Poverty::find()->count();
        
        $extremePoverty = Poverty::find()
            ->where(['poverty_level' => Poverty::POVERTY_LEVEL_EXTREME])
            ->count();
        
        $moderatePoverty = Poverty::find()
            ->where(['poverty_level' => Poverty::POVERTY_LEVEL_MODERATE])
            ->count();
        
        $mildPoverty = Poverty::find()
            ->where(['poverty_level' => Poverty::POVERTY_LEVEL_MILD])
            ->count();

        $averageIncome = Poverty::find()
            ->select(['AVG(monthly_income) as avg_income'])
            ->asArray()
            ->one()['avg_income'] ?? 0;

        $averageFamilySize = Poverty::find()
            ->select(['AVG(family_size) as avg_family_size'])
            ->asArray()
            ->one()['avg_family_size'] ?? 0;

        return $this->render('statistics', [
            'totalRecords' => $totalRecords,
            'extremePoverty' => $extremePoverty,
            'moderatePoverty' => $moderatePoverty,
            'mildPoverty' => $mildPoverty,
            'averageIncome' => $averageIncome,
            'averageFamilySize' => $averageFamilySize,
        ]);
    }

    /**
     * Finds the Poverty model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Poverty the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Poverty::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested poverty record does not exist.');
    }
}
