<?php
// Load Composer Autoloader if needed (sometimes console command doesn't load it before bootstrap)
$rootDir = dirname(dirname(__DIR__));
if (file_exists($rootDir . '/vendor/autoload.php')) {
    require_once $rootDir . '/vendor/autoload.php';
}

if (file_exists($rootDir . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable($rootDir);
    $dotenv->load();
}

Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', $rootDir . '/frontend');
Yii::setAlias('@backend', $rootDir . '/backend');
Yii::setAlias('@console', $rootDir . '/console');
Yii::setAlias('@uploads', $rootDir . '/uploads');
Yii::setAlias('@storage', $rootDir . '/storage');
