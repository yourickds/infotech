<?php

namespace app\controllers;

use app\models\BooksAuthors;
use app\models\Books;
use app\models\Report;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\filters\VerbFilter;

/**
 * AuthorsController implements the CRUD actions for Authors model.
 */
class ReportController extends Controller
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
     * Lists all Authors models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $model = new Report();
        $model->load($this->request->get());

        $query = BooksAuthors::find()
            ->select(['books_authors.author_id', 'COUNT(books_authors.book_id) AS book_count'])
            ->groupBy('books_authors.author_id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10);

        if (!empty($model->year)) {
            $query->innerJoin('books', 'books.id = books_authors.book_id AND year = :year', [
                ':year' => $model->year
            ]);
        } else {
            $query->leftJoin('books', 'books.id = books_authors.book_id');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'model' => $model,
            'years' => Books::find()->select('year')->indexBy('year')->distinct()->column(),
        ]);
    }
}
