<?php

declare(strict_types=1);

namespace iportal\api\repository;

use iportal\api\contracts\EntityInterface;
use iportal\api\DTO\VacancyDTO;
use iportal\api\models\Vacancy;
use yii\data\ActiveDataProvider;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

class VacancyRepository
{
    /** @var int */
    public const DEFAULT_LIMIT = 20;

    private EntityInterface $vacancy;

    public function __construct(EntityInterface $vacancy)
    {
        $this->vacancy = $vacancy;
    }

    /**
     * @throws NotFoundHttpException
     */
    public function getView(int $id): VacancyDTO
    {
        if (($vacancy = $this->vacancy->getOne($id)) === null) {
            throw new NotFoundHttpException('No data Vacancy');
        }

        /** @var Vacancy $vacancy */
        return new VacancyDTO($vacancy);
    }

    public function getDataProviderDefault(): ActiveDataProvider
    {
        return $this->vacancy->getList(self::DEFAULT_LIMIT);
    }

    public function getAnnouncements(ActiveDataProvider $dataProvider): array
    {
        return array_map(
            static function (Vacancy $item): VacancyDTO {
                return new VacancyDTO($item);
            },
            $dataProvider->getModels(),
        );
    }

    /**
     * @throws BadRequestHttpException
     */
    public function createItem(array $params): bool
    {
        if (count($params) === 0) {
            throw new BadRequestHttpException('No data params');
        }

        if (!($result = $this->vacancy->addItem($params))
            && !empty($errors = $this->vacancy->getError())
        ) {
            throw new BadRequestHttpException($errors);
        }

        return $result;
    }
}