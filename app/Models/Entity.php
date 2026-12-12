<?php
declare(strict_types=1);

final class Entity
{
    public static function forAssignment(int $assignmentId): array
    {
        $statement = db()->prepare(
            'SELECT id, task_id, assignment_id, user_id, entity_text, entity_label, start_pos, end_pos, language, status, created_at, updated_at '
            . 'FROM named_entities WHERE assignment_id = :assignment_id ORDER BY start_pos ASC, id ASC'
        );
        $statement->execute(['assignment_id' => $assignmentId]);
        return $statement->fetchAll();
    }

    public static function create(array $data): int
    {
        $statement = db()->prepare(
            'INSERT INTO named_entities (task_id, assignment_id, user_id, entity_text, entity_label, start_pos, end_pos, language, status) '
            . 'VALUES (:task_id, :assignment_id, :user_id, :entity_text, :entity_label, :start_pos, :end_pos, :language, :status)'
        );
        $statement->execute([
            'task_id' => (int) $data['task_id'],
            'assignment_id' => (int) $data['assignment_id'],
            'user_id' => (int) $data['user_id'],
            'entity_text' => (string) $data['entity_text'],
            'entity_label' => (string) $data['entity_label'],
            'start_pos' => (int) $data['start_pos'],
            'end_pos' => (int) $data['end_pos'],
            'language' => (string) $data['language'],
            'status' => $data['status'] ?? 'draft',
        ]);
        return (int) db()->lastInsertId();
    }

    public static function updateLabel(int $id, int $userId, string $label): bool
    {
        $statement = db()->prepare(
            'UPDATE named_entities SET entity_label = :entity_label WHERE id = :id AND user_id = :user_id AND status = "draft"'
        );
        $statement->execute(['id' => $id, 'user_id' => $userId, 'entity_label' => $label]);
        return $statement->rowCount() > 0;
    }

    public static function deleteDraft(int $id, int $userId): bool
    {
        $statement = db()->prepare('DELETE FROM named_entities WHERE id = :id AND user_id = :user_id AND status = "draft"');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }

    public static function markSubmitted(int $assignmentId, int $userId): void
    {
        $statement = db()->prepare(
            'UPDATE named_entities SET status = "submitted" WHERE assignment_id = :assignment_id AND user_id = :user_id'
        );
        $statement->execute(['assignment_id' => $assignmentId, 'user_id' => $userId]);
    }
}
