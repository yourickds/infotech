<?php

use app\models\Authors;
use app\models\BooksAuthors;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Books $model */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var BooksAuthors $modelBooksAuthors */
/** @var Array<Authors> $authors */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Books', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="books-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'year',
            'description:ntext',
            'isbn',
            'photo',
        ],
    ]) ?>

    <h1>Авторы</h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Authors $model, $key, $index, $column) {
                    return Url::toRoute(['authors/'.$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

    <h1>Привязать автора</h1>

    <div class="books-authors-form">

        <?php $form = ActiveForm::begin(['action' => Url::to(['books-authors/create'])]); ?>

        <?= $form->field($modelBooksAuthors, 'author_id')->dropDownList($authors, ['prompt' => 'Select Author']) ?>

        <?= $form->field($modelBooksAuthors, 'book_id')
                ->hiddenInput(['value' => $model->id])->label(false) ?>

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>
