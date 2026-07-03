<?php

namespace humhub\modules\activities;

use humhub\helpers\ControllerHelper;
use humhub\modules\ui\menu\MenuLink;
use humhub\widgets\TopMenu;
use Yii;

class Events
{
    public static function onTopMenuInit($event)
    {
        if (Yii::$app->user->isGuest) {
            return;
        }

        /* @var TopMenu $menu */
        $menu = $event->sender;

        $menu->addEntry(new MenuLink([
            'label' => Yii::t('ActivitiesModule.base', 'Activities'),
            'id' => 'activities',
            'icon' => 'calendar',
            'url' => ['/activities/index'],
            'sortOrder' => 400,
            'isActive' => ControllerHelper::isActivePath('activities'),
        ]));
    }
}
