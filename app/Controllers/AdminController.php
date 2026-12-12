<?php
declare(strict_types=1);

final class AdminController
{
    public static function handlePost(array $admin, array $input, array $files): never
    {
        require_admin($admin);
        if (!verify_csrf()) {
            http_response_code(419);
            flash('admin_error', 'Your form expired. Please try again.');
            redirect('admin');
        }

        $action = (string) ($input['action'] ?? '');
        if ($action === 'create_task') {
            self::createTask($admin, $input, $files);
        }
        if ($action === 'assign_task') {
            self::assignTask($admin, $input);
        }

        flash('admin_error', 'Unsupported admin action.');
        redirect('admin');
    }

    private static function createTask(array $admin, array $input, array $files): never
    {
        $title = trim((string) ($input['title'] ?? ''));
        $taskType = (string) ($input['task_type'] ?? '');
        $language = (string) ($input['language'] ?? '');
        $priority = (string) ($input['priority'] ?? 'medium');
        $dueDate = trim((string) ($input['due_date'] ?? ''));
        $sourceText = trim((string) ($input['source_text'] ?? ''));
        $referenceText = trim((string) ($input['reference_text'] ?? ''));
        $instructions = trim((string) ($input['instructions'] ?? ''));
        $assigneeId = (int) ($input['assignee_id'] ?? 0);

        if ($title === '' || mb_strlen($title, 'UTF-8') > 200) {
            flash('admin_error', 'Enter a task title (up to 200 characters).');
            redirect('admin');
        }
        if (!array_key_exists($taskType, TASK_TYPES)) {
            flash('admin_error', 'Select a valid task type.');
            redirect('admin');
        }
        if (!in_array($language, ['am', 'om', 'en'], true)) {
            flash('admin_error', 'Select Amharic, Afaan Oromo, or English.');
            redirect('admin');
        }
        if (!in_array($priority, ['low', 'medium', 'high'], true)) {
            $priority = 'medium';
        }
        if ($taskType !== 'audio_transcription' && $sourceText === '') {
            flash('admin_error', 'Provide source text for text, sentiment, NER, or evaluation tasks.');
            redirect('admin');
        }

        $uploadedAudio = null;
        if ($taskType === 'audio_transcription') {
            $uploadedAudio = self::validateAndStoreAudio($files['audio_file'] ?? null);
        }

        $taskCode = 'EAI-' . random_int(5000, 9999);
        $pdo = db();
        try {
            $pdo->beginTransaction();
            $taskId = Task::create([
                'task_code' => $taskCode,
                'title' => $title,
                'task_type' => $taskType,
                'language' => $language,
                'source_text' => $sourceText !== '' ? $sourceText : null,
                'reference_text' => $referenceText !== '' ? $referenceText : null,
                'instructions' => $instructions !== '' ? $instructions : null,
                'priority' => $priority,
                'status' => $assigneeId > 0 ? 'assigned' : 'available',
                'due_date' => $dueDate !== '' ? $dueDate : null,
                'created_by' => (int) $admin['id'],
            ]);

            if ($uploadedAudio !== null) {
                Transcription::createAudioFile([
                    'task_id' => $taskId,
                    'original_filename' => $uploadedAudio['original_filename'],
                    'stored_filename' => $uploadedAudio['stored_filename'],
                    'mime_type' => $uploadedAudio['mime_type'],
                    'file_size' => $uploadedAudio['file_size'],
                    'duration_seconds' => null,
                    'uploaded_by' => (int) $admin['id'],
                ]);
            }

            if ($assigneeId > 0) {
                $assignee = User::findById($assigneeId);
                if (!$assignee || $assignee['status'] !== 'active') {
                    throw new RuntimeException('Selected assignee does not exist or is disabled.');
                }
                Task::assignToUser($taskId, $assigneeId, (int) $admin['id']);
            }

            record_activity((int) $admin['id'], 'Created task ' . $taskCode);
            $pdo->commit();
            flash('admin_success', 'Task ' . $taskCode . ' created successfully.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($uploadedAudio !== null && is_file($uploadedAudio['full_path'])) {
                @unlink($uploadedAudio['full_path']);
            }
            error_log('[EthioAI Lab] AdminController::createTask error: ' . $e->getMessage());
            flash('admin_error', 'Could not create task: ' . $e->getMessage());
        }

        redirect('admin');
    }

    private static function assignTask(array $admin, array $input): never
    {
        $taskId = (int) ($input['task_id'] ?? 0);
        $userId = (int) ($input['user_id'] ?? 0);
        $task = $taskId > 0 ? Task::findById($taskId) : null;
        $user = $userId > 0 ? User::findById($userId) : null;

        if (!$task || !$user || $user['status'] !== 'active') {
            flash('admin_error', 'Invalid task or active user selected.');
            redirect('admin');
        }

        $pdo = db();
        try {
            $pdo->beginTransaction();
            Task::assignToUser($taskId, $userId, (int) $admin['id']);
            record_activity((int) $admin['id'], 'Assigned ' . $task['task_code'] . ' to ' . $user['full_name']);
            $pdo->commit();
            flash('admin_success', 'Assigned ' . $task['task_code'] . ' to ' . $user['full_name'] . '.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[EthioAI Lab] AdminController::assignTask error: ' . $e->getMessage());
            flash('admin_error', 'Could not assign task.');
        }

        redirect('admin');
    }

    private static function validateAndStoreAudio(?array $file): array
    {
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('admin_error', 'Upload a valid audio file (MP3, WAV, OGG, or M4A) for transcription tasks.');
            redirect('admin');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > AUDIO_MAX_BYTES) {
            flash('admin_error', 'Audio file must be between 1 byte and 25 MB.');
            redirect('admin');
        }

        $originalName = basename((string) ($file['name'] ?? ''));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, AUDIO_ALLOWED_EXTENSIONS, true)) {
            flash('admin_error', 'Unsupported audio extension. Allowed: MP3, WAV, OGG, M4A.');
            redirect('admin');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpPath)) {
            flash('admin_error', 'Invalid file upload.');
            redirect('admin');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (!in_array($mime, AUDIO_ALLOWED_MIMES, true)) {
            flash('admin_error', 'Invalid audio MIME type detected (' . $mime . ').');
            redirect('admin');
        }

        if (!is_dir(AUDIO_UPLOAD_DIR)) {
            mkdir(AUDIO_UPLOAD_DIR, 0750, true);
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . $ext;
        $targetPath = AUDIO_UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedName;
        if (!move_uploaded_file($tmpPath, $targetPath)) {
            flash('admin_error', 'Could not store uploaded audio file on server.');
            redirect('admin');
        }

        return [
            'original_filename' => $originalName,
            'stored_filename' => $storedName,
            'mime_type' => $mime,
            'file_size' => $size,
            'full_path' => $targetPath,
        ];
    }
}
