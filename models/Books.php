<?php

namespace app\models;

use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "books".
 *
 * @property int $id
 * @property string $name
 * @property int $year
 * @property string $description
 * @property string $isbn
 * @property string $photo
 * @property UploadedFile $imageFile
 */
class Books extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'books';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'year', 'description', 'isbn'], 'required'],
            [['year'], 'integer'],
            [['description'], 'string'],
            [['isbn'], 'match', 'pattern' => '/^\d{10,13}$/'],
            [['isbn'], 'unique'],
            [['name', 'isbn', 'photo'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'year' => 'Year',
            'description' => 'Description',
            'isbn' => 'Isbn',
            'photo' => 'Photo',
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            // Проверяем есть ли папка
            $books_dir = Yii::getAlias('@webroot/uploads/books/');
            if (!is_dir($books_dir)) {
                FileHelper::createDirectory($books_dir, 0775, true);
            }
            $filename = Yii::$app->security->generateRandomString() . '.' . $this->imageFile->extension;
            $this->imageFile->saveAs('uploads/books/' . $filename);
            return $filename;
        } else {
            return false;
        }
    }

}
