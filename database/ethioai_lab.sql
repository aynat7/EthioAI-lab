CREATE DATABASE IF NOT EXISTS ethioai_lab
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ethioai_lab;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'annotator', 'reviewer') NOT NULL DEFAULT 'annotator',
  preferred_language ENUM('am', 'om', 'en') NOT NULL DEFAULT 'en',
  status ENUM('active', 'disabled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role_status (role, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  activity VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_activity_logs_user_created (user_id, created_at),
  CONSTRAINT fk_activity_logs_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_code VARCHAR(32) NOT NULL,
  title VARCHAR(200) NOT NULL,
  task_type ENUM('text_annotation', 'sentiment_analysis', 'named_entity', 'audio_transcription', 'ai_evaluation') NOT NULL,
  language ENUM('am', 'om', 'en') NOT NULL DEFAULT 'am',
  source_text LONGTEXT NULL,
  reference_text TEXT NULL,
  instructions TEXT NULL,
  priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
  status ENUM('available', 'assigned', 'in_progress', 'draft', 'submitted', 'under_review', 'approved', 'rejected') NOT NULL DEFAULT 'available',
  due_date DATE NULL,
  created_by BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tasks_code (task_code),
  KEY idx_tasks_type_status (task_type, status),
  KEY idx_tasks_language (language),
  CONSTRAINT fk_tasks_created_by
    FOREIGN KEY (created_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS task_assignments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  assigned_by BIGINT UNSIGNED NULL,
  status ENUM('assigned', 'in_progress', 'draft', 'submitted', 'under_review', 'approved', 'rejected') NOT NULL DEFAULT 'assigned',
  assigned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  submitted_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_task_assignments_task_user (task_id, user_id),
  UNIQUE KEY uq_task_assignments_id_task (id, task_id),
  UNIQUE KEY uq_task_assignments_identity (id, task_id, user_id),
  KEY idx_task_assignments_user_status (user_id, status),
  CONSTRAINT fk_assignments_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_assignments_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_assignments_assigned_by
    FOREIGN KEY (assigned_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS annotations (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  original_text LONGTEXT NOT NULL,
  selected_text TEXT NOT NULL,
  start_pos INT UNSIGNED NOT NULL,
  end_pos INT UNSIGNED NOT NULL,
  label VARCHAR(100) NOT NULL,
  language ENUM('am', 'om', 'en') NOT NULL,
  notes TEXT NULL,
  status ENUM('draft', 'submitted') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_annotations_assignment (assignment_id),
  KEY idx_annotations_assignment_context (assignment_id, task_id, user_id),
  KEY idx_annotations_task_user (task_id, user_id),
  CONSTRAINT fk_annotations_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_annotations_assignment
    FOREIGN KEY (assignment_id) REFERENCES task_assignments (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_annotations_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_annotations_assignment_context
    FOREIGN KEY (assignment_id, task_id, user_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sentiments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  original_text LONGTEXT NOT NULL,
  sentiment_label ENUM('Positive', 'Negative', 'Neutral') NOT NULL,
  explanation TEXT NOT NULL,
  confidence_level ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'High',
  status ENUM('draft', 'submitted') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sentiments_assignment (assignment_id),
  KEY idx_sentiments_assignment_context (assignment_id, task_id, user_id),
  KEY idx_sentiments_task_user (task_id, user_id),
  CONSTRAINT fk_sentiments_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_sentiments_assignment
    FOREIGN KEY (assignment_id) REFERENCES task_assignments (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_sentiments_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sentiments_assignment_context
    FOREIGN KEY (assignment_id, task_id, user_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS named_entities (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  entity_text VARCHAR(500) NOT NULL,
  entity_label ENUM('PERSON', 'LOCATION', 'ORGANIZATION', 'DATE', 'OTHER') NOT NULL,
  start_pos INT UNSIGNED NOT NULL,
  end_pos INT UNSIGNED NOT NULL,
  language ENUM('am', 'om', 'en') NOT NULL,
  status ENUM('draft', 'submitted') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ner_assignment (assignment_id),
  KEY idx_ner_assignment_context (assignment_id, task_id, user_id),
  KEY idx_ner_task_user (task_id, user_id),
  CONSTRAINT fk_ner_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_ner_assignment
    FOREIGN KEY (assignment_id) REFERENCES task_assignments (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_ner_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_ner_assignment_context
    FOREIGN KEY (assignment_id, task_id, user_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audio_files (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_id BIGINT UNSIGNED NOT NULL,
  original_filename VARCHAR(255) NOT NULL,
  stored_filename VARCHAR(255) NOT NULL,
  mime_type VARCHAR(100) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL,
  duration_seconds INT UNSIGNED NULL DEFAULT NULL,
  uploaded_by BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_audio_stored_filename (stored_filename),
  UNIQUE KEY uq_audio_files_id_task (id, task_id),
  KEY idx_audio_task (task_id),
  CONSTRAINT fk_audio_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_audio_uploaded_by
    FOREIGN KEY (uploaded_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS transcriptions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  audio_file_id BIGINT UNSIGNED NOT NULL,
  task_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NOT NULL,
  annotator_id BIGINT UNSIGNED NOT NULL,
  language ENUM('am', 'om', 'en') NOT NULL,
  transcribed_text LONGTEXT NOT NULL,
  speaker_id VARCHAR(120) NULL DEFAULT NULL,
  punctuation_verified TINYINT(1) NOT NULL DEFAULT 0,
  notes TEXT NULL,
  audio_quality_comments TEXT NULL,
  word_count INT UNSIGNED NOT NULL DEFAULT 0,
  char_count INT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('draft', 'submitted', 'under_review', 'approved', 'rejected') NOT NULL DEFAULT 'draft',
  submitted_at TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_transcriptions_assignment (assignment_id),
  KEY idx_transcriptions_assignment_context (assignment_id, task_id, annotator_id),
  KEY idx_transcriptions_audio_context (audio_file_id, task_id),
  KEY idx_transcriptions_task_annotator (task_id, annotator_id),
  CONSTRAINT fk_transcriptions_audio
    FOREIGN KEY (audio_file_id) REFERENCES audio_files (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transcriptions_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_transcriptions_assignment
    FOREIGN KEY (assignment_id) REFERENCES task_assignments (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_transcriptions_annotator
    FOREIGN KEY (annotator_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transcriptions_assignment_context
    FOREIGN KEY (assignment_id, task_id, annotator_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_transcriptions_audio_context
    FOREIGN KEY (audio_file_id, task_id)
    REFERENCES audio_files (id, task_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  task_id BIGINT UNSIGNED NOT NULL,
  assignment_id BIGINT UNSIGNED NOT NULL,
  reviewer_id BIGINT UNSIGNED NOT NULL,
  decision ENUM('approved', 'rejected') NOT NULL,
  feedback TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_reviews_assignment (assignment_id),
  KEY idx_reviews_assignment_task (assignment_id, task_id),
  KEY idx_reviews_reviewer (reviewer_id),
  CONSTRAINT fk_reviews_task
    FOREIGN KEY (task_id) REFERENCES tasks (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_reviews_assignment
    FOREIGN KEY (assignment_id) REFERENCES task_assignments (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_reviews_assignment_context
    FOREIGN KEY (assignment_id, task_id)
    REFERENCES task_assignments (id, task_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_reviews_reviewer
    FOREIGN KEY (reviewer_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
