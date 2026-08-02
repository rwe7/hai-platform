<?php

namespace humhub\modules\prototype\registration;

final class WizardSteps
{
    public const TOTAL = 4;

    /**
     * @return list<array{id: string, title: string, summary: string}>
     */
    public static function all(): array
    {
        return [
            [
                'id' => 'details',
                'title' => 'Your details',
                'summary' => 'Name, contact, and profile fields reused where possible.',
            ],
            [
                'id' => 'options',
                'title' => 'Event options',
                'summary' => 'Accommodation, arrival, and event-specific requests.',
            ],
            [
                'id' => 'agreements',
                'title' => 'Agreements',
                'summary' => 'Explicitly accept all required agreements.',
            ],
            [
                'id' => 'review',
                'title' => 'Review & submit',
                'summary' => 'Check the summary, save as draft, or submit.',
            ],
        ];
    }
}
