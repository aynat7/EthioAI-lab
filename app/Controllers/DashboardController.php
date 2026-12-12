<?php
declare(strict_types=1);

final class DashboardController
{
    public static function profile(): array
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $user = $userId > 0 ? User::findById($userId) : null;
        if (!$user || $user['status'] !== 'active') {
            unset($_SESSION['user_id'], $_SESSION['user']);
            redirect('login');
        }

        $_SESSION['user'] = $user;
        return $user;
    }
}
