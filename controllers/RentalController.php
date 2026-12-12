<?php

namespace app\controllers;

use app\models\Rental;
use app\models\RentalSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use Yii;
use yii\helpers\ArrayHelper;
use app\models\Bike;
use app\models\RentalStatus;
use app\models\User;

/**
 * RentalController implements the CRUD actions for Rental model.
 */
class RentalController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    // Обычный пользователь: свой список аренд и создание заявки
                    [
                        'actions' => ['index', 'create'],
                        'allow' => true,
                        'roles' => ['@'], // только авторизованные
                    ],
                    // Просмотр, редактирование и удаление — только администратор
                    [
                        'actions' => ['view', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->isAdmin();
                        },
                    ],
                ],
            ],
        ];
    }

    /*public function behaviors()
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
    }*/

    /**
     * Lists all Rental models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Rental model.
     * @param int $id ID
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
     * Creates a new Rental model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */

     public function actionCreate()
     {
         $model = new Rental();
     
         if (!Yii::$app->user->identity->isAdmin()) {
             $model->user_id = Yii::$app->user->id;
         }
     
         if ($model->load(Yii::$app->request->post())) {
             if (!Yii::$app->user->identity->isAdmin()) {
                 // Обычный пользователь не может оформить аренду на другого или задать статус
                 $model->user_id = Yii::$app->user->id;
                 $model->status_id = 1;
             }
         }

         if ($model->getIsNewRecord() && Yii::$app->request->isPost && $model->save()) {
             Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
             return $this->redirect(['/rental/index']);
             //return $this->redirect(['view', 'id' => $model->id]);
         }
     
         return $this->render('create', [
             'model' => $model,
             'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
             'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
             'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
         ]);
     }

    /*public function actionCreate()
    {
        $model = new Rental();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }*/

    /**
     * Updates an existing Rental model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Вы не можете редактировать чужую заявку.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Rental model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Rental model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Rental the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Rental::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
