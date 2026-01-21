<?php

namespace iportal\api\contracts;

use yii\db\ActiveRecord;
use yii\data\ActiveDataProvider;

interface EntityInterface
{
    public function getOne(int $id): ActiveRecord;

    public function getList(int $perPage): ActiveDataProvider;

    public function addItem(array $params): bool;

    public function getError(): string;
}