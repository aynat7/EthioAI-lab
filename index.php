<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pages = [
    'home' => __DIR__ . '/pages/public/landing.php',
    'landing' => __DIR__ . '/pages/public/landing.php',
    'login' => __DIR__ . '/pages/auth/login.php',
    'register' => __DIR__ . '/pages/auth/register.php',
    'dashboard' => __DIR__ . '/pages/dashboard/index.php',
    'tasks' => __DIR__ . '/pages/tasks/my-tasks.php',
    'text-annotation' => __DIR__ . '/pages/annotation/text-annotation.php',
    'audio-transcription' => __DIR__ . '/pages/transcription/index.php',
    'sentiment-analysis' => __DIR__ . '/pages/annotation/sentiment-analysis.php',
    'named-entity' => __DIR__ . '/pages/annotation/named-entity.php',
    'evaluation' => __DIR__ . '/pages/evaluation/index.php',
    'quality-review' => __DIR__ . '/pages/review/index.php',
    'performance' => __DIR__ . '/pages/dashboard/performance.php',
    'profile' => __DIR__ . '/pages/profile/index.php',
    'admin' => __DIR__ . '/pages/admin/dashboard.php',
];

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
if ($page === 'logout') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        AuthController::logout();
    }
    redirect('dashboard');
}
if (!isset($pages[$page])) {
    http_response_code(404);
    require __DIR__ . '/pages/errors/404.php';
    exit;
}

if (in_array($page, ['login', 'register'], true) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($page === 'login') {
        AuthController::login($_POST);
    }
    AuthController::register($_POST);
}

$publicPages = ['home', 'landing', 'login', 'register'];
$currentUser = null;
if (!in_array($page, $publicPages, true)) {
    $currentUser = require_authentication();
    if ($page === 'admin') {
        require_admin($currentUser);
    } elseif ($page === 'quality-review') {
        require_role(['admin', 'reviewer'], $currentUser);
    }
}

if (in_array($page, ['login', 'register'], true) && !empty($_SESSION['user_id'])) {
    redirect('dashboard');
}

require $pages[$page];
