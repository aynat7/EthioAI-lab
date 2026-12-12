<?php
declare(strict_types=1);

function require_authentication(): array
{
    static $authenticatedUser = null;
    if (is_array($authenticatedUser)) {
        return $authenticatedUser;
    }
    if (empty($_SESSION['user_id'])) {
        redirect('login');
    }

    try {
        $authenticatedUser = DashboardController::profile();
        return $authenticatedUser;
    } catch (RuntimeException $exception) {
        error_log('[EthioAI Lab] Authorization check unavailable: ' . $exception->getMessage());
        http_response_code(503);
        exit('The service is temporarily unavailable. Please try again shortly.');
    }
}

function require_role(array $allowedRoles, array $user): void
{
    if (!in_array($user['role'] ?? '', $allowedRoles, true)) {
        http_response_code(403);
        require dirname(__DIR__, 2) . '/pages/errors/403.php';
        exit;
    }
}
