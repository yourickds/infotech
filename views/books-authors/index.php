<?php

use app\models\BooksAuthors;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Books Authors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="books-authors-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Books Authors', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'author_id',
                'value' => function($model){
                    return $model->author->name;
                }
            ],
            [
                'attribute' => 'book_id',
                'value' => function($model){
                    return $model->book->name;
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, BooksAuthors $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'author_id' => $model->author_id, 'book_id' => $model->book_id]);
                 }
            ],
        ],
    ]); ?>


</div>
