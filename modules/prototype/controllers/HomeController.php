<?php

namespace humhub\modules\prototype\controllers;

use humhub\components\access\ControllerAccess;
use humhub\components\Controller;
use humhub\modules\prototype\Module;
use humhub\modules\prototype\PrototypeVersion;
use humhub\modules\prototype\scenarios\ScenarioCatalog;
use Yii;
use yii\web\NotFoundHttpException;

/**
 * Facilitator entry point for the Interactive Scenario Prototype.
 */
class HomeController extends Controller
{
    public $access = ControllerAccess::class;

    public $layout = '@prototype/views/layouts/prototype';

    protected $doNotInterceptActionIds = ['*'];

    public function setJsViewStatus()
    {
    }

    public function actionIndex()
    {
        $this->setPageTitle('Prototype Home');

        return $this->render('index', [
            'versionLabel' => PrototypeVersion::LABEL,
        ]);
    }

    /**
     * Landing for catalogued scenarios whose screens are not implemented yet.
     */
    public function actionPending(?string $scenario = null)
    {
        $scenario = is_string($scenario) && $scenario !== ''
            ? $scenario
            : (string) Yii::$app->request->get('scenario', '');

        $match = null;
        foreach (ScenarioCatalog::all() as $item) {
            if ($item['id'] === $scenario) {
                $match = $item;
                break;
            }
        }

        if ($match === null) {
            throw new NotFoundHttpException('Unknown prototype scenario.');
        }

        if ($scenario !== '') {
            try {
                /** @var Module $module */
                $module = Yii::$app->getModule('prototype');
                $module->getScenarioRepository()->loadScenario($scenario);
            } catch (\RuntimeException) {
                // Fixture may be missing; still show the pending page.
            }
        }

        $this->setPageTitle($match['label'] . ' · Prototype');

        return $this->render('pending', [
            'scenario' => $match,
            'versionLabel' => PrototypeVersion::LABEL,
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
}
