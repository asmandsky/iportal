<?php

declare(strict_types=1);

namespace iportal\api;

use yii\base\BootstrapInterface;
use Yii;
use yii\base\InvalidConfigException;
use yii\web\Application;
use yii\web\Application as WebApplication;

class Bootstrap implements BootstrapInterface
{
    /**
     * @param $app
     * @return void
     * @throws InvalidConfigException
     */
    public function bootstrap($app): void
    {
        /** @var Module $module */
        if (!$app->hasModule('api') || ($module = $app->getModule('api')) instanceof Module === false) {
            return;
        }

        if ($app instanceof WebApplication) {
            $this->setPublicRules($app, $module);
        }
    }

    /**
     * @throws InvalidConfigException
     */
    private static function setPublicRules(Application $app, Module $module): void
    {
        $configUrlRule = [
            'prefix' => $module->urlPrefix,
            'rules' => $module->urlRules,
        ];

        if ($module->urlPrefix !== 'api') {
            $configUrlRule['routePrefix'] = 'api';
        }

        $configUrlRule['class'] = 'yii\web\GroupUrlRule';
        $rule = Yii::createObject($configUrlRule);

        $app->urlManager->addRules([$rule], false);
    }
}