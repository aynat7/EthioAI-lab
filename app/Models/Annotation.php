<?php
declare(strict_types=1);

final class Annotation
{
    public static function forAssignment(int $assignmentId): array
    {
        $statement = db()->prepare(
            'SELECT id, task_id, assignment_id, user_id, original_text, selected_text, start_pos, end_pos, label, language, notes, status, created_at, updated_at '
            . 'FROM annotations WHERE assignment_id = :assignment_id ORDER BY start_pos ASC, id ASC'
        );
        $statement->execute(['assignment_id' => $assignmentId]);
        return $statement->fetchAll();
    }

    public static function findOwned(int $id, int $userId): ?array
    {
        $statement = db()->prepare('SELECT * FROM annotations WHERE id = :id AND user_id = :user_id LIMIT 1');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $statement = db()->prepare(
            'INSERT INTO annotations (task_id, assignment_id, user_id, original_text, selected_text, start_pos, end_pos, label, language, notes, status) '
            . 'VALUES (:task_id, :assignment_id, :user_id, :original_text, :selected_text, :start_pos, :end_pos, :label, :language, :notes, :status)'
        );
        $statement->execute([
            'task_id' => (int) $data['task_id'],
            'assignment_id' => (int) $data['assignment_id'],
            'user_id' => (int) $data['user_id'],
            'original_text' => (string) $data['original_text'],
            'selected_text' => (string) $data['selected_text'],
            'start_pos' => (int) $data['start_pos'],
            'end_pos' => (int) $data['end_pos'],
            'label' => trim((string) $data['label']),
            'language' => (string) $data['language'],
            'notes' => ($data['notes'] ?? '') !== '' ? trim((string) $data['notes']) : null,
            'status' => $data['status'] ?? 'draft',
        ]);
        return (int) db()->lastInsertId();
    }

    public static function update(int $id, int $userId, string $label, ?string $notes = null): bool
    {
        $statement = db()->prepare(
            'UPDATE annotations SET label = :label, notes = :notes WHERE id = :id AND user_id = :user_id AND status = "draft"'
        );
        $statement->execute([
            'id' => $id,
            'user_id' => $userId,
            'label' => trim($label),
            'notes' => ($notes ?? '') !== '' ? trim($notes) : null,
        ]);
        return $statement->rowCount() > 0;
    }

    public static function deleteDraft(int $id, int $userId): bool
    {
        $statement = db()->prepare('DELETE FROM annotations WHERE id = :id AND user_id = :user_id AND status = "draft"');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }

    public static function markSubmitted(int $assignmentId, int $userId): void
    {
        $statement = db()->prepare(
            'UPDATE annotations SET status = "submitted" WHERE assignment_id = :assignment_id AND user_id = :user_id'
        );
        $statement->execute(['assignment_id' => $assignmentId, 'user_id' => $userId]);
    }
}
