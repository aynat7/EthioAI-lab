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
}
