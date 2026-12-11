<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;

$isGuest = Yii::$app->user->isGuest;
$user = !$isGuest ? Yii::$app->user->identity : null;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - Administration Portal</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #BE0016;
            --primary-dark: #960012;
            --primary-light: #e5173a;
            --primary-gradient: linear-gradient(135deg, #BE0016 0%, #960012 100%);
            --sidebar-bg: var(--primary-color);
            --body-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --card-hover-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Albert Sans', sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
        }

        h1, h2, h3, h4, h5, h6, .outfit-font {
            font-family: 'Albert Sans', sans-serif;
            font-weight: 700;
        }

        .navbar-brand-custom {
            font-family: 'Albert Sans', sans-serif;
            font-weight: 800;
            color: white !important;
            -webkit-text-fill-color: white !important;
            font-size: 1.5rem;
        }

        .navbar-custom {
            background-color: var(--primary-color) !important;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .glass-card:hover {
            box-shadow: var(--card-hover-shadow);
        }

        .btn-premium {
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 18px;
            transition: opacity 0.2s ease;
        }

        .btn-premium:hover {
            opacity: 0.9;
            color: white;
        }

        .sidebar {
            background-color: var(--sidebar-bg);
            color: rgba(255, 255, 255, 0.75);
            min-height: 100vh;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            padding: 10px 15px;
            margin: 4px 0;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        .text-indigo {
            color: var(--primary-color) !important;
        }
        
        /* Theme overrides */
        .text-primary {
            color: var(--primary-color) !important;
        }
        .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }
        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }
        .btn-outline-indigo {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .btn-outline-indigo:hover, .btn-outline-indigo:focus, .btn-outline-indigo:active {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }
    </style>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark py-3" style="background-color: var(--primary-color) !important;">
        <div class="container-fluid px-4">
            <a class="navbar-brand navbar-brand-custom d-flex align-items-center" href="<?= Url::to(['/site/index']) ?>">
                <i class="fa-solid fa-screwdriver-wrench me-2 text-white"></i>
                <span>ADMIN AREA</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                <ul class="navbar-nav align-items-center">
                    <?php if ($isGuest): ?>
                        <li class="nav-item">
                            <a class="nav-link text-white fw-semibold px-3" href="<?= Url::to(['/site/login']) ?>">Login</a>
                        </li>
                    <?php else: ?>
                        <!-- User details -->
                        <li class="nav-item me-3">
                            <span class="text-light small font-monospace">
                                <i class="fa-solid fa-shield-halved text-warning me-1"></i>
                                <?= strtoupper(Html::encode($user->role)) ?>
                            </span>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white fw-semibold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fa-regular fa-circle-user fa-lg me-1"></i>
                                <?= Html::encode($user->username) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                                <li>
                                    <?= Html::beginForm(['/site/logout'], 'post', ['id' => 'logout-form']) ?>
                                    <?= Html::submitButton(
                                        '<i class="fa-solid fa-arrow-right-from-bracket me-2 text-danger"></i> Logout',
                                        ['class' => 'dropdown-item text-danger py-2']
                                    ) ?>
                                    <?= Html::endForm() ?>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="flex-shrink-0 my-4">
    <div class="container-fluid px-4">
        <div class="row">
            <?php if (!$isGuest): ?>
                <!-- Admin Space Navigation -->
                <div class="col-md-3 col-lg-2 mb-4">
                    <div class="card border-0 sidebar p-3 shadow-sm rounded-4">
                        <div class="text-white mb-4 px-2">
                            <small class="text-uppercase tracking-wider opacity-50">Administration</small>
                        </div>
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? 'active' : '' ?>" href="<?= Url::to(['/site/index']) ?>">
                                    <i class="fa-solid fa-chart-line me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'company' ? 'active' : '' ?>" href="<?= Url::to(['/company/index']) ?>">
                                    <i class="fa-solid fa-users-view-finder me-2"></i> Client Profiles
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'campaign' ? 'active' : '' ?>" href="<?= Url::to(['/campaign/index']) ?>">
                                    <i class="fa-solid fa-folder-open me-2"></i> Campaigns Review
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'asset-type-config' ? 'active' : '' ?>" href="<?= Url::to(['/asset-type-config/index']) ?>">
                                    <i class="fa-solid fa-sliders me-2"></i> Asset Slots Manager
                                </a>
                            </li>
                            <?php if ($user->isSuperAdmin()): ?>
                            <li class="nav-item mt-3">
                                <small class="text-uppercase tracking-wider opacity-50 px-3" style="font-size: 0.65rem;">Super Admin</small>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'notification-settings' ? 'active' : '' ?>" href="<?= Url::to(['/notification-settings/index']) ?>">
                                    <i class="fa-solid fa-bell me-2"></i> Webhooks & Alerts
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'audit-log' ? 'active' : '' ?>" href="<?= Url::to(['/audit-log/index']) ?>">
                                    <i class="fa-solid fa-fingerprint me-2"></i> System Audit Logs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'user' ? 'active' : '' ?>" href="<?= Url::to(['/user/index']) ?>">
                                    <i class="fa-solid fa-user-lock me-2"></i> User Manager
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-md-9 col-lg-10">
                    <?= $content ?>
                </div>
            <?php else: ?>
                <div class="col-12">
                    <?= $content ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<footer class="footer mt-auto py-3 bg-white border-top">
    <div class="container text-center">
        <span class="text-muted small">&copy; <?= date('Y') ?> Ad Asset Management - Administrative Area.</span>
    </div>
</footer>

<!-- Bootstrap 5.3 Javascript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
