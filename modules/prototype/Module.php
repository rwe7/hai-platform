<?php

namespace humhub\modules\prototype;

use humhub\modules\prototype\scenarios\ScenarioRepository;
use Yii;

class Module extends \humhub\components\Module
{
    /**
     * @var string Default route so /prototype opens the facilitator home.
     */
    public $defaultRoute = 'home/index';

    public function init()
    {
        parent::init();

        if (!Yii::$app->has('prototypeScenarioRepository')) {
            Yii::$app->set('prototypeScenarioRepository', [
                'class' => ScenarioRepository::class,
            ]);
        }
    }

    public function getScenarioRepository(): ScenarioRepository
    {
        return Yii::$app->get('prototypeScenarioRepository');
    }
}
