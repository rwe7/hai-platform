<?php

namespace humhub\modules\prototype\event;

/**
 * Lifecycle focus for the one Event Page — change emphasis, not structure.
 */
final class EventPageFocus
{
    public const DISCOVER = 'discover';
    public const PREPARE = 'prepare';
    public const ONSITE = 'onsite';
    public const AFTERWARDS = 'afterwards';

    /**
     * @param array<string, mixed> $onsite Fixture onsite block
     * @return array<string, mixed>
     */
    public static function onsite(array $onsite = []): array
    {
        $schedule = is_array($onsite['schedule'] ?? null) ? $onsite['schedule'] : [];
        $next = null;
        foreach ($schedule as $item) {
            if (is_array($item) && ($item['title'] ?? '') === 'Session block') {
                $next = $item;
                break;
            }
        }
        if ($next === null && $schedule !== []) {
            $next = is_array($schedule[1] ?? null) ? $schedule[1] : (is_array($schedule[0] ?? null) ? $schedule[0] : null);
        }

        return [
            'id' => self::ONSITE,
            'phaseLabel' => 'On-site',
            'badge' => ['label' => 'On-site', 'tone' => 'open'],
            'heroLede' => "Today's workshop. Here when you need it — the workshop comes first.",
            'status' => [
                'title' => "Today's workshop",
                'detail' => 'Current schedule · next session below',
            ],
            'summaryMode' => 'onsite',
            'schedule' => $schedule,
            'nextSession' => $next,
            'venue' => is_array($onsite['venue'] ?? null) ? $onsite['venue'] : [],
            'meals' => is_array($onsite['meals'] ?? null) ? $onsite['meals'] : [],
            'emergency' => is_array($onsite['emergency'] ?? null) ? $onsite['emergency'] : [],
            'announcements' => is_array($onsite['announcements'] ?? null) ? $onsite['announcements'] : [],
            'highlighted' => ['important-now', 'practical', 'downloads'],
            'collapsed' => ['description', 'requirements', 'accommodation', 'meals', 'price', 'people', 'community', 'registration'],
            'markers' => [
                'important-now' => 'today',
                'date-location' => 'today',
                'downloads' => 'today',
            ],
            'showAgreements' => false,
            'showCommunity' => true,
            'communityCollapsed' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function afterwards(): array
    {
        return [
            'id' => self::AFTERWARDS,
            'phaseLabel' => 'Afterwards',
            'badge' => ['label' => 'Afterwards', 'tone' => 'series'],
            'heroLede' => 'Thank you for participating. This home stays — gently.',
            'status' => [
                'title' => 'Thank you',
                'detail' => 'The workshop has ended. Community continues here.',
            ],
            'summaryMode' => 'afterwards',
            'afterActions' => [
                [
                    'label' => 'Photos',
                    'text' => 'Shared album — when organizers publish.',
                ],
                [
                    'label' => 'Feedback',
                    'text' => 'A short reflection (prototype stub).',
                ],
                [
                    'label' => 'Stay connected',
                    'text' => 'Series updates when you want them.',
                ],
            ],
            'highlighted' => ['important-now', 'community', 'registration'],
            'collapsed' => ['description', 'requirements', 'date-location', 'accommodation', 'meals', 'price', 'downloads', 'people'],
            'markers' => [
                'important-now' => 'new',
                'community' => 'new',
            ],
            'showAgreements' => false,
            'showCommunity' => true,
            'communityCollapsed' => false,
            'relatedWorkshop' => 'HAI Workshop Level 2 — Spring',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function prepare(): array
    {
        return [
            'id' => self::PREPARE,
            'phaseLabel' => 'Prepare',
            'highlighted' => ['date-location', 'accommodation', 'meals', 'price', 'downloads'],
            'collapsed' => ['community'],
            // Markers only for Event-timeline changes — not personal state transitions.
            'markers' => [
                'date-location' => 'updated',
                'meals' => 'updated',
                'downloads' => 'updated',
            ],
            'summaryMode' => 'default',
            'showAgreements' => false,
            'showCommunity' => true,
            'communityCollapsed' => true,
            'relatedWorkshop' => 'HAI Workshop Level 2 — Spring',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function discover(): array
    {
        return [
            'id' => self::DISCOVER,
            'phaseLabel' => 'Discover',
            'highlighted' => [],
            'collapsed' => ['community'],
            'markers' => [],
            'summaryMode' => 'default',
            'showAgreements' => true,
            'showCommunity' => true,
            'communityCollapsed' => true,
            'relatedWorkshop' => 'HAI Workshop Level 2 — Spring',
        ];
    }
}
