<?php

namespace humhub\modules\prototype\controllers;

use humhub\components\access\ControllerAccess;
use humhub\components\Controller;
use humhub\modules\prototype\Module;
use humhub\modules\prototype\registration\WizardSteps;
use humhub\modules\prototype\scenarios\ScenarioRepository;
use Yii;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;

/**
 * Participant registration journey (prototype UI — no database).
 */
class RegistrationController extends Controller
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

    public function actionStart(?string $eventId = null)
    {
        $event = $this->resolveEvent($eventId);
        $this->setPageTitle('Register · ' . $event->title);

        return $this->render('start', [
            'event' => $event,
            'steps' => WizardSteps::all(),
            'scenarioId' => $this->scenarios()->getActiveScenarioId(),
        ]);
    }

    public function actionDetails(?string $eventId = null)
    {
        $event = $this->resolveEvent($eventId);
        $scenarios = $this->scenarios();

        if (Yii::$app->request->isPost) {
            $posted = Yii::$app->request->post('Profile', []);
            if (!is_array($posted)) {
                $posted = [];
            }
            $scenarios->saveRegistrationDraftProfile($posted);

            return $this->redirect($this->wizardUrl('options', $event->id));
        }

        $this->setPageTitle('Your details · Register');

        return $this->render('details', [
            'event' => $event,
            'profile' => $scenarios->getProfileForRegistration(),
            'reusedKeys' => $scenarios->getReusedProfileFieldKeys(),
            'activeUser' => $scenarios->getActiveUser(),
            'scenarioId' => $scenarios->getActiveScenarioId(),
            'stepNumber' => 1,
            'stepTotal' => WizardSteps::TOTAL,
            'stepTitle' => 'Your details',
        ]);
    }

    /**
     * Step 2 placeholder so Continue from Step 1 has a real destination.
     */
    public function actionOptions(?string $eventId = null)
    {
        $event = $this->resolveEvent($eventId);
        $this->setPageTitle('Event options · Register');

        return $this->render('options', [
            'event' => $event,
            'scenarioId' => $this->scenarios()->getActiveScenarioId(),
            'stepNumber' => 2,
            'stepTotal' => WizardSteps::TOTAL,
            'stepTitle' => 'Event options',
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

    private function resolveEvent(?string $eventId)
    {
        $events = $this->scenarios()->events();
        $event = $eventId !== null && $eventId !== ''
            ? $events->findDetailsById($eventId)
            : $events->findDefaultDetails();

        if ($event === null) {
            throw new NotFoundHttpException('Event not found in the active scenario.');
        }

        return $event;
    }

    private function wizardUrl(string $action, string $eventId): string
    {
        return Url::to([
            '/prototype/registration/' . $action,
            'eventId' => $eventId,
            'scenario' => $this->scenarios()->getActiveScenarioId(),
        ]);
    }
}
