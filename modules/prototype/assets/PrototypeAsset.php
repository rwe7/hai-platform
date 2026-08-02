<?php

namespace humhub\modules\prototype\assets;

use humhub\components\assets\AssetBundle;
use yii\web\View;

/**
 * Standalone prototype assets — no HumHub CoreBundle/AppAsset dependency.
 */
class PrototypeAsset extends AssetBundle
{
    public $sourcePath = '@prototype/resources';

    /**
     * @var array|false
     */
    public $defaultDepends = [];

    public $depends = [];

    public $defer = false;

    public $jsPosition = View::POS_END;

    public $css = [
        'css/event-details.css',
    ];

    public $js = [
        'js/event-details.js',
    ];

    public $forceCopy = true;
}
