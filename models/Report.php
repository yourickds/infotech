<?php

namespace app\models;

use yii\base\Model;

/**
 *
 * @property int $year
 */
class Report extends Model
{
    public $year;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['year'], 'required'],
            [['year'], 'integer'],
        ];
    }

}
