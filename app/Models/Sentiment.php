<?php
declare(strict_types=1);

final class Sentiment
{
    public static function forAssignment(int $assignmentId): ?array
    {
        $statement = db()->prepare(
            'SELECT * FROM sentiments WHERE assignment_id = :assignment_id LIMIT 1'
        );
        $statement->execute(['assignment_id' => $assignmentId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function upsert(array $data): int
    {
        $existing = self::forAssignment((int) $data['assignment_id']);
        if ($existing) {
            $statement = db()->prepare(
                'UPDATE sentiments SET sentiment_label = :sentiment_label, explanation = :explanation, '
                . 'confidence_level = :confidence_level, status = :status '
                . 'WHERE id = :id AND user_id = :user_id'
            );
            $statement->execute([
                'id' => (int) $existing['id'],
                'user_id' => (int) $data['user_id'],
                'sentiment_label' => (string) $data['sentiment_label'],
                'explanation' => trim((string) $data['explanation']),
                'confidence_level' => (string) $data['confidence_level'],
                'status' => (string) $data['status'],
            ]);
            return (int) $existing['id'];
        }

        $statement = db()->prepare(
            'INSERT INTO sentiments (task_id, assignment_id, user_id, original_text, sentiment_label, explanation, confidence_level, status) '
            . 'VALUES (:task_id, :assignment_id, :user_id, :original_text, :sentiment_label, :explanation, :confidence_level, :status)'
        );
        $statement->execute([
            'task_id' => (int) $data['task_id'],
            'assignment_id' => (int) $data['assignment_id'],
            'user_id' => (int) $data['user_id'],
            'original_text' => (string) $data['original_text'],
            'sentiment_label' => (string) $data['sentiment_label'],
            'explanation' => trim((string) $data['explanation']),
            'confidence_level' => (string) $data['confidence_level'],
            'status' => (string) $data['status'],
        ]);
        return (int) db()->lastInsertId();
    }
}
