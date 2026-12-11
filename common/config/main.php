<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => $_ENV['DB_DSN'] ?? 'mysql:host=localhost;dbname=ad_management',
            'username' => $_ENV['DB_USERNAME'] ?? 'root',
            'password' => $_ENV['DB_PASSWORD'] ?? '',
            'charset' => $_ENV['DB_CHARSET'] ?? 'utf8',
            'enableSchemaCache' => YII_ENV_PROD,
            'schemaCacheDuration' => 3600,
            'schemaCache' => 'cache',
        ],
        'authManager' => [
            'class' => \yii\rbac\DbManager::class,
        ],
        'queue' => [
            'class' => \yii\queue\db\Queue::class,
            'db' => 'db',
            'tableName' => '{{%queue}}',
            'channel' => $_ENV['QUEUE_CHANNEL'] ?? 'queue',
            'mutex' => \yii\mutex\MysqlMutex::class,
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@common/mail',
            'useFileTransport' => empty($_ENV['SMTP_HOST']), // If SMTP_HOST is not set, use file transport
            'transport' => [
                'scheme' => 'smtp',
                'host' => $_ENV['SMTP_HOST'] ?? 'localhost',
                'username' => $_ENV['SMTP_USERNAME'] ?? '',
                'password' => $_ENV['SMTP_PASSWORD'] ?? '',
                'port' => $_ENV['SMTP_PORT'] ?? 1025,
                'dsn' => !empty($_ENV['SMTP_HOST']) ? sprintf(
                    'smtp://%s:%s@%s:%s',
                    urlencode($_ENV['SMTP_USERNAME'] ?? ''),
                    urlencode($_ENV['SMTP_PASSWORD'] ?? ''),
                    $_ENV['SMTP_HOST'],
                    $_ENV['SMTP_PORT'] ?? 1025
                ) : null,
            ],
        ],
        'userService' => [
            'class' => \common\services\UserService::class,
        ],
        'campaignService' => [
            'class' => \common\services\CampaignService::class,
        ],
        'assetService' => [
            'class' => \common\services\AssetService::class,
        ],
        'notificationService' => [
            'class' => \common\services\NotificationService::class,
        ],
        'gamService' => [
            'class' => \common\services\GamService::class,
        ],
        'pdfService' => [
            'class' => \common\components\PdfService::class,
        ],
    ],
];
