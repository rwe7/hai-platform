<?php

return [
    'id' => 'prototype',
    'class' => 'humhub\modules\prototype\Module',
    'namespace' => 'humhub\modules\prototype',
    'urlManagerRules' => [
        'prototype' => 'prototype/home/index',
        'prototype/home' => 'prototype/home/index',
        'prototype/about' => 'prototype/home/about',
        'prototype/home/about' => 'prototype/home/about',
        'prototype/home/information-pdf' => 'prototype/home/information-pdf',
        'prototype/home/pending' => 'prototype/home/pending',
        'prototype/walkthrough' => 'prototype/journey/index',
        'prototype/walkthrough/<step:[\w\-]+>' => 'prototype/journey/step',
        'prototype/my-events' => 'prototype/workspace/my-events',
        'prototype/adaptive-event' => 'prototype/event/adapt',
        'prototype/event/<id:[\w\-]+>/adapt' => 'prototype/event/adapt',
        'prototype/event/<id:[\w\-]+>/home' => 'prototype/workspace/home',
        'prototype/event/<id:[\w\-]+>/onsite' => 'prototype/workspace/onsite',
        'prototype/event/<id:[\w\-]+>/afterwards' => 'prototype/workspace/afterwards',
        'prototype/event/<id:[\w\-]+>/section/<section:[\w\-]+>' => 'prototype/workspace/section',
        'prototype/event' => 'prototype/event/details',
        'prototype/event/<id:[\w\-]+>' => 'prototype/event/details',
        'prototype/registration' => 'prototype/registration/start',
        'prototype/registration/start' => 'prototype/registration/start',
        'prototype/registration/details' => 'prototype/registration/details',
        'prototype/registration/options' => 'prototype/registration/options',
        'prototype/registration/<eventId:[\w\-]+>' => 'prototype/registration/start',
    ],
];

