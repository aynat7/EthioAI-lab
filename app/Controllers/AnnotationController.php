<?php
declare(strict_types=1);

final class AnnotationController
{
    public static function handleJson(array $user, array $input): never
    {
        if (!verify_csrf()) {
            json_response(['ok' => false, 'error' => 'Invalid CSRF token.'], 419);
        }

        $action = (string) ($input['action'] ?? '');
        $assignmentId = (int) ($input['assignment_id'] ?? 0);
        $userId = (int) $user['id'];

        $assignment = $assignmentId > 0 ? Task::findAssignmentForUser($assignmentId, $userId) : null;
        if (!$assignment || $assignment['task_type'] !== 'text_annotation') {
            json_response(['ok' => false, 'error' => 'Task assignment not found or access denied.'], 403);
        }

        $isLocked = in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);
        if ($isLocked) {
            json_response(['ok' => false, 'error' => 'This task has already been submitted and cannot be modified.'], 409);
        }

        $pdo = db();
        try {
            if ($action === 'add') {
                $startPos = (int) ($input['start_pos'] ?? -1);
                $endPos = (int) ($input['end_pos'] ?? -1);
                $label = trim((string) ($input['label'] ?? ''));
                $notes = trim((string) ($input['notes'] ?? ''));
                $originalText = (string) ($assignment['source_text'] ?? '');
                $textLen = mb_strlen($originalText, 'UTF-8');

                if ($startPos < 0 || $endPos <= $startPos || $endPos > $textLen) {
                    json_response(['ok' => false, 'error' => 'Invalid text selection offsets.'], 422);
                }
                if ($label === '' || mb_strlen($label, 'UTF-8') > 100) {
                    json_response(['ok' => false, 'error' => 'Please select a valid annotation label.'], 422);
                }

                $selectedText = mb_substr($originalText, $startPos, $endPos - $startPos, 'UTF-8');
                if (trim($selectedText) === '') {
                    json_response(['ok' => false, 'error' => 'Selected text cannot be empty.'], 422);
                }

                $pdo->beginTransaction();
                $id = Annotation::create([
                    'task_id' => (int) $assignment['task_id'],
                    'assignment_id' => $assignmentId,
                    'user_id' => $userId,
                    'original_text' => $originalText,
                    'selected_text' => $selectedText,
                    'start_pos' => $startPos,
                    'end_pos' => $endPos,
                    'label' => $label,
                    'language' => $assignment['language'],
                    'notes' => $notes,
                    'status' => 'draft',
                ]);
                if (in_array($assignment['assignment_status'], ['assigned', 'rejected'], true)) {
                    Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], 'in_progress');
                }
                $pdo->commit();

                json_response([
                    'ok' => true,
                    'message' => 'Annotation saved.',
                    'annotations' => Annotation::forAssignment($assignmentId),
                ]);
            }

            if ($action === 'edit') {
                $id = (int) ($input['id'] ?? 0);
                $label = trim((string) ($input['label'] ?? ''));
                $notes = trim((string) ($input['notes'] ?? ''));
                if ($id <= 0 || $label === '' || mb_strlen($label, 'UTF-8') > 100) {
                    json_response(['ok' => false, 'error' => 'Invalid annotation update payload.'], 422);
                }
                $updated = Annotation::update($id, $userId, $label, $notes);
                if (!$updated) {
                    json_response(['ok' => false, 'error' => 'Annotation not found or cannot be edited.'], 404);
                }
                json_response([
                    'ok' => true,
                    'message' => 'Annotation updated.',
                    'annotations' => Annotation::forAssignment($assignmentId),
                ]);
            }

            if ($action === 'delete') {
                $id = (int) ($input['id'] ?? 0);
                if ($id <= 0 || !Annotation::deleteDraft($id, $userId)) {
                    json_response(['ok' => false, 'error' => 'Annotation not found or cannot be deleted.'], 404);
                }
                json_response([
                    'ok' => true,
                    'message' => 'Annotation deleted.',
                    'annotations' => Annotation::forAssignment($assignmentId),
                ]);
            }

            if ($action === 'save_draft') {
                $pdo->beginTransaction();
                Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], 'draft');
                record_activity($userId, 'Saved draft for ' . $assignment['task_code']);
                $pdo->commit();
                json_response(['ok' => true, 'message' => 'Draft saved for ' . $assignment['task_code'] . '.', 'status' => 'draft']);
            }

            if ($action === 'submit') {
                $items = Annotation::forAssignment($assignmentId);
                if (count($items) === 0) {
                    json_response(['ok' => false, 'error' => 'Add at least one annotation before submitting.'], 422);
                }
                $pdo->beginTransaction();
                Annotation::markSubmitted($assignmentId, $userId);
                Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], 'submitted', true);
                record_activity($userId, 'Submitted Text Annotation ' . $assignment['task_code']);
                $pdo->commit();
                json_response(['ok' => true, 'message' => 'Annotation submitted to Quality Review.', 'status' => 'submitted']);
            }

            json_response(['ok' => false, 'error' => 'Unsupported action.'], 400);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] AnnotationController error: ' . $e->getMessage());
            json_response(['ok' => false, 'error' => 'A database error occurred while saving your annotation.'], 500);
        }
    }
}
