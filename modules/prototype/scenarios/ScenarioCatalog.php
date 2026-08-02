<?php

namespace humhub\modules\prototype\scenarios;

/**
 * Facilitator-facing scenario list for the Prototype Home screen.
 * Primary entry is the continuous walkthrough (see home view); these are secondary.
 */
final class ScenarioCatalog
{
    /**
     * @return list<array{
     *     id: string,
     *     label: string,
     *     persona: string,
     *     description: string,
     *     ready: bool,
     *     entry: array
     * }>
     */
    public static function all(): array
    {
        return [
            [
                'id' => 'participant-first-time',
                'label' => 'Event Details · first registration',
                'persona' => 'Alex',
                'description' => 'Standalone Discover + registration screens (also covered in the walkthrough).',
                'ready' => true,
                'entry' => ['/prototype/event/details', 'scenario' => 'participant-first-time'],
            ],
            [
                'id' => 'participant-returning',
                'label' => 'Event Home · Prepare',
                'persona' => 'Registered participant',
                'description' => 'My Events → Event Home. Information sections first; dots mark what changed. Profile reuse is in the walkthrough (Diana).',
                'ready' => true,
                'entry' => ['/prototype/workspace/my-events', 'scenario' => 'participant-returning'],
            ],


            [
                'id' => 'onsite-companion',
                'label' => 'On-site Event Home',
                'persona' => 'During the workshop',
                'description' => 'Calm companion — schedule, map, meals, emergency. Intentionally quiet.',
                'ready' => true,
                'entry' => [
                    '/prototype/workspace/onsite',
                    'id' => 'hai-workshop-l1-autumn-2026',
                    'scenario' => 'participant-returning',
                ],
            ],
            [
                'id' => 'afterwards',
                'label' => 'Afterwards Event Home',
                'persona' => 'After the workshop',
                'description' => 'Minimal after phase — thank you, photos placeholder, feedback, related workshops.',
                'ready' => true,
                'entry' => [
                    '/prototype/workspace/afterwards',
                    'id' => 'hai-workshop-l1-autumn-2026',
                    'scenario' => 'participant-returning',
                ],
            ],
            [
                'id' => 'organizer-registration-management',
                'label' => 'Organizer lens',
                'persona' => 'Morgan',
                'description' => 'Same Event with organizer tools — also step 6 of the walkthrough.',
                'ready' => true,
                'entry' => ['/prototype/event/adapt', 'id' => 'hai-workshop-l1-autumn-2026', 'as' => 'organizer'],
            ],
            [
                'id' => 'admin-event-preparation',
                'label' => 'Administrator',
                'persona' => 'Taylor',
                'description' => 'Stub for configuring the next workshop — see walkthrough step 7.',
                'ready' => false,
                'entry' => ['/prototype/home/pending', 'scenario' => 'admin-event-preparation'],
            ],
        ];
    }

    /**
     * @return array{id: string, label: string, persona: string, description: string, ready: bool, entry: array}|null
     */
    public static function findById(string $id): ?array
    {
        foreach (self::all() as $scenario) {
            if ($scenario['id'] === $id) {
                return $scenario;
            }
        }

        return null;
    }

    /**
     * Compact label for the in-page scenario indicator.
     */
    public static function indicatorLabel(string $id): string
    {
        $scenario = self::findById($id);
        if ($scenario === null) {
            return 'Scenario: ' . $id;
        }

        return 'Scenario: ' . $scenario['persona'] . ' · ' . $scenario['label'];
    }
}
