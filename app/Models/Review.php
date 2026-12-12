<?php
declare(strict_types=1);

final class Review
{
    public static function pendingQueue(): array
    {
        $sql = 'SELECT ta.id AS assignment_id, ta.task_id, ta.user_id, ta.status AS assignment_status, ta.submitted_at, '
            . 't.task_code, t.title, t.task_type, t.language, t.source_text, t.reference_text, '
            . 'u.full_name AS annotator_name '
            . 'FROM task_assignments ta '
            . 'JOIN tasks t ON t.id = ta.task_id '
            . 'JOIN users u ON u.id = ta.user_id '
            . 'WHERE ta.status IN ("submitted", "under_review") '
            . 'ORDER BY ta.submitted_at ASC, ta.id ASC';
        return db()->query($sql)->fetchAll();
    }

    public static function forAssignment(int $assignmentId): array
    {
        $statement = db()->prepare(
            'SELECT r.*, u.full_name AS reviewer_name '
            . 'FROM reviews r JOIN users u ON u.id = r.reviewer_id '
            . 'WHERE r.assignment_id = :assignment_id ORDER BY r.created_at DESC'
        );
        $statement->execute(['assignment_id' => $assignmentId]);
        return $statement->fetchAll();
    }

    public static function create(int $taskId, int $assignmentId, int $reviewerId, string $decision, ?string $feedback): int
    {
        $statement = db()->prepare(
            'INSERT INTO reviews (task_id, assignment_id, reviewer_id, decision, feedback) '
            . 'VALUES (:task_id, :assignment_id, :reviewer_id, :decision, :feedback)'
        );
        $statement->execute([
            'task_id' => $taskId,
            'assignment_id' => $assignmentId,
            'reviewer_id' => $reviewerId,
            'decision' => $decision,
            'feedback' => ($feedback ?? '') !== '' ? trim($feedback) : null,
        ]);
        return (int) db()->lastInsertId();
    }
}
