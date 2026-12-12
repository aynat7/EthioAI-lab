<?php
declare(strict_types=1);

final class AuthController
{
    public static function register(array $input): void
    {
        if (!verify_csrf()) {
            http_response_code(419);
            flash('register_error', 'Your form expired. Please try again.');
            redirect('register');
        }

        $name = trim((string) ($input['full_name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $confirmation = (string) ($input['password_confirmation'] ?? '');
        $language = (string) ($input['preferred_language'] ?? '');

        if ($name === '' || mb_strlen($name, 'UTF-8') > 150) {
            self::registrationError('Enter your full name (up to 150 characters).');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            self::registrationError('Enter a valid email address.');
        }
        if (strlen($password) < 8 || strlen($password) > 4096) {
            self::registrationError('Choose a password with at least 8 characters.');
        }
        if (!hash_equals($password, $confirmation)) {
            self::registrationError('The password confirmation does not match.');
        }
        if (!in_array($language, ['am', 'om', 'en'], true)) {
            self::registrationError('Choose Amharic, Afaan Oromo, or English.');
        }

        $pdo = null;
        try {
            if (User::findByEmail($email) !== null) {
                self::registrationError('An account already exists for that email address.');
            }

            $pdo = db();
            $pdo->beginTransaction();
            $userId = User::create($name, $email, $password, $language);
            record_activity($userId, 'Account registered');
            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($exception->getCode() === '23000') {
                self::registrationError('An account already exists for that email address.');
            }
            error_log('[EthioAI Lab] Registration failed: ' . $exception->getMessage());
            self::registrationError('We could not create your account right now. Please try again.');
        } catch (RuntimeException $exception) {
            if ($pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] Registration unavailable: ' . $exception->getMessage());
            self::registrationError('Registration is temporarily unavailable. Please try again shortly.');
        }

        flash('success', 'Your account is ready. Sign in to continue.');
        redirect('login');
    }

    public static function login(array $input): void
    {
        if (!verify_csrf()) {
            http_response_code(419);
            flash('login_error', 'Your form expired. Please try again.');
            redirect('login');
        }

        $email = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            flash('login_error', 'Enter a valid email address and password.');
            redirect('login');
        }

        try {
            $user = User::findByEmail($email);
            if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password'])) {
                flash('login_error', 'The email or password you entered is incorrect.');
                redirect('login');
            }

            session_regenerate_id(true);
            unset($_SESSION['_csrf']);
            unset($user['password']);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user'] = $user;
            unset($_SESSION['intended_page']);
            try {
                record_activity((int) $user['id'], 'Signed in');
            } catch (Throwable $exception) {
                error_log('[EthioAI Lab] Could not write sign-in activity log.');
            }
            redirect('dashboard');
        } catch (RuntimeException $exception) {
            error_log('[EthioAI Lab] Login unavailable: ' . $exception->getMessage());
            flash('login_error', 'Sign in is temporarily unavailable. Please try again shortly.');
            redirect('login');
        }
    }

    public static function logout(): void
    {
        if (!verify_csrf()) {
            http_response_code(419);
            redirect('dashboard');
        }
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId > 0) {
            try {
                record_activity($userId, 'Signed out');
            } catch (Throwable $exception) {
                error_log('[EthioAI Lab] Could not write sign-out activity log.');
            }
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        redirect('login');
    }

    private static function registrationError(string $message): never
    {
        flash('register_error', $message);
        redirect('register');
    }
}
