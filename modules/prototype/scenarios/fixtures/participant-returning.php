<?php

/**
 * Scenario: Returning participant (Diana) — profile pre-filled for Step 1 demo.
 * @see docs/prototype/scenarios.md
 */
$base = require __DIR__ . '/participant-first-time.php';

$base['id'] = 'participant-returning';
$base['label'] = 'Returning participant';
$base['activeUserId'] = 'diana';
$base['users'] = [
    'diana' => [
        'id' => 'diana',
        'displayName' => 'Diana',
        'role' => 'participant',
        'profile' => [
            'preferredName' => 'Diana',
            'legalName' => 'Diana Keller',
            'email' => 'diana.keller@example.com',
            'phone' => '+49 171 5550188',
            'emergencyContactName' => 'Sam Keller',
            'emergencyContactPhone' => '+49 171 5550199',
            'homeLocation' => 'Cologne, Germany',
            'dietaryPreferences' => 'Vegetarian',
            'accessibilityRequirements' => '',
            'spokenLanguages' => 'German, English',
        ],
    ],
];
$base['registrationDraft'] = [
    'profile' => [],
];

$defaultEventId = (string) ($base['defaultEventId'] ?? 'hai-workshop-l1-autumn-2026');
$eventTitle = (string) ($base['events'][$defaultEventId]['title'] ?? 'HAI Workshop Level 1 — Autumn');

$base['myEvents'] = [
    [
        'eventId' => $defaultEventId,
        'title' => $eventTitle,
        'seriesName' => 'HAI Workshop Level 1',
        'when' => 'Fri 9 – Sun 11 Oct 2026',
        'location' => 'Seminarhaus Bergblick, near Heidelberg',
        'statusLabel' => 'Confirmed',
        'statusTone' => 'confirmed',
        'unreadCount' => 3,
        'unreadSummary' => '3 updates while you prepare',
        'ctaLabel' => 'Open Event Home',
        'lifecyclePhase' => 'prepare',
        'lifecycleLabel' => 'Prepare',
    ],
];

$base['eventHomes'] = [
    $defaultEventId => [
        'lifecyclePhase' => 'prepare',
        'lifecycleLabel' => 'Prepare',
        'lastVisitLabel' => 'Last visit · 5 days ago',
        'focusQuestion' => 'What has changed since my last visit?',
        'attentionExperiment' => true,
        'journeyNote' => 'You are preparing for this workshop. When the weekend begins, Event Home becomes a calm on-site companion.',
        'onsite' => [
            'schedule' => [
                ['time' => '09:00', 'title' => 'Morning circle', 'place' => 'Main hall'],
                ['time' => '11:00', 'title' => 'Session block', 'place' => 'Main hall'],
                ['time' => '13:00', 'title' => 'Lunch', 'place' => 'Dining room'],
                ['time' => '15:00', 'title' => 'Afternoon session', 'place' => 'Main hall'],
                ['time' => '18:30', 'title' => 'Dinner', 'place' => 'Dining room'],
                ['time' => '20:00', 'title' => 'Evening gathering', 'place' => 'Lounge'],
            ],
            'venue' => [
                'summary' => 'Seminarhaus Bergblick — main hall upstairs, dining on the ground floor.',
                'hint' => 'Printed maps are also at the entrance desk.',
            ],
            'meals' => [
                'Breakfast 08:00 · Lunch 13:00 · Dinner 18:30',
                'Tea and water available all day in the lounge',
            ],
            'downloads' => [
                ['label' => 'Venue map (PDF)', 'note' => 'Quiet reference'],
                ['label' => 'Today one-pager', 'note' => 'Schedule only'],
            ],
            'emergency' => [
                'name' => 'Morgan (organizer on duty)',
                'phone' => '+49 171 000 0000',
                'note' => 'For urgent needs only. Otherwise ask a facilitator in the room.',
            ],
            'announcements' => [
                'Evening session starts in the lounge, not the main hall.',
            ],
        ],
        'registration' => [
            'statusLabel' => 'Confirmed',
            'statusTone' => 'confirmed',
            'summary' => 'Your place is confirmed. Event-specific details live here with the workshop.',
            'actionLabel' => 'View registration summary',
            'actionAvailable' => false,
        ],
        // Hard-coded attention experiment (no persistence / read tracking).
        'whatsNew' => [
            [
                'id' => 'wn-travel',
                'section' => 'travel',
                'area' => 'Date & location',
                'title' => 'Date & location updated',
                'summary' => 'Station pickup window is now 16:00–17:30 on Friday.',
                'when' => '2 days ago',
            ],
            [
                'id' => 'wn-packing',
                'section' => 'downloads',
                'area' => 'Downloads',
                'title' => 'Packing list revised',
                'summary' => 'Bring a warm layer for the evening session outdoors.',
                'when' => '4 days ago',
            ],
            [
                'id' => 'wn-room',
                'section' => 'accommodation',
                'area' => 'Accommodation',
                'title' => 'Room allocation published',
                'summary' => 'You are in Room 12 (shared).',
                'when' => '4 days ago',
            ],
        ],
        'sections' => [
            [
                'id' => 'registration',
                'label' => 'Registration',
                'description' => 'Your place, status, and workshop-specific choices',
                'unread' => false,
                'available' => true,
                'primary' => true,
            ],
            [
                'id' => 'travel',
                'label' => 'Date & location',
                'description' => 'Dates, venue, arrival, and transport',
                'unread' => true,
                'available' => true,
                'primary' => true,
            ],
            [
                'id' => 'downloads',
                'label' => 'Downloads',
                'description' => 'Packing list, maps, and prep materials',
                'unread' => true,
                'available' => true,
                'primary' => true,
            ],
            [
                'id' => 'accommodation',
                'label' => 'Accommodation',
                'description' => 'Housing options and room details',
                'unread' => true,
                'available' => true,
                'primary' => true,
            ],
            [
                'id' => 'organizer',
                'label' => 'Organizers',
                'description' => 'Notes from the workshop team',
                'unread' => false,
                'available' => true,
                'primary' => true,
            ],

            [
                'id' => 'schedule',
                'label' => 'Schedule',
                'description' => 'Programme for the weekend',
                'unread' => false,
                'available' => false,
                'future' => true,
                'primary' => false,
            ],
            [
                'id' => 'participants',
                'label' => 'Participants',
                'description' => 'People connected to this workshop',
                'unread' => false,
                'available' => false,
                'future' => true,
                'primary' => false,
            ],
            [
                'id' => 'feedback',
                'label' => 'Feedback',
                'description' => 'Share reflections after the event',
                'unread' => false,
                'available' => false,
                'future' => true,
                'afterEvent' => true,
                'primary' => false,
            ],
        ],
        'sectionBodies' => [
            'registration' => [
                'title' => 'Registration',
                'lede' => 'Where you stand for this workshop.',
                'blocks' => [
                    [
                        'heading' => 'Status',
                        'body' => 'Confirmed. Payment recorded in the prototype as Paid.',
                    ],
                    [
                        'heading' => 'Profile',
                        'body' => 'Long-lived details come from your reusable profile. Event-specific choices stay with this workshop.',
                    ],
                    [
                        'heading' => 'Agreements',
                        'body' => 'Participation agreement and code of conduct accepted for this workshop.',
                    ],
                ],
            ],
            'travel' => [
                'title' => 'Date & location',
                'lede' => 'How to get to the workshop.',
                'blocks' => [
                    [
                        'heading' => 'Station pickup',
                        'body' => 'Friday 16:00–17:30 at Heidelberg Hbf. Look for the HAI Workshop sign.',
                        'changed' => true,
                        'previous' => 'Previously: Friday 15:00–16:30',
                    ],
                    [
                        'heading' => 'By car',
                        'body' => 'Parking available on site. Follow signs for Seminarhaus Bergblick.',
                    ],
                    [
                        'heading' => 'Venue address',
                        'body' => 'Seminarhaus Bergblick, near Heidelberg. Full address is on the venue map under Downloads.',
                    ],
                ],
            ],
            'downloads' => [
                'title' => 'Downloads',
                'lede' => 'Materials for this workshop.',
                'blocks' => [
                    [
                        'heading' => 'Packing list',
                        'body' => 'Comfortable clothes for movement sessions, toiletries, refillable water bottle, and a warm layer for the outdoor evening session.',
                        'changed' => true,
                        'previous' => 'Previously did not mention the warm layer.',
                    ],
                    [
                        'heading' => 'Venue map',
                        'body' => 'PDF map of Seminarhaus Bergblick, parking, and walking paths from the entrance.',
                    ],
                    [
                        'heading' => 'Preparation notes',
                        'body' => 'Optional reading from the organizers. Not required before arrival.',
                    ],
                ],
            ],
            'organizer' => [
                'title' => 'Organizer',
                'lede' => 'Notes from the people running this workshop.',
                'blocks' => [
                    [
                        'heading' => 'Welcome from Morgan',
                        'body' => 'Looking forward to welcoming you on Friday evening. Arrive with curiosity; we will take care of the rest.',
                    ],
                ],
            ],
            'accommodation' => [
                'title' => 'Accommodation',
                'lede' => 'Housing for the weekend.',
                'blocks' => [
                    [
                        'heading' => 'Your room',
                        'body' => 'Room 12 · shared twin. Bedding provided. Roommate preferences were considered.',
                        'changed' => true,
                        'previous' => 'Previously: allocation not yet published.',
                    ],
                    [
                        'heading' => 'House notes',
                        'body' => 'Quiet hours after 23:00. Shared bathrooms on each floor. Tea kitchen open all day.',
                    ],
                    [
                        'heading' => 'Check-in',
                        'body' => 'Rooms available from Friday 15:00. Leave luggage in the hall if you arrive earlier.',
                    ],
                ],
            ],
        ],
    ],
];

return $base;
