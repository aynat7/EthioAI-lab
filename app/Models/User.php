<?php
declare(strict_types=1);

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $statement = db()->prepare(
            'SELECT id, full_name, email, password, role, preferred_language, status, created_at '
            . 'FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => mb_strtolower(trim($email), 'UTF-8')]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $statement = db()->prepare(
            'SELECT id, full_name, email, role, preferred_language, status, created_at '
            . 'FROM users WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public static function create(string $fullName, string $email, string $password, string $language, string $role = 'annotator'): int
    {
        $statement = db()->prepare(
            'INSERT INTO users (full_name, email, password, role, preferred_language) '
            . 'VALUES (:full_name, :email, :password, :role, :preferred_language)'
        );
        $statement->execute([
            'full_name' => trim($fullName),
            'email' => mb_strtolower(trim($email), 'UTF-8'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'preferred_language' => $language,
        ]);
        return (int) db()->lastInsertId();
    }

    public static function updateProfile(int $id, string $fullName, string $email, string $language): void
    {
        $statement = db()->prepare(
            'UPDATE users SET full_name = :full_name, email = :email, preferred_language = :preferred_language '
            . 'WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'full_name' => trim($fullName),
            'email' => mb_strtolower(trim($email), 'UTF-8'),
            'preferred_language' => $language,
        ]);
    }

    public static function verifyPassword(int $id, string $password): bool
    {
        $statement = db()->prepare('SELECT password FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ? password_verify($password, (string) $row['password']) : false;
    }

    public static function updatePassword(int $id, string $newPassword): void
    {
        $statement = db()->prepare('UPDATE users SET password = :password WHERE id = :id');
        $statement->execute([
            'id' => $id,
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
    }

    public static function updateLanguage(int $id, string $language): void
    {
        $statement = db()->prepare('UPDATE users SET preferred_language = :preferred_language WHERE id = :id');
        $statement->execute([
            'id' => $id,
            'preferred_language' => $language,
        ]);
    }

    public static function all(): array
    {
        $statement = db()->query(
            'SELECT id, full_name, email, role, preferred_language, status, created_at '
            . 'FROM users ORDER BY created_at DESC'
        );
        return $statement->fetchAll();
    }
}
