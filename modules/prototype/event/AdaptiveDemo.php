<?php

namespace humhub\modules\prototype\event;

/**
 * Hard-coded adaptive Event demo (no new business logic).
 * One workshop · three relationships for stakeholder review.
 */
final class AdaptiveDemo
{
    // EventPageEnrichments provides participant section enrichments.

    public const EVENT_ID = 'hai-workshop-l1-autumn-2026';

    public const LENS_VISITOR = 'visitor';
    public const LENS_PARTICIPANT = 'participant';
    public const LENS_ORGANIZER = 'organizer';

    /**
     * @return list<string>
     */
    public static function lensIds(): array
    {
        return [
            self::LENS_VISITOR,
            self::LENS_PARTICIPANT,
            self::LENS_ORGANIZER,
        ];
    }

    public static function normalizeLens(?string $as): string
    {
        $as = is_string($as) ? strtolower(trim($as)) : '';

        return in_array($as, self::lensIds(), true) ? $as : self::LENS_VISITOR;
    }

    /**
     * @return list<array{id: string, persona: string, relationship: string, short: string}>
     */
    public static function lenses(): array
    {
        return [
            [
                'id' => self::LENS_VISITOR,
                'persona' => 'Visitor',
                'relationship' => 'Not registered',
                'short' => 'Visitor',
            ],
            [
                'id' => self::LENS_PARTICIPANT,
                'persona' => 'Alex',
                'relationship' => 'Registered participant',
                'short' => 'Alex',
            ],
            [
                'id' => self::LENS_ORGANIZER,
                'persona' => 'Morgan',
                'relationship' => 'Organizer',
                'short' => 'Morgan',
            ],
        ];
    }

    /**
     * @return array{id: string, persona: string, relationship: string, short: string}
     */
    public static function lens(string $id): array
    {
        foreach (self::lenses() as $lens) {
            if ($lens['id'] === $id) {
                return $lens;
            }
        }

        return self::lenses()[0];
    }

    /**
     * @deprecated Use EventPageEnrichments::whatsNew()
     * @return list<array{area: string, title: string, summary: string}>
     */
    public static function participantWhatsNew(): array
    {
        return array_map(
            static fn(array $row): array => [
                'area' => $row['area'],
                'title' => $row['area'],
                'summary' => $row['summary'],
            ],
            EventPageEnrichments::whatsNew(),
        );
    }

    /**
     * @deprecated Parallel “Your workshop” nav removed — enrich stable sections instead.
     * @return list<array{id: string, label: string, updated: bool, note: string}>
     */
    public static function participantAreas(): array
    {
        return [];
    }

    /**
     * @return list<array{id: string, label: string, stat: string, note: string}>
     */
    public static function organizerAreas(): array
    {
        return [
            [
                'id' => 'participants',
                'label' => 'Participants',
                'stat' => '18',
                'note' => 'Confirmed for this workshop',
            ],
            [
                'id' => 'waiting-list',
                'label' => 'Waiting List',
                'stat' => '3',
                'note' => 'Waiting for a place',
            ],
            [
                'id' => 'payments',
                'label' => 'Payments',
                'stat' => '2 pending',
                'note' => 'Need follow-up',
            ],
            [
                'id' => 'announcements',
                'label' => 'Announcements',
                'stat' => '1 draft',
                'note' => 'Welcome note ready to send',
            ],
        ];
    }
}
