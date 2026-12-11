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
    <script>
        // Load theme from localStorage before render
        const storedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', storedTheme);
    </script>
    <title><?= Html::encode($this->title) ?> - Ad Asset Portal</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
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
        
        /* Stepper and Theme overrides */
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

        .wizard-stepper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 1.25rem;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
        }
        .wizard-step-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            text-align: center;
            padding: 0.5rem;
        }
        .wizard-step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 24px; /* 8px padding + 16px circle radius */
            left: calc(50% + 16px);
            width: calc(100% - 32px);
            height: 2px;
            background: #e2e8f0;
            z-index: 1;
        }
        .wizard-step-item.active:not(:last-child)::after {
            background: var(--primary-color);
        }
        .wizard-step-item.completed:not(:last-child)::after {
            background: #10b981;
        }
        .wizard-step-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        .wizard-step-item.active .wizard-step-circle {
            background: var(--primary-gradient);
            color: white;
        }
        .wizard-step-item.completed .wizard-step-circle {
            background: #10b981;
            color: white;
        }
        .wizard-step-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #64748b;
            position: relative;
            z-index: 2;
        }
        .wizard-step-item.active .wizard-step-title {
            color: var(--primary-color);
        }
        .wizard-step-item.completed .wizard-step-title {
            color: #10b981;
        }

        /* Custom dark theme refinements */
        [data-bs-theme="dark"] body {
            background-color: #0f172a;
            color: #f1f5f9;
        }
        [data-bs-theme="dark"] .glass-card {
            background: rgba(30, 41, 59, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }
        [data-bs-theme="dark"] .bg-white, [data-bs-theme="dark"] .card {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .text-dark, [data-bs-theme="dark"] h1, [data-bs-theme="dark"] h2, [data-bs-theme="dark"] h3, [data-bs-theme="dark"] h4, [data-bs-theme="dark"] h5, [data-bs-theme="dark"] h6 {
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .bg-light, [data-bs-theme="dark"] .drop-zone {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        [data-bs-theme="dark"] .table {
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .table td, [data-bs-theme="dark"] .table th {
            border-color: #334155 !important;
        }
        [data-bs-theme="dark"] .form-control {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        [data-bs-theme="dark"] .form-control:focus {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .wizard-stepper {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        [data-bs-theme="dark"] .type-card {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        [data-bs-theme="dark"] .footer {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
    </style>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom border-bottom py-3" style="border-color: rgba(255, 255, 255, 0.15) !important;">
        <div class="container-fluid px-4">
            <a class="navbar-brand navbar-brand-custom d-flex align-items-center" href="<?= Url::to(['/site/index']) ?>">
                <i class="fa-solid fa-rectangle-ad me-2 text-white"></i>
                <span>AD PORTAL</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                <ul class="navbar-nav align-items-center">
                    <!-- Dark Mode Toggle -->
                    <li class="nav-item me-3">
                        <button type="button" class="btn btn-link text-white p-0 text-decoration-none" id="themeToggle" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
                            <i class="fa-solid fa-moon fa-lg" id="themeIcon"></i>
                        </button>
                    </li>
                    <?php if ($isGuest): ?>
                        <li class="nav-item">
                            <a class="nav-link text-dark fw-semibold px-3" href="<?= Url::to(['/site/login']) ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-premium btn-sm" href="<?= Url::to(['/site/register']) ?>">Create Account</a>
                        </li>
                    <?php else: ?>
                        <!-- User Dropdown -->
                        <li class="nav-item me-3">
                            <span class="text-white-50 small">
                                <i class="fa-solid fa-building me-1"></i>
                                <?= Html::encode($user->company->name) ?>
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
                <!-- Client Portal Sidebar Navigation -->
                <div class="col-md-3 col-lg-2 mb-4">
                    <div class="card border-0 sidebar p-3 shadow-sm rounded-4">
                        <div class="text-white mb-4 px-2">
                            <small class="text-uppercase tracking-wider opacity-50">Client Space</small>
                        </div>
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? 'active' : '' ?>" href="<?= Url::to(['/site/index']) ?>">
                                    <i class="fa-solid fa-chart-line me-2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= Yii::$app->controller->id === 'campaign' && Yii::$app->controller->action->id === 'create' ? 'active' : '' ?>" href="<?= Url::to(['/campaign/create']) ?>">
                                    <i class="fa-solid fa-plus-circle me-2"></i> Create Campaign
                                </a>
                            </li>
                            <?php if ($user->isAdmin()): ?>
                                <li class="nav-item mt-3">
                                    <small class="text-uppercase tracking-wider opacity-50 px-3" style="font-size: 0.65rem;">Administration</small>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-warning fw-semibold" href="<?= Html::encode(Yii::$app->params['backendUrl']) ?>" target="_blank">
                                        <i class="fa-solid fa-screwdriver-wrench me-2"></i> Admin Panel <i class="fa-solid fa-up-right-from-square ms-1 small"></i>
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
        <span class="text-muted small">&copy; <?= date('Y') ?> Ad Asset Management. All Rights Reserved.</span>
    </div>
</footer>

<!-- Bootstrap 5.3 JavaScript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Theme Toggle JS Script -->
<script>
    function toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        html.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Update theme icon
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            if (newTheme === 'dark') {
                themeIcon.className = 'fa-solid fa-sun fa-lg';
            } else {
                themeIcon.className = 'fa-solid fa-moon fa-lg';
            }
        }
    }
    
    // Set initial icon state on load
    document.addEventListener("DOMContentLoaded", function() {
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            if (currentTheme === 'dark') {
                themeIcon.className = 'fa-solid fa-sun fa-lg';
            } else {
                themeIcon.className = 'fa-solid fa-moon fa-lg';
            }
        }
    });
</script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
