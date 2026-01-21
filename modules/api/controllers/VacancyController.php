<?php

declare(strict_types=1);

namespace iportal\api\controllers;

use iportal\api\repository\VacancyRepository;
use yii\base\InvalidConfigException;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Request;
use yii\web\Response;

class VacancyController extends ApiController
{
    /**
     * @throws NotFoundHttpException
     */
    public function actionView(
        VacancyRepository $vacancy,
        Request $request,
        Response $response
    ): array
    {
        if (empty($id = (int)$request->get('id'))) {
            throw new NotFoundHttpException('No data Vacancy');
        }

        return $response->data = [
            'data' => $vacancy->getView($id)
        ];
    }

    /**
     * @throws InvalidConfigException
     */
    public function actionAnnouncements(
        VacancyRepository $vacancy,
        Request $request,
        Response $response
    ): array
    {
        $request->setQueryParams($request->getBodyParams());

        $dataProvider = $vacancy->getDataProviderDefault();

        $total = $dataProvider->getTotalCount();

        $totalPages = $vacancy::DEFAULT_LIMIT > 0 ? ceil($total / $vacancy::DEFAULT_LIMIT) : 1;

        return $response->data = [
            'data' => $vacancy->getAnnouncements($dataProvider),
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }

    /**
     * @throws InvalidConfigException
     * @throws BadRequestHttpException
     */
    public function actionCreate(
        VacancyRepository $vacancy,
        Request $request,
        Response $response
    ): array
    {
        return $response->data = [
            'data' => $vacancy->createItem($request->getBodyParams()) ? 'success' : 'failed',
        ];
    }
}