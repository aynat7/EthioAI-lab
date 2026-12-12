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
    'settings' => __DIR__ . '/pages/profile/settings.php',
    'admin' => __DIR__ . '/pages/admin/dashboard.php',
];

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
if ($page === 'logout') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        AuthController::logout();
    }
    redirect('dashboard');
}
if ($page !== 'audio-stream' && !isset($pages[$page])) {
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
    if ($page === 'audio-stream') {
        TranscriptionController::streamAudio($currentUser, (int) ($_GET['id'] ?? 0));
    }
    if ($page === 'admin') {
        require_admin($currentUser);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AdminController::handlePost($currentUser, $_POST, $_FILES);
        }
    } elseif ($page === 'quality-review') {
        require_role(['admin', 'reviewer'], $currentUser);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ReviewController::handlePost($currentUser, $_POST);
        }
    } elseif ($page === 'sentiment-analysis' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        SentimentController::handlePost($currentUser, $_POST);
    } elseif ($page === 'audio-transcription' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        TranscriptionController::handlePost($currentUser, $_POST);
    } elseif ($page === 'tasks' && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'claim_task') {
        if (!verify_csrf()) {
            http_response_code(419);
            flash('tasks_error', 'Your form expired. Please try again.');
            redirect('tasks');
        }
        $taskId = (int) ($_POST['task_id'] ?? 0);
        $task = $taskId > 0 ? Task::findById($taskId) : null;
        if (!$task || $task['status'] !== 'available') {
            flash('tasks_error', 'This task is no longer available to claim.');
            redirect('tasks');
        }
        try {
            db()->beginTransaction();
            $assignmentId = Task::assignToUser($taskId, (int) $currentUser['id'], (int) $currentUser['id']);
            record_activity((int) $currentUser['id'], 'Claimed task ' . $task['task_code']);
            db()->commit();
            redirect(task_type_page($task['task_type']), ['assignment_id' => $assignmentId]);
        } catch (Throwable $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            error_log('[EthioAI Lab] Claim task error: ' . $e->getMessage());
            flash('tasks_error', 'Could not claim task.');
            redirect('tasks');
        }
    }
}

if (in_array($page, ['login', 'register'], true) && !empty($_SESSION['user_id'])) {
    redirect('dashboard');
}

require $pages[$page];
