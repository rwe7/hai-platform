<?php

use humhub\modules\prototype\assets\PrototypeAsset;
use yii\helpers\Html;

/* @var \yii\web\View $this */
/* @var string $content */

$this->assetBundles = [];
PrototypeAsset::register($this);

// Hard cache-bust — phones often keep the old hashed asset URL.
$assetVersion = '20260802q';
$protoBundle = $this->assetBundles[PrototypeAsset::class] ?? null;
$protoCss = [];
$protoJs = [];
if ($protoBundle !== null) {
    foreach ($protoBundle->css as $css) {
        $protoCss[] = $protoBundle->baseUrl . '/' . ltrim($css, '/') . '?v=' . $assetVersion;
    }
    foreach ($protoBundle->js as $js) {
        $protoJs[] = $protoBundle->baseUrl . '/' . ltrim($js, '/') . '?v=' . $assetVersion;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= Html::encode($this->title ?: 'Community Platform') ?></title>
    <?php foreach ($protoCss as $href): ?>
        <link rel="stylesheet" href="<?= Html::encode($href) ?>">
    <?php endforeach; ?>
</head>
<body class="proto-body">
<?= $content ?>
<?php foreach ($protoJs as $src): ?>
    <script src="<?= Html::encode($src) ?>"></script>
<?php endforeach; ?>
</body>
</html>
