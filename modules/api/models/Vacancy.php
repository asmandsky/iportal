<?php

namespace iportal\api\models;

use iportal\api\contracts\EntityInterface;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;
use yii\db\Exception;

/**
 * This is the model class for table "vacancy".
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property float $salary
 */
class Vacancy extends ActiveRecord implements EntityInterface
{
    public static function tableName(): string
    {
        return 'vacancy';
    }

    public function rules(): array
    {
        return [
            [['title', 'description', 'salary'], 'required'],
            [['description'], 'string'],
            [['salary'], 'number'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'salary' => 'Salary',
        ];
    }

    public function getOne(int $id): ActiveRecord
    {
        return self::findOne($id);
    }

    public function getList(int $perPage = 10): ActiveDataProvider
    {
        $query = self::find();

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $perPage,
            ]
        ]);
    }

    /**
     * @throws Exception
     */
    public function addItem(array $params): bool
    {
        if (!($this->load($params, '')
            && $this->validate()
        )) {
            return false;
        }

        return $this->save();
    }

    public function getError(): string
    {
        if (!empty($this->getErrors())) {
            return implode(
                "\n",
                $this->getErrorSummary(true)
            );
        }

        return '';
    }
}
