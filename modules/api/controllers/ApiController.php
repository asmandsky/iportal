<?php

declare(strict_types=1);

namespace iportal\api\controllers;

use iportal\api\controllers\DTO\StandardResponseDTO;
use Throwable;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\HttpException;
use yii\web\Response;

abstract class ApiController extends Controller
{
    /**
     * @throws BadRequestHttpException
     */
    public function beforeAction($action): bool
    {
        Yii::$app->request->enableCsrfValidation = false;
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    public function asStandardResponse(StandardResponseDTO $result, int $statusCode = 200): array
    {
        if ($result->getStatus() === StandardResponseDTO::ERROR) {
            Yii::$app->response->statusCode = $statusCode !== 200 ? $statusCode : 500;
        }
        return $result->toArray();
    }

    public function asStandardResponseWithMessage(string $message, int $statusCode = 200, array $data = []): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $statusCode;
        $result = (
            new StandardResponseDTO(
                $statusCode > 499 ? StandardResponseDTO::ERROR : StandardResponseDTO::SUCCESS,
                $message,
                $data
            )
        );
        return Yii::$app->response->data = $result->toArray();
    }

    public function runAction($id, $params = [])
    {
        try {
            return parent::runAction($id, $params);
        } catch (Throwable $e) {
            Yii::error($e);
            Yii::$app->response->format = Response::FORMAT_JSON;
            Yii::$app->response->statusCode = $e instanceof HttpException ? $e->statusCode : 500;

            return Yii::$app->response->data = (
            new StandardResponseDTO(
                StandardResponseDTO::ERROR,
                $e->getMessage(),
                Yii::$app->response->statusCode > 499
                    ? explode("\n", $e->getTraceAsString())
                    : []
            )
            )->toArray();
        }
    }
}