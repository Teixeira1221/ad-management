<?php

namespace common\components;

use Yii;
use yii\base\ActionFilter;

/**
 * SecurityFilter injects security headers and manages session idle timeouts.
 */
class SecurityFilter extends ActionFilter
{
    /** @var int Session inactivity timeout (30 minutes) */
    public int $sessionTimeout = 1800;

    /**
     * Executes before action running.
     */
    public function beforeAction($action): bool
    {
        // 1. Process Session Timeout
        if (!Yii::$app->user->isGuest) {
            $session = Yii::$app->session;
            $now = time();
            $lastActivity = $session->get('last_activity');

            if ($lastActivity !== null && ($now - $lastActivity) > $this->sessionTimeout) {
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('warning', 'Your session expired due to inactivity.');
                Yii::$app->response->redirect(['site/login']);
                return false;
            }
            // Update last activity timestamp
            $session->set('last_activity', $now);
        }

        return parent::beforeAction($action);
    }

    /**
     * Executes after action running, injecting headers.
     */
    public function afterAction($action, $result)
    {
        $response = Yii::$app->response;

        // Apply strict security headers
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        
        // Add relaxed CSP for Google Fonts and standard local scripts with frame/object restrictions
        $csp = "default-src 'self' 'unsafe-inline' 'unsafe-eval' https://fonts.googleapis.com https://fonts.gstatic.com https://cdn.jsdelivr.net; img-src 'self' data: http: https:; font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net; object-src 'none'; frame-ancestors 'self';";
        $response->headers->set('Content-Security-Policy', $csp);

        return parent::afterAction($action, $result);
    }
}
