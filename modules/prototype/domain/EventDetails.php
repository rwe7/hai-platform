<?php

namespace humhub\modules\prototype\domain;

/**
 * Read model for the Event Details screen (spec 001-event-details).
 */
final class EventDetails
{
    /**
     * @param list<array{label: string, tone: string}> $badges
     * @param list<array{name: string, role: string, contactMethods: list<array{type: string, label: string, value: string}>}> $organizers
     * @param list<array{label: string, amount: string, note: string|null, optional: bool}> $pricingComponents
     * @param list<array{title: string, description: string, fulfilled: bool|null}> $requirements
     * @param list<array{title: string, version: string, summary: string}> $agreements
     * @param list<array{title: string, type: string, icon: string, href: string}> $downloads
     * @param list<array{text: string, explanation: string}> $relationshipSignals
     * @param array{
     *     title: string,
     *     intro: string,
     *     steps: list<array{phase: string, status: string, title: string, when: string, note: string}>
     * }|null $relatedJourney
     * @param array{
     *     options: list<array{name: string, price: string, description: string}>,
     *     generalPricing: string,
     *     specialInformation: string,
     *     assignmentProcess: string
     * }|null $accommodation
     * @param array{
     *     statusLabel: string,
     *     statusTone: string,
     *     deadline: string,
     *     availabilityLabel: string,
     *     waitingList: string|null,
     *     remainingPlaces: int|null,
     *     showRemainingPlaces: bool
     * } $participation
     */
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly string $seriesName,
        public readonly string $shortDescription,
        public readonly string $detailedDescription,
        public readonly string $startsAt,
        public readonly string $endsAt,
        public readonly string $location,
        public readonly string $language,
        public readonly array $badges,
        public readonly array $organizers,
        public readonly array $participation,
        public readonly array $pricingComponents,
        public readonly ?array $accommodation,
        public readonly array $requirements,
        public readonly array $agreements,
        public readonly array $downloads,
        public readonly ?array $relatedJourney,
        public readonly array $relationshipSignals,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            title: (string) $data['title'],
            seriesName: (string) $data['seriesName'],
            shortDescription: (string) $data['shortDescription'],
            detailedDescription: (string) $data['detailedDescription'],
            startsAt: (string) $data['startsAt'],
            endsAt: (string) $data['endsAt'],
            location: (string) $data['location'],
            language: (string) $data['language'],
            badges: $data['badges'] ?? [],
            organizers: $data['organizers'] ?? [],
            participation: $data['participation'] ?? [],
            pricingComponents: $data['pricingComponents'] ?? [],
            accommodation: $data['accommodation'] ?? null,
            requirements: $data['requirements'] ?? [],
            agreements: $data['agreements'] ?? [],
            downloads: $data['downloads'] ?? [],
            relatedJourney: $data['relatedJourney'] ?? null,
            relationshipSignals: $data['relationshipSignals'] ?? [],
        );
    }
}
