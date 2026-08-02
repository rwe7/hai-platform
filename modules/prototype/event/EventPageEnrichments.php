<?php

namespace humhub\modules\prototype\event;

/**
 * Participant enrichments for the stable Event Page sections (demo data).
 * Keys match Discover section ids — enrich in place; do not invent parallel nav.
 */
final class EventPageEnrichments
{
    /**
     * @return array<string, list<array{label: string, text: string, updated: bool}>>
     */
    public static function forParticipant(): array
    {
        return [
            'registration' => [
                [
                    'label' => 'Your place',
                    'text' => 'Confirmed for this workshop.',
                    'updated' => false,
                ],
            ],
            'date-location' => [
                [
                    'label' => 'Station pickup',
                    'text' => 'Friday 16:00–17:30 at the main station exit.',
                    'updated' => true,
                ],
                [
                    'label' => 'Arrival',
                    'text' => 'Please arrive before 17:30 for check-in.',
                    'updated' => true,
                ],
                [
                    'label' => 'Shuttle',
                    'text' => 'A shuttle runs from the station on Friday afternoon.',
                    'updated' => true,
                ],
            ],
            'accommodation' => [
                [
                    'label' => 'Your room',
                    'text' => 'Room 12 (shared). Assignment published.',
                    'updated' => true,
                ],
            ],
            'downloads' => [
                [
                    'label' => 'Packing list',
                    'text' => 'Revised — bring a warm layer for the outdoor evening session.',
                    'updated' => true,
                ],
            ],
        ];
    }

    /**
     * What's New labels must match stable section names.
     *
     * @return list<array{area: string, section: string, summary: string}>
     */
    public static function whatsNew(): array
    {
        return [
            [
                'area' => 'Date & location',
                'section' => 'date-location',
                'summary' => 'Station pickup is now 16:00–17:30 on Friday.',
            ],
            [
                'area' => 'Downloads',
                'section' => 'downloads',
                'summary' => 'Packing list revised — warm layer recommended.',
            ],
            [
                'area' => 'Accommodation',
                'section' => 'accommodation',
                'summary' => 'You are in Room 12 (shared).',
            ],
        ];
    }

    /**
     * Map fixture / legacy whatsNew rows onto enrichments when present.
     *
     * @param list<array<string, mixed>> $whatsNew
     * @return array<string, list<array{label: string, text: string, updated: bool}>>
     */
    public static function fromWhatsNew(array $whatsNew): array
    {
        $base = self::forParticipant();
        $sectionMap = [
            'travel' => 'date-location',
            'date-location' => 'date-location',
            'downloads' => 'downloads',
            'accommodation' => 'accommodation',
            'registration' => 'registration',
        ];

        foreach ($whatsNew as $item) {
            if (!is_array($item)) {
                continue;
            }
            $raw = (string) ($item['section'] ?? '');
            $key = $sectionMap[$raw] ?? '';
            if ($key === '' || !isset($base[$key])) {
                continue;
            }
            // Prefer curated enrichments; fixture only confirms which sections updated.
        }

        return $base;
    }
}
