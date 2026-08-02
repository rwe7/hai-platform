<?php

namespace humhub\modules\prototype\scenarios;

use humhub\modules\prototype\repositories\EventRepositoryInterface;
use humhub\modules\prototype\repositories\ScenarioEventRepository;
use Yii;
use yii\base\Component;

/**
 * In-memory scenario store for the Interactive Scenario Prototype.
 * Browser refresh restores the current scenario's initial snapshot.
 */
final class ScenarioRepository extends Component
{
    public const DEFAULT_SCENARIO = 'participant-first-time';

    private string $activeScenarioId = self::DEFAULT_SCENARIO;

    /** @var array<string, mixed> */
    private array $state = [];

    /** @var array<string, mixed> */
    private array $initialSnapshot = [];

    private ?EventRepositoryInterface $eventRepository = null;

    public function init()
    {
        parent::init();
        $this->loadScenario(self::DEFAULT_SCENARIO);
    }

    public function loadScenario(string $id): void
    {
        $path = Yii::getAlias('@prototype/scenarios/fixtures/' . $id . '.php');
        if (!is_file($path)) {
            throw new \RuntimeException('Unknown scenario: ' . $id);
        }

        /** @var array<string, mixed> $fixture */
        $fixture = require $path;
        $this->activeScenarioId = $id;
        $this->initialSnapshot = $this->deepCopy($fixture);
        $this->state = $this->deepCopy($fixture);
        $this->eventRepository = null;
    }

    public function resetScenario(): void
    {
        $this->state = $this->deepCopy($this->initialSnapshot);
        $this->eventRepository = null;
    }

    public function getActiveScenarioId(): string
    {
        return $this->activeScenarioId;
    }

    /**
     * @return array<string, mixed>
     */
    public function getState(): array
    {
        return $this->state;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getActiveUser(): ?array
    {
        $userId = $this->state['activeUserId'] ?? null;
        if (!is_string($userId) || $userId === '') {
            return null;
        }

        $user = $this->state['users'][$userId] ?? null;

        return is_array($user) ? $user : null;
    }

    /**
     * Profile values for the active user, with registration-draft overrides applied.
     *
     * @return array<string, string>
     */
    public function getProfileForRegistration(): array
    {
        $user = $this->getActiveUser();
        $profile = is_array($user['profile'] ?? null) ? $user['profile'] : [];
        $draft = $this->state['registrationDraft']['profile'] ?? [];

        if (!is_array($draft)) {
            $draft = [];
        }

        $merged = array_merge($profile, array_filter(
            $draft,
            static fn($value) => $value !== null && $value !== '',
        ));

        $keys = [
            'preferredName',
            'legalName',
            'email',
            'phone',
            'emergencyContactName',
            'emergencyContactPhone',
            'homeLocation',
            'dietaryPreferences',
            'accessibilityRequirements',
            'spokenLanguages',
        ];

        $result = [];
        foreach ($keys as $key) {
            $result[$key] = (string) ($merged[$key] ?? '');
        }

        return $result;
    }

    /**
     * Keys that were non-empty on the stored profile (reusable / pre-filled).
     *
     * @return list<string>
     */
    public function getReusedProfileFieldKeys(): array
    {
        $user = $this->getActiveUser();
        $profile = is_array($user['profile'] ?? null) ? $user['profile'] : [];
        $reused = [];
        foreach ($profile as $key => $value) {
            if (is_string($value) && trim($value) !== '') {
                $reused[] = $key;
            }
        }

        return $reused;
    }

    /**
     * @param array<string, mixed> $profile
     */
    public function saveRegistrationDraftProfile(array $profile): void
    {
        if (!isset($this->state['registrationDraft']) || !is_array($this->state['registrationDraft'])) {
            $this->state['registrationDraft'] = [];
        }

        $clean = [];
        foreach ($profile as $key => $value) {
            if (is_string($key)) {
                $clean[$key] = is_scalar($value) ? (string) $value : '';
            }
        }

        $this->state['registrationDraft']['profile'] = $clean;
    }

    public function events(): EventRepositoryInterface
    {
        if ($this->eventRepository === null) {
            $this->eventRepository = new ScenarioEventRepository($this);
        }

        return $this->eventRepository;
    }

    /**
     * Events shown under My Events for the active participant.
     *
     * @return list<array<string, mixed>>
     */
    public function getMyEvents(): array
    {
        $items = $this->state['myEvents'] ?? [];
        if (!is_array($items)) {
            return [];
        }

        $result = [];
        foreach ($items as $item) {
            if (is_array($item)) {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * Event Home workspace payload for one event, or null if not defined.
     *
     * @return array<string, mixed>|null
     */
    public function getEventHome(string $eventId): ?array
    {
        $homes = $this->state['eventHomes'] ?? [];
        if (!is_array($homes)) {
            return null;
        }

        $home = $homes[$eventId] ?? null;

        return is_array($home) ? $home : null;
    }

    /**
     * @param array<string, mixed> $value
     * @return array<string, mixed>
     */
    private function deepCopy(array $value): array
    {
        return unserialize(serialize($value));
    }
}
