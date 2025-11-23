<?php

use app\models\Authors;
use app\models\Books;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BooksAuthors $model */
/** @var yii\widgets\ActiveForm $form */
/** @var Array<Authors> $authors */
/** @var Array<Books> $books */
?>

<div class="books-authors-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'author_id')->dropDownList($authors, ['prompt' => 'Select Author']) ?>

    <?= $form->field($model, 'book_id')->dropDownList($books, ['prompt' => 'Select Book']) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
