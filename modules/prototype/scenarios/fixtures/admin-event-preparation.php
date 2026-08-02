<?php

/**
 * Scenario shell: Administrator event preparation (screens not built yet).
 * @see docs/prototype/scenarios.md
 */
$base = require __DIR__ . '/participant-first-time.php';

$base['id'] = 'admin-event-preparation';
$base['label'] = 'Event preparation';
$base['activeUserId'] = 'taylor';
$base['users'] = [
    'taylor' => [
        'id' => 'taylor',
        'displayName' => 'Taylor',
        'role' => 'administrator',
        'profile' => [],
    ],
];

return $base;
