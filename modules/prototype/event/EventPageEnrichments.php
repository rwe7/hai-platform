<?php

namespace humhub\modules\prototype\event;

/**
 * Participant layers for the stable Event Page (demo data).
 *
 * Two independent timelines (v1.1c):
 * - Event timeline: workshop evolves → inline “Updated · …” on Event content
 * - Personal participation timeline: relationship progresses → business language
 *   inside the personal summary card (Assigned / Confirmed / Accepted / Paid)
 *
 * Never label personal state transitions as “Updated.”
 */
final class EventPageEnrichments
{
    /**
     * Event-timeline annotations on workshop content only.
     *
     * @return array<string, list<array{when: string, text: string}>>
     */
    public static function changes(): array
    {
        return [
            'date-location' => [
                [
                    'when' => '2 Aug',
                    'text' => 'Station pickup now starts at 16:30.',
                ],
            ],
            'meals' => [
                [
                    'when' => 'Yesterday',
                    'text' => 'Vegetarian dinner now begins at 18:30.',
                ],
            ],
            'downloads' => [
                [
                    'when' => '4 days ago',
                    'text' => 'Packing list: bring a warm layer for the outdoor evening.',
                ],
            ],
        ];
    }

    /**
     * Compatibility wrapper — Event-timeline sections (for markers / focus jumps).
     *
     * @return array<string, list<array{label: string, text: string, updated: bool}>>
     */
    public static function forParticipant(): array
    {
        $out = [];
        foreach (self::changes() as $section => $items) {
            $out[$section] = [];
            foreach ($items as $item) {
                $out[$section][] = [
                    'label' => 'Updated',
                    'text' => (string) ($item['text'] ?? ''),
                    'updated' => true,
                ];
            }
        }
        $out['registration'] = [
            [
                'label' => 'Your place',
                'text' => 'Confirmed for this workshop.',
                'updated' => false,
            ],
        ];

        return $out;
    }

    /**
     * Personal participation summaries — state transitions in business language.
     *
     * @return array<string, array{title: string, primary?: string, intro?: string, rows?: list<array{label: string, text: string, tone?: string}>}>
     */
    public static function participationSummaries(): array
    {
        return [
            'date-location' => [
                'title' => 'Your arrangements',
                'primary' => 'Station pickup requested',
                'rows' => [
                    [
                        'label' => 'Backcheck',
                        'text' => 'Reserved',
                        'tone' => 'confirmed',
                    ],
                    [
                        'label' => 'Arrival',
                        'text' => 'Friday ~16:45',
                    ],
                ],
            ],
            'accommodation' => [
                'title' => 'Your booking',
                'primary' => 'Shared room (2–3 people)',
                'rows' => [
                    [
                        'label' => 'Roommate',
                        'text' => 'Jamie',
                    ],
                    [
                        'label' => 'Room',
                        'text' => '12',
                    ],
                    [
                        'label' => 'Status',
                        'text' => 'Assigned yesterday',
                        'tone' => 'confirmed',
                    ],
                ],
            ],
            'meals' => [
                'title' => 'Your preference',
                'primary' => 'Vegetarian',
                'rows' => [
                    [
                        'label' => 'Kitchen',
                        'text' => 'Received · no further action',
                        'tone' => 'confirmed',
                    ],
                ],
            ],
            'price' => [
                'title' => 'Your payment',
                'primary' => 'Paid',
                'rows' => [
                    [
                        'label' => 'Status',
                        'text' => 'Confirmed today',
                        'tone' => 'confirmed',
                    ],
                    [
                        'label' => 'Total',
                        'text' => '€610 · participation, shared room, meals, association',
                    ],
                ],
            ],
            'requirements' => [
                'title' => 'Your status',
                'primary' => 'Agreements received',
                'rows' => [
                    [
                        'label' => 'Missing',
                        'text' => 'Short introduction call — not yet scheduled',
                        'tone' => 'missing',
                    ],
                ],
            ],
            'registration' => [
                'title' => 'Your status',
                'primary' => 'Registration accepted on 2 Aug',
            ],
        ];
    }

    /**
     * Focus jumps — Event updates vs personal progress use different wording.
     *
     * @return list<array{area: string, section: string, summary: string}>
     */
    public static function whatsNew(): array
    {
        return [
            [
                'area' => 'Date & location',
                'section' => 'date-location',
                'summary' => 'Station pickup now starts at 16:30.',
            ],
            [
                'area' => 'Downloads',
                'section' => 'downloads',
                'summary' => 'Packing list revised.',
            ],
            [
                'area' => 'Meals',
                'section' => 'meals',
                'summary' => 'Vegetarian dinner now begins at 18:30.',
            ],
        ];
    }

    /**
     * @param list<array<string, mixed>> $whatsNew
     * @return array<string, list<array{label: string, text: string, updated: bool}>>
     */
    public static function fromWhatsNew(array $whatsNew): array
    {
        return self::forParticipant();
    }
}
