<?php

namespace humhub\modules\prototype\controllers;

use humhub\components\access\ControllerAccess;
use humhub\components\Controller;
use humhub\modules\prototype\Module;
use humhub\modules\prototype\scenarios\ScenarioRepository;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * Participant event-centric workspace: My Events + Event Home.
 */
class WorkspaceController extends Controller
{
    public $access = ControllerAccess::class;

    public $layout = '@prototype/views/layouts/prototype';

    protected $doNotInterceptActionIds = ['*'];

    public function setJsViewStatus()
    {
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $scenario = Yii::$app->request->get('scenario');
        if (is_string($scenario) && $scenario !== '') {
            try {
                $this->scenarios()->loadScenario($scenario);
            } catch (\RuntimeException) {
                // Keep the currently loaded scenario if the id is unknown.
            }
        }

        return true;
    }

    public function actionMyEvents()
    {
        $scenarios = $this->scenarios();
        $activeUser = $scenarios->getActiveUser();
        $name = (string) ($activeUser['displayName'] ?? 'Participant');

        $this->setPageTitle('My Events');

        return $this->render('my-events', [
            'events' => $scenarios->getMyEvents(),
            'participantName' => $name,
            'scenarioId' => $scenarios->getActiveScenarioId(),
        ]);
    }

    public function actionHome(?string $id = null)
    {
        $event = $this->resolveEvent($id);
        $home = $this->scenarios()->getEventHome($event->id);
        if ($home === null) {
            throw new NotFoundHttpException('Event Home is not available for this scenario.');
        }

        $this->setPageTitle($event->title . ' · Event Home');

        return $this->render('home', [
            'event' => $event,
            'home' => $home,
            'scenarioId' => $this->scenarios()->getActiveScenarioId(),
            'lifecyclePhase' => (string) ($home['lifecyclePhase'] ?? 'prepare'),
        ]);
    }

    /**
     * Calm On-site Event Home — companion during the workshop (presentation only).
     */
    public function actionOnsite(?string $id = null)
    {
        $event = $this->resolveEvent($id);
        $home = $this->scenarios()->getEventHome($event->id);
        $onsite = is_array($home['onsite'] ?? null) ? $home['onsite'] : null;

        if ($onsite === null) {
            // Allow demo even when scenario has no home — use built-in calm defaults.
            $onsite = self::defaultOnsiteContent();
        }

        $this->setPageTitle($event->title . ' · On-site');

        return $this->render('onsite', [
            'event' => $event,
            'onsite' => $onsite,
            'scenarioId' => $this->scenarios()->getActiveScenarioId(),
        ]);
    }

    /**
     * Minimal Afterwards Event Home — community continues after the workshop.
     */
    public function actionAfterwards(?string $id = null)
    {
        $event = $this->resolveEvent($id);

        $this->setPageTitle($event->title . ' · Afterwards');

        return $this->render('afterwards', [
            'event' => $event,
            'scenarioId' => $this->scenarios()->getActiveScenarioId(),
        ]);
    }


    public function actionSection(?string $id = null, ?string $section = null)
    {
        $event = $this->resolveEvent($id);
        $home = $this->scenarios()->getEventHome($event->id);
        if ($home === null || !is_string($section) || $section === '') {
            throw new NotFoundHttpException('Section not found.');
        }

        $sectionMeta = null;
        foreach ($home['sections'] ?? [] as $item) {
            if (is_array($item) && ($item['id'] ?? '') === $section) {
                $sectionMeta = $item;
                break;
            }
        }

        if ($sectionMeta === null) {
            throw new NotFoundHttpException('Unknown Event Home section.');
        }

        if (!empty($sectionMeta['future']) || (isset($sectionMeta['available']) && $sectionMeta['available'] === false)) {
            $this->setPageTitle(($sectionMeta['label'] ?? 'Section') . ' · Coming soon');

            return $this->render('section-pending', [
                'event' => $event,
                'section' => $sectionMeta,
                'scenarioId' => $this->scenarios()->getActiveScenarioId(),
            ]);
        }

        $bodies = is_array($home['sectionBodies'] ?? null) ? $home['sectionBodies'] : [];
        $body = is_array($bodies[$section] ?? null) ? $bodies[$section] : [
            'title' => (string) ($sectionMeta['label'] ?? 'Section'),
            'lede' => (string) ($sectionMeta['description'] ?? ''),
            'blocks' => [],
        ];

        $whatsNew = [];
        foreach ($home['whatsNew'] ?? [] as $item) {
            if (is_array($item) && ($item['section'] ?? '') === $section) {
                $whatsNew[] = $item;
            }
        }

        $this->setPageTitle(($body['title'] ?? $sectionMeta['label']) . ' · ' . $event->title);

        return $this->render('section', [
            'event' => $event,
            'home' => $home,
            'section' => $sectionMeta,
            'body' => $body,
            'whatsNew' => $whatsNew,
            'scenarioId' => $this->scenarios()->getActiveScenarioId(),
        ]);
    }

    public function renderContent($content)
    {
        $layoutFile = $this->findLayoutFile($this->getView());
        if ($layoutFile !== false) {
            return $this->getView()->renderFile($layoutFile, ['content' => $content], $this);
        }

        return $content;
    }

    private function scenarios(): ScenarioRepository
    {
        /** @var Module $module */
        $module = Yii::$app->getModule('prototype');

        return $module->getScenarioRepository();
    }

    private function resolveEvent(?string $id)
    {
        $events = $this->scenarios()->events();
        $details = $id !== null && $id !== ''
            ? $events->findDetailsById($id)
            : $events->findDefaultDetails();

        if ($details === null) {
            throw new NotFoundHttpException('Event not found in the active scenario.');
        }

        return $details;
    }

    /**
     * @return array<string, mixed>
     */
    private static function defaultOnsiteContent(): array
    {
        return [
            'schedule' => [
                ['time' => '09:00', 'title' => 'Morning circle', 'place' => 'Main hall'],
                ['time' => '11:00', 'title' => 'Session block', 'place' => 'Main hall'],
                ['time' => '13:00', 'title' => 'Lunch', 'place' => 'Dining room'],
                ['time' => '15:00', 'title' => 'Afternoon session', 'place' => 'Main hall'],
                ['time' => '18:30', 'title' => 'Dinner', 'place' => 'Dining room'],
                ['time' => '20:00', 'title' => 'Evening gathering', 'place' => 'Lounge'],
            ],
            'venue' => [
                'summary' => 'Seminarhaus Bergblick — main hall upstairs, dining on the ground floor.',
                'hint' => 'Printed maps are also at the entrance desk.',
            ],
            'meals' => [
                'Breakfast 08:00 · Lunch 13:00 · Dinner 18:30',
                'Tea and water available all day in the lounge',
            ],
            'downloads' => [
                ['label' => 'Venue map (PDF)', 'note' => 'Quiet reference'],
                ['label' => 'Today one-pager', 'note' => 'Schedule only'],
            ],
            'emergency' => [
                'name' => 'Morgan (organizer on duty)',
                'phone' => '+49 171 000 0000',
                'note' => 'For urgent needs only. Otherwise ask a facilitator in the room.',
            ],
            'announcements' => [
                'Evening session starts in the lounge, not the main hall.',
            ],
        ];
    }
}
