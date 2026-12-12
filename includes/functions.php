<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $page = 'home', array $query = []): string
{
    $params = ['page' => $page] + $query;
    return (APP_BASE_URL !== '' ? APP_BASE_URL : '') . '/index.php?' . http_build_query($params);
}

function redirect(string $page, array $query = []): never
{
    header('Location: ' . url($page, $query), true, 303);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return is_string($value) ? $value : null;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $submitted = $_POST['_csrf'] ?? '';
    return is_string($submitted)
        && isset($_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $submitted);
}

function db(): PDO
{
    return Database::connection();
}

function user_initials(array $user): string
{
    $parts = preg_split('/\s+/u', trim((string) ($user['full_name'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= function_exists('mb_substr') ? mb_substr($part, 0, 1, 'UTF-8') : substr($part, 0, 1);
    }
    return $initials !== '' ? $initials : 'U';
}

function language_label(string $language): string
{
    return ['am' => 'Amharic (አማርኛ)', 'om' => 'Afaan Oromo', 'en' => 'English'][$language] ?? 'Not set';
}

function record_activity(int $userId, string $activity): void
{
    $statement = db()->prepare('INSERT INTO activity_logs (user_id, activity) VALUES (:user_id, :activity)');
    $statement->execute(['user_id' => $userId, 'activity' => $activity]);
}
