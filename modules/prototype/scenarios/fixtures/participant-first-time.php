<?php

/**
 * Scenario: First-time participant
 * @see docs/prototype/scenarios.md
 */
return [
    'id' => 'participant-first-time',
    'label' => 'First-time participant',
    'activeUserId' => 'alex',
    'defaultEventId' => 'hai-workshop-l1-autumn-2026',
    'users' => [
        'alex' => [
            'id' => 'alex',
            'displayName' => 'Alex',
            'role' => 'participant',
            'profile' => [
                'preferredName' => '',
                'legalName' => '',
                'email' => '',
                'phone' => '',
                'emergencyContactName' => '',
                'emergencyContactPhone' => '',
                'homeLocation' => '',
                'dietaryPreferences' => '',
                'accessibilityRequirements' => '',
                'spokenLanguages' => '',
            ],
        ],
    ],
    'registrationDraft' => [
        'profile' => [],
    ],
    'events' => [
        'hai-workshop-l1-autumn-2026' => [
            'id' => 'hai-workshop-l1-autumn-2026',
            'title' => 'HAI Workshop Level 1 — Autumn',
            'seriesName' => 'HAI Workshop Level 1',
            'shortDescription' => 'A residential weekend to explore intimacy, consent, and authentic connection in a guided group setting.',
            'detailedDescription' => <<<'TXT'
This Level 1 workshop introduces the HAI approach to awareness, boundaries, and relational presence.

Across three days you will take part in structured exercises, small-group sharing, and optional touch-based practices. Nothing is mandatory; you choose your level of participation at every step.

The weekend is designed for adults who want a careful first experience of HAI. Facilitators create a clear container so newcomers can arrive, settle, and learn at their own pace.

Expect a mix of teaching, experiential practice, and reflective time outdoors. Meals and accommodation are included on site.
TXT,
            'startsAt' => 'Friday, 18 September 2026 · 17:00',
            'endsAt' => 'Sunday, 20 September 2026 · 15:00',
            'location' => 'Seminarhaus Waldlichtung, Taunus (near Frankfurt)',
            'language' => 'German (English support available)',
            'badges' => [
                ['label' => 'Registration open', 'tone' => 'open'],
                ['label' => 'Level 1', 'tone' => 'series'],
                ['label' => 'Residential', 'tone' => 'format'],
                ['label' => 'German', 'tone' => 'lang'],
            ],
            'organizers' => [
                [
                    'name' => 'Mara Ellison',
                    'role' => 'Lead facilitator',
                    'contactMethods' => [
                        ['type' => 'message', 'label' => 'Platform message', 'value' => '#'],
                        ['type' => 'email', 'label' => 'Email', 'value' => 'mara@example.hai'],
                    ],
                ],
                [
                    'name' => 'Jonas Berg',
                    'role' => 'Co-facilitator',
                    'contactMethods' => [
                        ['type' => 'message', 'label' => 'Platform message', 'value' => '#'],
                        ['type' => 'phone', 'label' => 'Phone', 'value' => '+49 170 0000000'],
                    ],
                ],
            ],
            'participation' => [
                'statusLabel' => 'Registration open',
                'statusTone' => 'open',
                'deadline' => 'Sunday, 6 September 2026',
                'availabilityLabel' => 'Places available',
                'waitingList' => 'If the event fills, you can join a waiting list and will be offered a place in order of signup.',
                'remainingPlaces' => 8,
                'showRemainingPlaces' => true,
            ],
            'pricingComponents' => [
                [
                    'label' => 'Participation fee',
                    'amount' => '€420',
                    'note' => 'Includes facilitation and programme materials',
                    'optional' => false,
                ],
                [
                    'label' => 'Accommodation (shared room)',
                    'amount' => '€90',
                    'note' => 'Two nights on site',
                    'optional' => false,
                ],
                [
                    'label' => 'Meals',
                    'amount' => '€75',
                    'note' => 'Vegetarian kitchen; dietary needs collected at registration',
                    'optional' => false,
                ],
                [
                    'label' => 'Association contribution',
                    'amount' => '€25',
                    'note' => 'Supports local HAI organising',
                    'optional' => false,
                ],
                [
                    'label' => 'Single-room upgrade',
                    'amount' => '+€60',
                    'note' => 'Limited availability',
                    'optional' => true,
                ],
            ],
            'accommodation' => [
                'options' => [
                    [
                        'name' => 'Shared room (2–3 people)',
                        'price' => 'Included (€90)',
                        'description' => 'Simple twin or triple rooms with shared bathroom on the floor.',
                    ],
                    [
                        'name' => 'Single room',
                        'price' => '+€60',
                        'description' => 'Private room; request during registration. Assigned if available.',
                    ],
                    [
                        'name' => 'Own tent / camper',
                        'price' => '−€40',
                        'description' => 'Pitch on the meadow; access to house bathrooms and meals.',
                    ],
                ],
                'generalPricing' => 'Base accommodation (shared room) is listed in pricing. Upgrades and outdoor options adjust the total during registration.',
                'specialInformation' => 'Bring your own towel and bedding is provided. Quiet hours begin at 23:00. The house is fragrance-light.',
                'assignmentProcess' => 'Room assignment is handled by organizers after registration closes, based on preferences, accessibility needs, and availability. You do not pick a specific room on this page.',
            ],
            'requirements' => [
                [
                    'title' => 'No prior HAI workshop required',
                    'description' => 'Level 1 is open to first-time participants — you already meet this.',
                    'fulfilled' => true,
                ],
                [
                    'title' => 'Minimum age 21',
                    'description' => 'Participants must be at least 21 years old on the first day of the workshop.',
                    'fulfilled' => null,
                ],
                [
                    'title' => 'Short introduction call',
                    'description' => 'A brief conversation with an organizer helps us welcome you. Not yet scheduled.',
                    'fulfilled' => false,
                ],
            ],
            'agreements' => [
                [
                    'title' => 'Participation agreement',
                    'version' => '2026.1',
                    'summary' => 'Consent, optional participation, and care for the group container.',
                ],
                [
                    'title' => 'Privacy agreement',
                    'version' => '2026.1',
                    'summary' => 'How your registration and profile data are used for this event.',
                ],
                [
                    'title' => 'House & safety guidelines',
                    'version' => '2026.2',
                    'summary' => 'Event-specific rules for the seminar house and emergency contacts.',
                ],
            ],
            'downloads' => [
                [
                    'title' => 'Workshop flyer',
                    'type' => 'PDF',
                    'icon' => 'pdf',
                    'href' => '#flyer',
                ],
                [
                    'title' => 'Weekend schedule',
                    'type' => 'PDF',
                    'icon' => 'pdf',
                    'href' => '#schedule',
                ],
                [
                    'title' => 'Packing list',
                    'type' => 'PDF',
                    'icon' => 'list',
                    'href' => '#packing',
                ],
                [
                    'title' => 'Directions to Waldlichtung',
                    'type' => 'PDF',
                    'icon' => 'map',
                    'href' => '#directions',
                ],
                [
                    'title' => 'Preparation notes',
                    'type' => 'PDF',
                    'icon' => 'notes',
                    'href' => '#prep',
                ],
            ],
            'relatedJourney' => [
                'title' => 'Your path in this series',
                'intro' => 'Level 1 is the starting point. Later workshops build on the same container and language.',
                'steps' => [
                    [
                        'phase' => 'Now',
                        'status' => 'current',
                        'title' => 'HAI Workshop Level 1 — Autumn',
                        'when' => '18–20 Sep 2026',
                        'note' => 'You are here — register to begin.',
                    ],
                    [
                        'phase' => 'Next',
                        'status' => 'upcoming',
                        'title' => 'HAI Workshop Level 2 — Spring',
                        'when' => 'Apr 2027',
                        'note' => 'Deepens practice after Level 1. Registration opens later.',
                    ],
                    [
                        'phase' => 'Later',
                        'status' => 'future',
                        'title' => 'Advanced practice weekend',
                        'when' => 'Autumn 2027',
                        'note' => 'For participants continuing in the series.',
                    ],
                ],
            ],
            'relationshipSignals' => [
                [
                    'text' => 'You have not attended a previous Event in this Event Series yet.',
                    'explanation' => 'Shown because your profile has no prior Level 1 registrations — helpful context for first-time participants.',
                ],
                [
                    'text' => 'Two people in your extended circle have marked interest.',
                    'explanation' => 'Visible under this Event Series’ relationship policy. Names stay private until they choose to share attendance.',
                ],
            ],
        ],
    ],
];
