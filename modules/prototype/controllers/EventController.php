<?php

namespace humhub\modules\prototype\controllers;

use humhub\components\access\ControllerAccess;
use humhub\components\Controller;
use humhub\modules\prototype\event\AdaptiveDemo;
use humhub\modules\prototype\Module;
use Yii;
use yii\web\NotFoundHttpException;

class EventController extends Controller
{
    /**
     * Allow access without login, independent of HumHub guest mode.
     */
    public $access = ControllerAccess::class;

    /**
     * @var string Use the module prototype layout (not HumHub’s logged-in shell).
     */
    public $layout = '@prototype/views/layouts/prototype';

    protected $doNotInterceptActionIds = ['*'];

    /**
     * Skip HumHub PJAX view-state JS — this page does not load the core bundle.
     */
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
                /** @var Module $module */
                $module = Yii::$app->getModule('prototype');
                $module->getScenarioRepository()->loadScenario($scenario);
            } catch (\RuntimeException) {
                // Keep the currently loaded scenario if the id is unknown.
            }
        }

        return true;
    }

    public function actionDetails(?string $id = null)
    {
        /** @var Module $module */
        $module = Yii::$app->getModule('prototype');
        $events = $module->getScenarioRepository()->events();

        $details = $id !== null && $id !== ''
            ? $events->findDetailsById($id)
            : $events->findDefaultDetails();

        if ($details === null) {
            throw new NotFoundHttpException('Event not found in the active scenario.');
        }

        $this->setPageTitle($details->title);

        return $this->render('details', [
            'event' => $details,
            'scenarioId' => $module->getScenarioRepository()->getActiveScenarioId(),
        ]);
    }

    /**
     * Adaptive Event demo: one Event, three relationship lenses (presentation only).
     */
    public function actionAdapt(?string $id = null)
    {
        /** @var Module $module */
        $module = Yii::$app->getModule('prototype');
        $events = $module->getScenarioRepository()->events();

        $eventId = $id !== null && $id !== '' ? $id : AdaptiveDemo::EVENT_ID;
        $details = $events->findDetailsById($eventId) ?? $events->findDefaultDetails();

        if ($details === null) {
            throw new NotFoundHttpException('Event not found in the active scenario.');
        }

        $lensId = AdaptiveDemo::normalizeLens(Yii::$app->request->get('as'));
        $lens = AdaptiveDemo::lens($lensId);

        $this->setPageTitle($details->title . ' · ' . $lens['persona']);

        return $this->render('adapt', [
            'event' => $details,
            'lensId' => $lensId,
            'lens' => $lens,
            'scenarioId' => 'adaptive-event',
        ]);
    }

    /**
     * Avoid HumHub’s layout-content wrapper; the prototype layout is self-contained.
     */
    public function renderContent($content)
    {
        $layoutFile = $this->findLayoutFile($this->getView());
        if ($layoutFile !== false) {
            return $this->getView()->renderFile($layoutFile, ['content' => $content], $this);
        }

        return $content;
    }
}
