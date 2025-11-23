<?php

use app\models\Report;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var Report $model */
/** @var Array $years */

$this->title = 'Report';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="books-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['report/index']]); ?>

    <?= $form->field($model, 'year')->dropDownList($years) ?>

    <div class="form-group">
        <?= Html::submitButton('Find', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'author_id',
                'value' => function ($model) {
                    return $model->author->name;
                }
            ],
            'book_count',
        ],
    ]); ?>


</div>
