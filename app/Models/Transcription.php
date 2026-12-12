<?php
declare(strict_types=1);

final class Transcription
{
    public static function createAudioFile(array $data): int
    {
        $statement = db()->prepare(
            'INSERT INTO audio_files (task_id, original_filename, stored_filename, mime_type, file_size, duration_seconds, uploaded_by) '
            . 'VALUES (:task_id, :original_filename, :stored_filename, :mime_type, :file_size, :duration_seconds, :uploaded_by)'
        );
        $statement->execute([
            'task_id' => (int) $data['task_id'],
            'original_filename' => (string) $data['original_filename'],
            'stored_filename' => (string) $data['stored_filename'],
            'mime_type' => (string) $data['mime_type'],
            'file_size' => (int) $data['file_size'],
            'duration_seconds' => $data['duration_seconds'] ?? null,
            'uploaded_by' => (int) $data['uploaded_by'],
        ]);
        return (int) db()->lastInsertId();
    }

    public static function findAudioForTask(int $taskId): ?array
    {
        $statement = db()->prepare('SELECT * FROM audio_files WHERE task_id = :task_id ORDER BY id DESC LIMIT 1');
        $statement->execute(['task_id' => $taskId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function findAudioById(int $audioId): ?array
    {
        $statement = db()->prepare('SELECT * FROM audio_files WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $audioId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function forAssignment(int $assignmentId): ?array
    {
        $statement = db()->prepare('SELECT * FROM transcriptions WHERE assignment_id = :assignment_id LIMIT 1');
        $statement->execute(['assignment_id' => $assignmentId]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function upsert(array $data): int
    {
        $text = trim((string) $data['transcribed_text']);
        $words = $text === '' ? 0 : count(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: []);
        $chars = mb_strlen($text, 'UTF-8');
        $status = (string) ($data['status'] ?? 'draft');
        $submittedAt = $status === 'submitted' ? date('Y-m-d H:i:s') : null;

        $existing = self::forAssignment((int) $data['assignment_id']);
        if ($existing) {
            $statement = db()->prepare(
                'UPDATE transcriptions SET language = :language, transcribed_text = :transcribed_text, '
                . 'speaker_id = :speaker_id, punctuation_verified = :punctuation_verified, notes = :notes, '
                . 'audio_quality_comments = :audio_quality_comments, word_count = :word_count, char_count = :char_count, '
                . 'status = :status, submitted_at = COALESCE(:submitted_at, submitted_at) '
                . 'WHERE id = :id AND annotator_id = :annotator_id'
            );
            $statement->execute([
                'id' => (int) $existing['id'],
                'annotator_id' => (int) $data['annotator_id'],
                'language' => (string) $data['language'],
                'transcribed_text' => $text,
                'speaker_id' => ($data['speaker_id'] ?? '') !== '' ? trim((string) $data['speaker_id']) : null,
                'punctuation_verified' => !empty($data['punctuation_verified']) ? 1 : 0,
                'notes' => ($data['notes'] ?? '') !== '' ? trim((string) $data['notes']) : null,
                'audio_quality_comments' => ($data['audio_quality_comments'] ?? '') !== '' ? trim((string) $data['audio_quality_comments']) : null,
                'word_count' => $words,
                'char_count' => $chars,
                'status' => $status,
                'submitted_at' => $submittedAt,
            ]);
            return (int) $existing['id'];
        }

        $statement = db()->prepare(
            'INSERT INTO transcriptions (audio_file_id, task_id, assignment_id, annotator_id, language, transcribed_text, speaker_id, punctuation_verified, notes, audio_quality_comments, word_count, char_count, status, submitted_at) '
            . 'VALUES (:audio_file_id, :task_id, :assignment_id, :annotator_id, :language, :transcribed_text, :speaker_id, :punctuation_verified, :notes, :audio_quality_comments, :word_count, :char_count, :status, :submitted_at)'
        );
        $statement->execute([
            'audio_file_id' => (int) $data['audio_file_id'],
            'task_id' => (int) $data['task_id'],
            'assignment_id' => (int) $data['assignment_id'],
            'annotator_id' => (int) $data['annotator_id'],
            'language' => (string) $data['language'],
            'transcribed_text' => $text,
            'speaker_id' => ($data['speaker_id'] ?? '') !== '' ? trim((string) $data['speaker_id']) : null,
            'punctuation_verified' => !empty($data['punctuation_verified']) ? 1 : 0,
            'notes' => ($data['notes'] ?? '') !== '' ? trim((string) $data['notes']) : null,
            'audio_quality_comments' => ($data['audio_quality_comments'] ?? '') !== '' ? trim((string) $data['audio_quality_comments']) : null,
            'word_count' => $words,
            'char_count' => $chars,
            'status' => $status,
            'submitted_at' => $submittedAt,
        ]);
        return (int) db()->lastInsertId();
    }
}
