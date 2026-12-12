<?php
declare(strict_types=1);

final class EntityController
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
        if (!$assignment || $assignment['task_type'] !== 'named_entity') {
            json_response(['ok' => false, 'error' => 'Task assignment not found or access denied.'], 403);
        }

        $isLocked = in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);
        if ($isLocked) {
            json_response(['ok' => false, 'error' => 'This NER task has already been submitted and cannot be modified.'], 409);
        }

        $pdo = db();
        try {
            if ($action === 'add') {
                $startPos = (int) ($input['start_pos'] ?? -1);
                $endPos = (int) ($input['end_pos'] ?? -1);
                $label = strtoupper(trim((string) ($input['entity_label'] ?? '')));
                $originalText = (string) ($assignment['source_text'] ?? '');
                $textLen = mb_strlen($originalText, 'UTF-8');

                if ($startPos < 0 || $endPos <= $startPos || $endPos > $textLen) {
                    json_response(['ok' => false, 'error' => 'Invalid entity character offsets.'], 422);
                }
                if (!in_array($label, NER_CATEGORIES, true)) {
                    json_response(['ok' => false, 'error' => 'Invalid NER category.'], 422);
                }

                $entityText = mb_substr($originalText, $startPos, $endPos - $startPos, 'UTF-8');
                if (trim($entityText) === '' || mb_strlen($entityText, 'UTF-8') > 500) {
                    json_response(['ok' => false, 'error' => 'Selected entity text is invalid.'], 422);
                }

                $pdo->beginTransaction();
                Entity::create([
                    'task_id' => (int) $assignment['task_id'],
                    'assignment_id' => $assignmentId,
                    'user_id' => $userId,
                    'entity_text' => $entityText,
                    'entity_label' => $label,
                    'start_pos' => $startPos,
                    'end_pos' => $endPos,
                    'language' => $assignment['language'],
                    'status' => 'draft',
                ]);
                if (in_array($assignment['assignment_status'], ['assigned', 'rejected'], true)) {
                    Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], 'in_progress');
                }
                $pdo->commit();

                json_response([
                    'ok' => true,
                    'message' => 'Entity tagged.',
                    'entities' => Entity::forAssignment($assignmentId),
                ]);
            }

            if ($action === 'edit') {
                $id = (int) ($input['id'] ?? 0);
                $label = strtoupper(trim((string) ($input['entity_label'] ?? '')));
                if ($id <= 0 || !in_array($label, NER_CATEGORIES, true)) {
                    json_response(['ok' => false, 'error' => 'Invalid entity update payload.'], 422);
                }
                if (!Entity::updateLabel($id, $userId, $label)) {
                    json_response(['ok' => false, 'error' => 'Entity not found or cannot be edited.'], 404);
                }
                json_response([
                    'ok' => true,
                    'message' => 'Entity category updated.',
                    'entities' => Entity::forAssignment($assignmentId),
                ]);
            }

            if ($action === 'delete') {
                $id = (int) ($input['id'] ?? 0);
                if ($id <= 0 || !Entity::deleteDraft($id, $userId)) {
                    json_response(['ok' => false, 'error' => 'Entity not found or cannot be deleted.'], 404);
                }
                json_response([
                    'ok' => true,
                    'message' => 'Entity removed.',
                    'entities' => Entity::forAssignment($assignmentId),
                ]);
            }

            if ($action === 'save_draft') {
                $pdo->beginTransaction();
                Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], 'draft');
                record_activity($userId, 'Saved NER draft for ' . $assignment['task_code']);
                $pdo->commit();
                json_response(['ok' => true, 'message' => 'NER draft saved.', 'status' => 'draft']);
            }

            if ($action === 'submit') {
                $items = Entity::forAssignment($assignmentId);
                if (count($items) === 0) {
                    json_response(['ok' => false, 'error' => 'Tag at least one entity before submitting.'], 422);
                }
                $pdo->beginTransaction();
                Entity::markSubmitted($assignmentId, $userId);
                Task::updateAssignmentStatus($assignmentId, (int) $assignment['task_id'], 'submitted', true);
                record_activity($userId, 'Submitted NER task ' . $assignment['task_code']);
                $pdo->commit();
                json_response(['ok' => true, 'message' => 'NER annotations submitted to Quality Review.', 'status' => 'submitted']);
            }

            json_response(['ok' => false, 'error' => 'Unsupported action.'], 400);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] EntityController error: ' . $e->getMessage());
            json_response(['ok' => false, 'error' => 'A database error occurred while saving NER annotations.'], 500);
        }
    }
}
