<?php

declare(strict_types=1);

namespace iportal\api;

use iportal\api\repository\VacancyRepository;
use iportal\api\models\Vacancy;
use iportal\api\contracts\EntityInterface;
use Yii;
use yii\di\Container;


class Module extends \yii\base\Module
{
    public string $urlPrefix = 'api';

    public array $urlRules = [
        'GET vacancies/<id:\d+>' => 'vacancy/view',
        'GET,POST vacancies' => 'vacancy/announcements',
        'POST vacancies/create' => 'vacancy/create',
    ];

    public $controllerNamespace = 'iportal\api\controllers';

    /**
     * @param $id
     * @param $parent
     * @param array $config
     */
    public function __construct($id, $parent = null, $config = [])
    {
        parent::__construct($id, $parent, $config);
    }

    public function init(): void
    {
        parent::init();

        Yii::setAlias('@iportal.api', __DIR__);
        Yii::setAlias('@iportal/api', __DIR__);

        Yii::$container->set(
            EntityInterface::class,
            function (Container $container) {
                return new Vacancy();
            }
        );

        Yii::$container->set(
            VacancyRepository::class,
            function (Container $container) {
                return new VacancyRepository(
                    $container->get(EntityInterface::class)
                );
            }
        );
    }
}