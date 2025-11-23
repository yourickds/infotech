<?php

namespace app\controllers;

use app\models\Authors;
use app\models\Books;
use app\models\BooksAuthors;
use app\models\Subscribers;
use app\services\sms\SmsPilot;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * BooksAuthorsController implements the CRUD actions for BooksAuthors model.
 */
class BooksAuthorsController extends Controller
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
     * Lists all BooksAuthors models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => BooksAuthors::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'author_id' => SORT_DESC,
                    'book_id' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single BooksAuthors model.
     * @param int $author_id Author ID
     * @param int $book_id Book ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($author_id, $book_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($author_id, $book_id),
        ]);
    }

    /**
     * Creates a new BooksAuthors model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new BooksAuthors();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                // У автора новая книга отправляем смс кто подписался на данного автора
                $subscribers = Subscribers::find()->where(['author_id' => $model->author_id])->all();
                $sms = new SmsPilot();
                $text = 'Уведомляем у автора '
                    . $model->author->name
                    . ' появилась новая книга "'
                    . $model->book->name . '"';
                foreach ($subscribers as $subscriber) {
                    $sms->send($subscriber->phone, $text);
                }
                return $this->redirect(['books/view', 'id' => $model->book_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => Authors::find()->select(['name', 'id'])->indexBy('id')->column(),
            'books' => Books::find()->select(['name', 'id'])->indexBy('id')->column(),
        ]);
    }

    /**
     * Updates an existing BooksAuthors model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $author_id Author ID
     * @param int $book_id Book ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($author_id, $book_id)
    {
        $model = $this->findModel($author_id, $book_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'author_id' => $model->author_id, 'book_id' => $model->book_id]);
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => Authors::find()->select(['name', 'id'])->indexBy('id')->column(),
            'books' => Books::find()->select(['name', 'id'])->indexBy('id')->column(),
        ]);
    }

    /**
     * Deletes an existing BooksAuthors model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $author_id Author ID
     * @param int $book_id Book ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($author_id, $book_id)
    {
        $this->findModel($author_id, $book_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the BooksAuthors model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $author_id Author ID
     * @param int $book_id Book ID
     * @return BooksAuthors the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($author_id, $book_id)
    {
        if (($model = BooksAuthors::findOne(['author_id' => $author_id, 'book_id' => $book_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
