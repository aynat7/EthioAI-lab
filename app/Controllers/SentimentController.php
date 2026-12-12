<?php
declare(strict_types=1);

final class SentimentController
{
    public static function handlePost(array $user, array $input): never
    {
        if (!verify_csrf()) {
            http_response_code(419);
            flash('sentiment_error', 'Your form expired. Please try again.');
            redirect('sentiment-analysis');
        }

        $assignmentId = (int) ($input['assignment_id'] ?? 0);
        $userId = (int) $user['id'];
        $assignment = $assignmentId > 0 ? Task::findAssignmentForUser($assignmentId, $userId) : null;
        if (!$assignment || $assignment['task_type'] !== 'sentiment_analysis') {
            flash('sentiment_error', 'Task assignment not found or access denied.');
            redirect('sentiment-analysis');
        }

        $isLocked = in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);
        if ($isLocked) {
            flash('sentiment_error', 'This sentiment task has already been submitted.');
            redirect('sentiment-analysis', ['assignment_id' => $assignmentId]);
        }

        $label = (string) ($input['sentiment_label'] ?? '');
        $confidence = (string) ($input['confidence_level'] ?? 'High');
        $explanation = trim((string) ($input['explanation'] ?? ''));
        $mode = (string) ($input['submit_mode'] ?? 'submit');
        $isDraft = $mode === 'draft';

        if (!in_array($label, SENTIMENT_LABELS, true)) {
            flash('sentiment_error', 'Select Positive, Negative, or Neutral.');
            redirect('sentiment-analysis', ['assignment_id' => $assignmentId]);
        }
        if (!in_array($confidence, CONFIDENCE_LEVELS, true)) {
            $confidence = 'High';
        }
        if (!$isDraft && $explanation === '') {
            flash('sentiment_error', 'Provide an explanation before submitting.');
            redirect('sentiment-analysis', ['assignment_id' => $assignmentId]);
        }

        $pdo = db();
        try {
            $pdo->beginTransaction();
            Sentiment::upsert([
                'task_id' => (int) $assignment['task_id'],
                'assignment_id' => $assignmentId,
                'user_id' => $userId,
                'original_text' => (string) ($assignment['source_text'] ?? ''),
                'sentiment_label' => $label,
                'explanation' => $explanation !== '' ? $explanation : 'Draft saved',
                'confidence_level' => $confidence,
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
                ($isDraft ? 'Saved sentiment draft for ' : 'Submitted Sentiment ') . $assignment['task_code']
            );
            $pdo->commit();
            flash('sentiment_success', $isDraft ? 'Sentiment draft saved.' : 'Sentiment classification submitted to Quality Review.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] SentimentController error: ' . $e->getMessage());
            flash('sentiment_error', 'Could not save sentiment classification.');
        }

        redirect('sentiment-analysis', ['assignment_id' => $assignmentId]);
    }
}
