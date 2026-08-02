<?php

namespace humhub\modules\prototype\journey;

/**
 * One continuous walkthrough of a single workshop over time (Prototype v0.4).
 * Presentation-only — no persistence.
 */
final class WorkshopJourney
{
    public const EVENT_ID = 'hai-workshop-l1-autumn-2026';

    /**
     * @return list<array{
     *     id: string,
     *     label: string,
     *     phase: string,
     *     persona: string,
     *     title: string,
     *     blurb: string
     * }>
     */
    public static function steps(): array
    {
        return [
            [
                'id' => 'discover',
                'label' => 'Discover',
                'phase' => 'Discover',
                'persona' => 'Visitor',
                'title' => 'Discover the workshop',
                'blurb' => 'Decide whether this workshop is right for you.',
            ],
            [
                'id' => 'register',
                'label' => 'Register',
                'phase' => 'Register',
                'persona' => 'Alex',
                'title' => 'Alex registers',
                'blurb' => '',
            ],

            [
                'id' => 'alex-details',
                'label' => 'Profile',
                'phase' => 'Discover',
                'persona' => 'Alex',
                'title' => 'Your details',
                'blurb' => '',
            ],
            [
                'id' => 'alex-prepare',
                'label' => 'Alex · Home',
                'phase' => 'Prepare',
                'persona' => 'Alex',
                'title' => 'Event Home',
                'blurb' => '',
            ],
            [
                'id' => 'diana',
                'label' => 'Diana',
                'phase' => 'Discover',
                'persona' => 'Diana',
                'title' => 'Diana registers',
                'blurb' => 'Same workshop.',
            ],
            [
                'id' => 'diana-prepare',
                'label' => 'Diana · Home',
                'phase' => 'Prepare',
                'persona' => 'Diana',
                'title' => 'Event Home',
                'blurb' => '',
            ],
            [
                'id' => 'onsite',
                'label' => 'On-site',
                'phase' => 'On-site',
                'persona' => 'Diana',
                'title' => 'On-site',
                'blurb' => '',
            ],
            [
                'id' => 'afterwards',
                'label' => 'Afterwards',
                'phase' => 'Afterwards',
                'persona' => 'Diana',
                'title' => 'Afterwards',
                'blurb' => '',
            ],
            [
                'id' => 'organizer',
                'label' => 'Organizer',
                'phase' => 'Same Event',
                'persona' => 'Morgan',
                'title' => 'Organize this Event',
                'blurb' => '',
            ],
            [
                'id' => 'next',
                'label' => 'Next',
                'phase' => 'Series',
                'persona' => 'Taylor',
                'title' => 'Prepare the next workshop',
                'blurb' => '',
            ],
            [
                'id' => 'again',
                'label' => 'Again',
                'phase' => 'Discover',
                'persona' => 'Visitor',
                'title' => 'The lifecycle begins again',
                'blurb' => '',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function stepIds(): array
    {
        return array_column(self::steps(), 'id');
    }

    public static function normalizeStep(?string $step): string
    {
        $step = is_string($step) ? strtolower(trim($step)) : '';

        // Back-compat for earlier v0.4 URLs.
        if ($step === 'prepare') {
            return 'alex-prepare';
        }

        return in_array($step, self::stepIds(), true) ? $step : 'discover';
    }

    /**
     * @return array{id: string, label: string, phase: string, persona: string, title: string, blurb: string}
     */
    public static function step(string $id): array
    {
        foreach (self::steps() as $step) {
            if ($step['id'] === $id) {
                return $step;
            }
        }

        return self::steps()[0];
    }

    public static function stepIndex(string $id): int
    {
        foreach (self::steps() as $index => $step) {
            if ($step['id'] === $id) {
                return $index;
            }
        }

        return 0;
    }

    public static function nextStepId(string $id): ?string
    {
        $index = self::stepIndex($id);
        $steps = self::steps();

        return $steps[$index + 1]['id'] ?? null;
    }

    public static function previousStepId(string $id): ?string
    {
        $index = self::stepIndex($id);

        return $index > 0 ? self::steps()[$index - 1]['id'] : null;
    }

    /**
     * Steps that need Event Home fixture data (participant-returning).
     *
     * @return list<string>
     */
    public static function homeDataSteps(): array
    {
        return ['alex-prepare', 'diana', 'diana-prepare', 'onsite', 'afterwards'];
    }
}
