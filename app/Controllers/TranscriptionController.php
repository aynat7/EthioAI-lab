<?php
declare(strict_types=1);

final class TranscriptionController
{
    public static function handlePost(array $user, array $input): never
    {
        if (!verify_csrf()) {
            http_response_code(419);
            flash('transcription_error', 'Your form expired. Please try again.');
            redirect('audio-transcription');
        }

        $assignmentId = (int) ($input['assignment_id'] ?? 0);
        $userId = (int) $user['id'];
        $assignment = $assignmentId > 0 ? Task::findAssignmentForUser($assignmentId, $userId) : null;
        if (!$assignment || $assignment['task_type'] !== 'audio_transcription') {
            flash('transcription_error', 'Transcription assignment not found or access denied.');
            redirect('audio-transcription');
        }

        $isLocked = in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);
        if ($isLocked) {
            flash('transcription_error', 'This transcription has already been submitted.');
            redirect('audio-transcription', ['assignment_id' => $assignmentId]);
        }

        $audio = Transcription::findAudioForTask((int) $assignment['task_id']);
        if (!$audio) {
            flash('transcription_error', 'No audio file is attached to this task.');
            redirect('audio-transcription', ['assignment_id' => $assignmentId]);
        }

        $mode = (string) ($input['submit_mode'] ?? 'draft');
        $isDraft = $mode === 'draft';
        $language = (string) ($input['language'] ?? $assignment['language']);
        $text = trim((string) ($input['transcribed_text'] ?? ''));
        $speakerId = trim((string) ($input['speaker_id'] ?? ''));
        $punctuationVerified = !empty($input['punctuation_verified']);
        $notes = trim((string) ($input['notes'] ?? ''));
        $qualityComments = trim((string) ($input['audio_quality_comments'] ?? ''));

        if (!in_array($language, ['am', 'om', 'en'], true)) {
            flash('transcription_error', 'Choose Amharic, Afaan Oromo, or English.');
            redirect('audio-transcription', ['assignment_id' => $assignmentId]);
        }
        if (!$isDraft && $text === '') {
            flash('transcription_error', 'Enter your transcription text before submitting.');
            redirect('audio-transcription', ['assignment_id' => $assignmentId]);
        }

        $pdo = db();
        try {
            $pdo->beginTransaction();
            Transcription::upsert([
                'audio_file_id' => (int) $audio['id'],
                'task_id' => (int) $assignment['task_id'],
                'assignment_id' => $assignmentId,
                'annotator_id' => $userId,
                'language' => $language,
                'transcribed_text' => $text,
                'speaker_id' => $speakerId,
                'punctuation_verified' => $punctuationVerified,
                'notes' => $notes,
                'audio_quality_comments' => $qualityComments,
                'status' => $isDraft ? 'draft' : 'submitted',
            ]);
            Task::updateAssignmentStatus(
                $assignmentId,
                (int) $assignment['task_id'],
                $isDraft ? 'draft' : 'submitted',
                !$isDraft
            );
            record_activity(
                $userId,
                ($isDraft ? 'Saved transcription draft for ' : 'Submitted transcription ') . $assignment['task_code']
            );
            $pdo->commit();
            flash('transcription_success', $isDraft ? 'Transcription draft saved.' : 'Transcription submitted to Quality Review.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] TranscriptionController error: ' . $e->getMessage());
            flash('transcription_error', 'Could not save transcription.');
        }

        redirect('audio-transcription', ['assignment_id' => $assignmentId]);
    }

    public static function streamAudio(array $user, int $audioId): never
    {
        $audio = $audioId > 0 ? Transcription::findAudioById($audioId) : null;
        if (!$audio) {
            http_response_code(404);
            exit('Audio file not found.');
        }

        $role = (string) ($user['role'] ?? '');
        $isPrivileged = in_array($role, ['admin', 'reviewer'], true);
        if (!$isPrivileged) {
            $stmt = db()->prepare('SELECT id FROM task_assignments WHERE task_id = :task_id AND user_id = :user_id LIMIT 1');
            $stmt->execute(['task_id' => (int) $audio['task_id'], 'user_id' => (int) $user['id']]);
            if (!$stmt->fetch()) {
                http_response_code(403);
                exit('Access denied.');
            }
        }

        $safeName = basename((string) $audio['stored_filename']);
        $filePath = AUDIO_UPLOAD_DIR . DIRECTORY_SEPARATOR . $safeName;
        if (!is_file($filePath) || !is_readable($filePath)) {
            http_response_code(404);
            exit('Audio file unavailable.');
        }

        $size = filesize($filePath);
        if ($size === false) {
            http_response_code(500);
            exit('Cannot read audio file.');
        }

        $mime = (string) $audio['mime_type'];
        header('Content-Type: ' . $mime);
        header('Accept-Ranges: bytes');
        header('Cache-Control: private, max-age=3600');
        header('X-Content-Type-Options: nosniff');

        $start = 0;
        $end = $size - 1;
        $rangeHeader = $_SERVER['HTTP_RANGE'] ?? '';
        if (is_string($rangeHeader) && preg_match('/bytes=(\d*)-(\d*)/i', $rangeHeader, $matches)) {
            if ($matches[1] !== '') {
                $start = (int) $matches[1];
            }
            if ($matches[2] !== '') {
                $end = min($end, (int) $matches[2]);
            }
            if ($start > $end || $start >= $size) {
                http_response_code(416);
                header('Content-Range: bytes */' . $size);
                exit;
            }
            http_response_code(206);
            header(sprintf('Content-Range: bytes %d-%d/%d', $start, $end, $size));
        }

        $length = $end - $start + 1;
        header('Content-Length: ' . $length);

        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            http_response_code(500);
            exit;
        }
        fseek($handle, $start);
        $remaining = $length;
        while ($remaining > 0 && !feof($handle)) {
            $chunk = fread($handle, min(8192, $remaining));
            if ($chunk === false) {
                break;
            }
            echo $chunk;
            $remaining -= strlen($chunk);
        }
        fclose($handle);
        exit;
    }
}
