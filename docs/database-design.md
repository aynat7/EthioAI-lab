# Database Design

## Assignment integrity

`task_assignments` is the source of truth for each annotator's status. The
`tasks.status` value is derived from all assignments: it is `available` when a
task has no assignments, `approved` only when all assignments are approved,
otherwise it reflects the highest-priority active state (`under_review`,
`submitted`, `rejected`, `in_progress`, or `draft`), falling back to `assigned`.

Annotation, sentiment, entity, transcription, and review rows use composite
foreign keys to ensure their task and annotator match the referenced
assignment. Transcriptions also enforce that their audio file belongs to the
same task.

## Applying the integrity migration

Fresh installations should import `database/ethioai_lab.sql`, which includes
the current constraints. For an existing database created with the earlier
schema, back it up and run
`database/migrations/003_enforce_assignment_integrity.sql` once. The migration
will fail if existing result rows disagree with their assignment or task.
Restore the backup, correct those rows, then rerun the migration. Do not run
this migration after importing the updated full schema.
