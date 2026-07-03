<?php

namespace humhub\modules\activities\controllers;

use humhub\components\Controller;
use humhub\modules\activities\data\DemoActivities;

class IndexController extends Controller
{
    public function getAccessRules()
    {
        return [
            ['login'],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index', [
            'activities' => DemoActivities::getAll(),
        ]);
    }
}
