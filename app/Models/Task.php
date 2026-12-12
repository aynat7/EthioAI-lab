<?php
declare(strict_types=1);

final class Task
{
    public static function create(array $data): int
    {
        $statement = db()->prepare(
            'INSERT INTO tasks (task_code, title, task_type, language, source_text, reference_text, instructions, priority, status, due_date, created_by) '
            . 'VALUES (:task_code, :title, :task_type, :language, :source_text, :reference_text, :instructions, :priority, :status, :due_date, :created_by)'
        );
        $statement->execute([
            'task_code' => trim((string) $data['task_code']),
            'title' => trim((string) $data['title']),
            'task_type' => $data['task_type'],
            'language' => $data['language'],
            'source_text' => $data['source_text'] ?? null,
            'reference_text' => $data['reference_text'] ?? null,
            'instructions' => $data['instructions'] ?? null,
            'priority' => $data['priority'] ?? 'medium',
            'status' => $data['status'] ?? 'available',
            'due_date' => ($data['due_date'] ?? '') !== '' ? $data['due_date'] : null,
            'created_by' => (int) $data['created_by'],
        ]);
        return (int) db()->lastInsertId();
    }

    public static function findById(int $id): ?array
    {
        $statement = db()->prepare('SELECT * FROM tasks WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function allWithDetails(): array
    {
        $sql = 'SELECT t.*, u.full_name AS creator_name, '
            . 'COUNT(DISTINCT ta.id) AS assignment_count, '
            . 'MAX(af.id) AS audio_file_id, MAX(af.original_filename) AS audio_filename '
            . 'FROM tasks t '
            . 'JOIN users u ON u.id = t.created_by '
            . 'LEFT JOIN task_assignments ta ON ta.task_id = t.id '
            . 'LEFT JOIN audio_files af ON af.task_id = t.id '
            . 'GROUP BY t.id '
            . 'ORDER BY t.created_at DESC';
        return db()->query($sql)->fetchAll();
    }

    public static function forUser(int $userId, ?string $taskType = null): array
    {
        $sql = 'SELECT t.*, ta.id AS assignment_id, ta.status AS assignment_status, ta.assigned_at, ta.submitted_at '
            . 'FROM task_assignments ta '
            . 'JOIN tasks t ON t.id = ta.task_id '
            . 'WHERE ta.user_id = :user_id ';
        $params = ['user_id' => $userId];
        if ($taskType !== null) {
            $sql .= 'AND t.task_type = :task_type ';
            $params['task_type'] = $taskType;
        }
        $sql .= 'ORDER BY FIELD(ta.status, "rejected", "in_progress", "draft", "assigned", "submitted", "under_review", "approved"), t.due_date IS NULL, t.due_date ASC, ta.assigned_at DESC';
        $statement = db()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public static function availableForUser(int $userId, int $limit = 6): array
    {
        $statement = db()->prepare(
            'SELECT t.* FROM tasks t '
            . 'WHERE t.status = "available" '
            . 'AND NOT EXISTS (SELECT 1 FROM task_assignments ta WHERE ta.task_id = t.id AND ta.user_id = :user_id) '
            . 'ORDER BY t.created_at DESC LIMIT :limit'
        );
        $statement->bindValue('user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public static function findAssignmentForUser(int $assignmentId, int $userId): ?array
    {
        $statement = db()->prepare(
            'SELECT ta.id AS assignment_id, ta.task_id, ta.user_id, ta.status AS assignment_status, ta.assigned_at, ta.submitted_at, '
            . 't.task_code, t.title, t.task_type, t.language, t.source_text, t.reference_text, t.instructions, t.priority, t.due_date '
            . 'FROM task_assignments ta '
            . 'JOIN tasks t ON t.id = ta.task_id '
            . 'WHERE ta.id = :assignment_id AND ta.user_id = :user_id LIMIT 1'
        );
        $statement->execute(['assignment_id' => $assignmentId, 'user_id' => $userId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function findAssignmentById(int $assignmentId): ?array
    {
        $statement = db()->prepare(
            'SELECT ta.id AS assignment_id, ta.task_id, ta.user_id, ta.status AS assignment_status, ta.assigned_at, ta.submitted_at, '
            . 'u.full_name AS annotator_name, u.email AS annotator_email, '
            . 't.task_code, t.title, t.task_type, t.language, t.source_text, t.reference_text, t.instructions, t.priority, t.due_date '
            . 'FROM task_assignments ta '
            . 'JOIN tasks t ON t.id = ta.task_id '
            . 'JOIN users u ON u.id = ta.user_id '
            . 'WHERE ta.id = :assignment_id LIMIT 1'
        );
        $statement->execute(['assignment_id' => $assignmentId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function findFirstAssignedForType(int $userId, string $taskType): ?array
    {
        $statement = db()->prepare(
            'SELECT ta.id AS assignment_id, ta.task_id, ta.user_id, ta.status AS assignment_status, ta.assigned_at, ta.submitted_at, '
            . 't.task_code, t.title, t.task_type, t.language, t.source_text, t.reference_text, t.instructions, t.priority, t.due_date '
            . 'FROM task_assignments ta '
            . 'JOIN tasks t ON t.id = ta.task_id '
            . 'WHERE ta.user_id = :user_id AND t.task_type = :task_type '
            . 'ORDER BY FIELD(ta.status, "rejected", "in_progress", "draft", "assigned", "submitted", "under_review", "approved"), ta.assigned_at DESC LIMIT 1'
        );
        $statement->execute(['user_id' => $userId, 'task_type' => $taskType]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function assignToUser(int $taskId, int $userId, ?int $assignedBy): int
    {
        $existing = db()->prepare('SELECT id FROM task_assignments WHERE task_id = :task_id AND user_id = :user_id LIMIT 1');
        $existing->execute(['task_id' => $taskId, 'user_id' => $userId]);
        $found = $existing->fetch();
        if ($found) {
            return (int) $found['id'];
        }

        $stmt = db()->prepare(
            'INSERT INTO task_assignments (task_id, user_id, assigned_by, status) VALUES (:task_id, :user_id, :assigned_by, "assigned")'
        );
        $stmt->execute([
            'task_id' => $taskId,
            'user_id' => $userId,
            'assigned_by' => $assignedBy,
        ]);
        $assignmentId = (int) db()->lastInsertId();

        self::synchronizeTaskStatus($taskId);
        return $assignmentId;
    }

    public static function updateAssignmentStatus(int $assignmentId, int $taskId, string $status, bool $markSubmitted = false): void
    {
        if ($markSubmitted) {
            $stmt = db()->prepare(
                'UPDATE task_assignments SET status = :status, submitted_at = CURRENT_TIMESTAMP WHERE id = :id AND task_id = :task_id'
            );
        } else {
            $stmt = db()->prepare('UPDATE task_assignments SET status = :status WHERE id = :id AND task_id = :task_id');
        }
        $stmt->execute(['status' => $status, 'id' => $assignmentId, 'task_id' => $taskId]);

        self::synchronizeTaskStatus($taskId);
    }

    private static function synchronizeTaskStatus(int $taskId): void
    {
        $statement = db()->prepare(
            'UPDATE tasks t '
            . 'LEFT JOIN ('
            . 'SELECT task_id, COUNT(*) AS assignment_count, '
            . 'SUM(status = \'approved\') AS approved_count, '
            . 'SUM(status = \'under_review\') AS under_review_count, '
            . 'SUM(status = \'submitted\') AS submitted_count, '
            . 'SUM(status = \'in_progress\') AS in_progress_count, '
            . 'SUM(status = \'draft\') AS draft_count, '
            . 'SUM(status = \'rejected\') AS rejected_count '
            . 'FROM task_assignments WHERE task_id = :assignment_task_id GROUP BY task_id'
            . ') assignment_status ON assignment_status.task_id = t.id '
            . 'SET t.status = CASE '
            . 'WHEN assignment_status.assignment_count IS NULL THEN \'available\' '
            . 'WHEN assignment_status.approved_count = assignment_status.assignment_count THEN \'approved\' '
            . 'WHEN assignment_status.under_review_count > 0 THEN \'under_review\' '
            . 'WHEN assignment_status.submitted_count > 0 THEN \'submitted\' '
            . 'WHEN assignment_status.rejected_count > 0 THEN \'rejected\' '
            . 'WHEN assignment_status.in_progress_count > 0 THEN \'in_progress\' '
            . 'WHEN assignment_status.draft_count > 0 THEN \'draft\' '
            . 'ELSE \'assigned\' END '
            . 'WHERE t.id = :task_id'
        );
        $statement->execute([
            'assignment_task_id' => $taskId,
            'task_id' => $taskId,
        ]);
    }

    public static function countsForUser(int $userId): array
    {
        $stmt = db()->prepare(
            'SELECT '
            . 'COUNT(*) AS total, '
            . 'SUM(CASE WHEN status IN ("submitted", "under_review", "approved") THEN 1 ELSE 0 END) AS completed, '
            . 'SUM(CASE WHEN status IN ("assigned", "in_progress", "draft", "rejected") THEN 1 ELSE 0 END) AS pending, '
            . 'SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) AS approved '
            . 'FROM task_assignments WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch() ?: [];
        return [
            'total' => (int) ($row['total'] ?? 0),
            'completed' => (int) ($row['completed'] ?? 0),
            'pending' => (int) ($row['pending'] ?? 0),
            'approved' => (int) ($row['approved'] ?? 0),
        ];
    }

    public static function adminCounts(): array
    {
        $row = db()->query(
            'SELECT '
            . 'COUNT(*) AS total_tasks, '
            . 'SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) AS completed_tasks, '
            . 'SUM(CASE WHEN status IN ("submitted", "under_review") THEN 1 ELSE 0 END) AS pending_reviews '
            . 'FROM tasks'
        )->fetch() ?: [];
        return [
            'total_tasks' => (int) ($row['total_tasks'] ?? 0),
            'completed_tasks' => (int) ($row['completed_tasks'] ?? 0),
            'pending_reviews' => (int) ($row['pending_reviews'] ?? 0),
        ];
    }
}
