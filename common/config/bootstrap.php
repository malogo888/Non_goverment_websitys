<?php

// Load Yii class if not already loaded
if (!class_exists('Yii')) {
    $basePath = dirname(dirname(__DIR__));
    require_once $basePath . '/vendor/yiisoft/yii2/Yii.php';
}

Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('@backend', dirname(dirname(__DIR__)) . '/backend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');
