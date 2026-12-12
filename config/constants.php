<?php
declare(strict_types=1);

define('AUDIO_UPLOAD_DIR', dirname(__DIR__) . '/uploads/audio');
define('AUDIO_MAX_BYTES', 25 * 1024 * 1024); // 25 MB
define('AUDIO_ALLOWED_EXTENSIONS', ['mp3', 'wav', 'ogg', 'm4a']);
define('AUDIO_ALLOWED_MIMES', [
    'audio/mpeg',
    'audio/mp3',
    'audio/wav',
    'audio/x-wav',
    'audio/wave',
    'audio/vnd.wave',
    'audio/ogg',
    'application/ogg',
    'audio/mp4',
    'audio/x-m4a',
    'audio/m4a',
    'video/mp4',
]);

define('TASK_TYPES', [
    'text_annotation' => 'Text Annotation',
    'sentiment_analysis' => 'Sentiment Analysis',
    'named_entity' => 'Named Entity Recognition',
    'audio_transcription' => 'Audio Transcription',
    'ai_evaluation' => 'AI Response Evaluation',
]);

define('TASK_STATUSES', [
    'available' => 'Available',
    'assigned' => 'Assigned',
    'in_progress' => 'In Progress',
    'draft' => 'Draft',
    'submitted' => 'Submitted',
    'under_review' => 'Under Review',
    'approved' => 'Approved',
    'rejected' => 'Rejected',
]);

define('NER_CATEGORIES', ['PERSON', 'LOCATION', 'ORGANIZATION', 'DATE', 'OTHER']);
define('SENTIMENT_LABELS', ['Positive', 'Negative', 'Neutral']);
define('CONFIDENCE_LEVELS', ['Low', 'Medium', 'High']);
