<?php

namespace app\controllers;

use app\models\Authors;
use app\models\Books;
use app\models\BooksAuthors;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * BooksController implements the CRUD actions for Books model.
 */
class BooksController extends Controller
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
                'access' => [
                    'class' => \yii\filters\AccessControl::class,
                    'rules' => [
                        [
                            'allow'   => true,
                            'actions' => ['index', 'view'],
                            'roles'   => ['?'],
                        ],
                        [
                            'allow'   => true,
                            'actions' => ['index', 'view', 'create', 'update', 'delete'],
                            'roles'   => ['@'],
                        ]
                    ],
                ]
            ]
        );
    }

    /**
     * Lists all Books models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Books::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Books model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $authorsIds = BooksAuthors::find()->select(['author_id'])->where(['book_id' => $id])->column();

        $dataProvider = new ActiveDataProvider([
            'query' => Authors::find()->where(['id' => $authorsIds]),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('view', [
            'model' => $this->findModel($id),
            'dataProvider' => $dataProvider,
            'modelBooksAuthors' => new BooksAuthors(),
            'authors' => Authors::find()->select(['name', 'id'])->indexBy('id')
                ->where(['not in', 'id', $authorsIds])->column(),
        ]);
    }

    /**
     * Creates a new Books model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Books();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                if ($model->imageFile = UploadedFile::getInstance($model, 'imageFile')) {
                    $filename = $model->upload();
                    if ($filename !== false) {
                        $model->imageFile = null;
                        $model->photo = $filename;
                        $model->save();
                    }
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Books model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            if ($model->imageFile = UploadedFile::getInstance($model, 'imageFile')) {
                $filename = $model->upload();
                if ($filename !== false) {
                    // Удаляем старое фото если есть
                    if (!empty($model->photo)) {
                        $file = \Yii::getAlias('@webroot/uploads/books/' . $model->photo);
                        if (file_exists($file)) {
                            unlink($file);
                        }
                    }
                    $model->imageFile = null;
                    $model->photo = $filename;
                    $model->save();
                }
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Books model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        // Проверяем есть ли файл и удаляем
        if (!empty($model->photo)) {
            $file = \Yii::getAlias('@webroot/uploads/books/' . $model->photo);
            if (file_exists($file)) {
                unlink($file);
            }
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Books model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Books the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Books::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
