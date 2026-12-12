<?php
declare(strict_types=1);

final class ReviewController
{
    public static function handlePost(array $reviewer, array $input): never
    {
        require_role(['admin', 'reviewer'], $reviewer);
        if (!verify_csrf()) {
            http_response_code(419);
            flash('review_error', 'Your form expired. Please try again.');
            redirect('quality-review');
        }

        $assignmentId = (int) ($input['assignment_id'] ?? 0);
        $decision = (string) ($input['decision'] ?? '');
        $feedback = trim((string) ($input['feedback'] ?? ''));

        $assignment = $assignmentId > 0 ? Task::findAssignmentById($assignmentId) : null;
        if (!$assignment || !in_array($assignment['assignment_status'], ['submitted', 'under_review'], true)) {
            flash('review_error', 'Submission is not available for review.');
            redirect('quality-review');
        }

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            flash('review_error', 'Invalid review decision.');
            redirect('quality-review', ['assignment_id' => $assignmentId]);
        }
        if ($decision === 'rejected' && $feedback === '') {
            flash('review_error', 'Please enter reviewer feedback before requesting a correction.');
            redirect('quality-review', ['assignment_id' => $assignmentId]);
        }

        $pdo = db();
        try {
            $pdo->beginTransaction();
            Review::create(
                (int) $assignment['task_id'],
                $assignmentId,
                (int) $reviewer['id'],
                $decision,
                $feedback
            );
            Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], $decision);

            if ($assignment['task_type'] === 'audio_transcription') {
                db()->prepare('UPDATE transcriptions SET status = :status WHERE assignment_id = :assignment_id')
                    ->execute(['status' => $decision, 'assignment_id' => $assignmentId]);
            }

            record_activity(
                (int) $reviewer['id'],
                ($decision === 'approved' ? 'Approved ' : 'Requested correction for ') . $assignment['task_code']
            );
            $pdo->commit();
            flash(
                'review_success',
                $decision === 'approved'
                    ? 'Task ' . $assignment['task_code'] . ' approved.'
                    : 'Correction requested for ' . $assignment['task_code'] . '.'
            );
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] ReviewController error: ' . $e->getMessage());
            flash('review_error', 'Could not record review decision.');
        }

        redirect('quality-review');
    }
}
