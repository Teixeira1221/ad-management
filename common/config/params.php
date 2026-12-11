<?php
return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Ad Manager Mailer',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
    'slackWebhookUrl' => $_ENV['SLACK_WEBHOOK_URL'] ?? '',
    'teamsWebhookUrl' => $_ENV['TEAMS_WEBHOOK_URL'] ?? '',
    'frontendUrl' => 'http://localhost:8080',
    'backendUrl' => 'http://localhost:8081',
];
