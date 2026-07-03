<?php

use humhub\modules\activities\Events;
use humhub\widgets\TopMenu;

return [
    'id' => 'activities',
    'class' => 'humhub\modules\activities\Module',
    'namespace' => 'humhub\modules\activities',
    'events' => [
        [TopMenu::class, TopMenu::EVENT_INIT, [Events::class, 'onTopMenuInit']],
    ],
];
