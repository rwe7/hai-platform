<?php

namespace humhub\modules\prototype\repositories;

use humhub\modules\prototype\domain\EventDetails;
use humhub\modules\prototype\scenarios\ScenarioRepository;

final class ScenarioEventRepository implements EventRepositoryInterface
{
    public function __construct(private readonly ScenarioRepository $scenarios)
    {
    }

    public function findDetailsById(string $id): ?EventDetails
    {
        $events = $this->scenarios->getState()['events'] ?? [];
        if (!isset($events[$id]) || !is_array($events[$id])) {
            return null;
        }

        return EventDetails::fromArray($events[$id]);
    }

    public function findDefaultDetails(): ?EventDetails
    {
        $defaultId = $this->scenarios->getState()['defaultEventId'] ?? null;
        if (!is_string($defaultId) || $defaultId === '') {
            return null;
        }

        return $this->findDetailsById($defaultId);
    }
}
