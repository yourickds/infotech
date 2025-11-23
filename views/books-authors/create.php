<?php

use app\models\Authors;
use app\models\Books;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BooksAuthors $model */
/** @var Array<Authors> $authors */
/** @var Array<Books> $books */

$this->title = 'Create Books Authors';
$this->params['breadcrumbs'][] = ['label' => 'Books Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="books-authors-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
        'books' => $books,
    ]) ?>

</div>
