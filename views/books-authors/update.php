<?php

use app\models\Authors;
use app\models\Books;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BooksAuthors $model */
/** @var Array<Authors> $authors */
/** @var Array<Books> $books */

$this->title = 'Update Books Authors: ' . $model->author_id;
$this->params['breadcrumbs'][] = ['label' => 'Books Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->author_id, 'url' => ['view', 'author_id' => $model->author_id, 'book_id' => $model->book_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="books-authors-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
        'books' => $books,
    ]) ?>

</div>
