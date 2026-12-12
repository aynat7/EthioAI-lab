<?php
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
$page = $_GET['page'] ?? 'home';
if (!isset($pages[$page])) {
    http_response_code(404);
    $page = 'home';
}
require $pages[$page];
