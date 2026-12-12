-- Add assignment-context constraints to the original schema exactly once.
-- Back up the database first; existing mismatched rows cause an ALTER to fail.
-- After a failed run, restore the backup, correct the mismatches, and rerun.

USE ethioai_lab;

ALTER TABLE task_assignments
  ADD UNIQUE KEY uq_task_assignments_id_task (id, task_id),
  ADD UNIQUE KEY uq_task_assignments_identity (id, task_id, user_id);

ALTER TABLE audio_files
  ADD UNIQUE KEY uq_audio_files_id_task (id, task_id);

ALTER TABLE annotations
  ADD KEY idx_annotations_assignment_context (assignment_id, task_id, user_id),
  ADD CONSTRAINT fk_annotations_assignment_context
    FOREIGN KEY (assignment_id, task_id, user_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE sentiments
  ADD KEY idx_sentiments_assignment_context (assignment_id, task_id, user_id),
  ADD CONSTRAINT fk_sentiments_assignment_context
    FOREIGN KEY (assignment_id, task_id, user_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE named_entities
  ADD KEY idx_ner_assignment_context (assignment_id, task_id, user_id),
  ADD CONSTRAINT fk_ner_assignment_context
    FOREIGN KEY (assignment_id, task_id, user_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE;

ALTER TABLE transcriptions
  ADD KEY idx_transcriptions_assignment_context (assignment_id, task_id, annotator_id),
  ADD KEY idx_transcriptions_audio_context (audio_file_id, task_id),
  ADD CONSTRAINT fk_transcriptions_assignment_context
    FOREIGN KEY (assignment_id, task_id, annotator_id)
    REFERENCES task_assignments (id, task_id, user_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  ADD CONSTRAINT fk_transcriptions_audio_context
    FOREIGN KEY (audio_file_id, task_id)
    REFERENCES audio_files (id, task_id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

ALTER TABLE reviews
  ADD KEY idx_reviews_assignment_task (assignment_id, task_id),
  ADD CONSTRAINT fk_reviews_assignment_context
    FOREIGN KEY (assignment_id, task_id)
    REFERENCES task_assignments (id, task_id)
    ON UPDATE CASCADE ON DELETE CASCADE;

UPDATE tasks t
LEFT JOIN (
  SELECT task_id,
         COUNT(*) AS assignment_count,
         SUM(status = 'approved') AS approved_count,
         SUM(status = 'under_review') AS under_review_count,
         SUM(status = 'submitted') AS submitted_count,
         SUM(status = 'in_progress') AS in_progress_count,
         SUM(status = 'draft') AS draft_count,
         SUM(status = 'rejected') AS rejected_count
  FROM task_assignments
  GROUP BY task_id
) assignment_status ON assignment_status.task_id = t.id
SET t.status = CASE
  WHEN assignment_status.assignment_count IS NULL THEN 'available'
  WHEN assignment_status.approved_count = assignment_status.assignment_count THEN 'approved'
  WHEN assignment_status.under_review_count > 0 THEN 'under_review'
  WHEN assignment_status.submitted_count > 0 THEN 'submitted'
  WHEN assignment_status.rejected_count > 0 THEN 'rejected'
  WHEN assignment_status.in_progress_count > 0 THEN 'in_progress'
  WHEN assignment_status.draft_count > 0 THEN 'draft'
  ELSE 'assigned'
END;
