<?php

namespace humhub\modules\prototype\controllers;

use humhub\components\access\ControllerAccess;
use humhub\components\Controller;
use humhub\modules\prototype\event\AdaptiveDemo;
use humhub\modules\prototype\journey\WorkshopJourney;
use humhub\modules\prototype\Module;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * Continuous walkthrough: one workshop evolving over time (Prototype v0.5).
 */
class JourneyController extends Controller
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

        try {
            $this->moduleRepo()->loadScenario('participant-first-time');
        } catch (\RuntimeException) {
            // Keep default if fixture missing.
        }

        return true;
    }

    public function actionIndex()
    {
        return $this->redirect(['/prototype/journey/step', 'step' => 'discover']);
    }

    public function actionStep(?string $step = null)
    {
        $stepId = WorkshopJourney::normalizeStep($step ?? Yii::$app->request->get('step'));
        $stepMeta = WorkshopJourney::step($stepId);

        if (in_array($stepId, WorkshopJourney::homeDataSteps(), true)) {
            try {
                $this->moduleRepo()->loadScenario('participant-returning');
            } catch (\RuntimeException) {
                // Fall back to defaults below.
            }
        }

        $event = $this->resolveEvent();
        $home = $this->moduleRepo()->getEventHome($event->id);
        $repo = $this->moduleRepo();

        $this->setPageTitle($stepMeta['title'] . ' · Walkthrough');

        $common = [
            'event' => $event,
            'step' => $stepMeta,
            'stepId' => $stepId,
            'steps' => WorkshopJourney::steps(),
            'stepIndex' => WorkshopJourney::stepIndex($stepId),
            'nextStepId' => WorkshopJourney::nextStepId($stepId),
            'previousStepId' => WorkshopJourney::previousStepId($stepId),
            'home' => $home,
        ];

        $prepareParams = array_merge($common, [
            'whatsNew' => is_array($home['whatsNew'] ?? null) ? $home['whatsNew'] : [],
            'sections' => is_array($home['sections'] ?? null) ? $home['sections'] : [],
        ]);

        return match ($stepId) {
            'discover' => $this->render('discover', $common),
            'register' => $this->render('register', $common),
            'alex-details' => $this->render('alex-details', array_merge($common, [
                'profile' => $repo->getProfileForRegistration(),
                'reusedKeys' => $repo->getReusedProfileFieldKeys(),
                'userName' => (string) (($repo->getActiveUser()['displayName'] ?? null) ?: 'Alex'),
            ])),
            'alex-prepare' => $this->render('prepare', $prepareParams),
            'diana' => $this->render('diana', array_merge($common, [
                'profile' => $repo->getProfileForRegistration(),
                'reusedKeys' => $repo->getReusedProfileFieldKeys(),
                'userName' => (string) (($repo->getActiveUser()['displayName'] ?? null) ?: 'Diana'),
            ])),
            'diana-prepare' => $this->render('prepare', $prepareParams),
            'onsite' => $this->render('onsite', array_merge($common, [
                'onsite' => is_array($home['onsite'] ?? null) ? $home['onsite'] : $this->defaultOnsite(),
            ])),
            'afterwards' => $this->render('afterwards', $common),
            'organizer' => $this->render('organizer', array_merge($common, [
                'areas' => AdaptiveDemo::organizerAreas(),
            ])),
            'next' => $this->render('next', $common),
            'again' => $this->render('again', $common),
            default => throw new NotFoundHttpException('Unknown walkthrough step.'),
        };
    }

    public function renderContent($content)
    {
        $layoutFile = $this->findLayoutFile($this->getView());
        if ($layoutFile !== false) {
            return $this->getView()->renderFile($layoutFile, ['content' => $content], $this);
        }

        return $content;
    }

    private function moduleRepo()
    {
        /** @var Module $module */
        $module = Yii::$app->getModule('prototype');

        return $module->getScenarioRepository();
    }

    private function resolveEvent()
    {
        $events = $this->moduleRepo()->events();
        $details = $events->findDetailsById(WorkshopJourney::EVENT_ID)
            ?? $events->findDefaultDetails();

        if ($details === null) {
            throw new NotFoundHttpException('Workshop not found.');
        }

        return $details;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultOnsite(): array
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
