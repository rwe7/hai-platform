<?php

/**
 * Scenario shell: Organizer registration management (screens not built yet).
 * @see docs/prototype/scenarios.md
 */
$base = require __DIR__ . '/participant-first-time.php';

$base['id'] = 'organizer-registration-management';
$base['label'] = 'Registration management';
$base['activeUserId'] = 'morgan';
$base['users'] = [
    'morgan' => [
        'id' => 'morgan',
        'displayName' => 'Morgan',
        'role' => 'organizer',
        'profile' => [],
    ],
];

return $base;
