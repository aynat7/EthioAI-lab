<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'text-annotation';
$pageTitle = 'Text Annotation';

$userId = (int) $currentUser['id'];
$assignmentId = (int) ($_GET['assignment_id'] ?? 0);
$assignment = $assignmentId > 0
    ? Task::findAssignmentForUser($assignmentId, $userId)
    : Task::findFirstAssignedForType($userId, 'text_annotation');

if ($assignment && $assignment['task_type'] !== 'text_annotation') {
    $assignment = null;
}

$annotations = $assignment ? Annotation::forAssignment((int) $assignment['assignment_id']) : [];
$isLocked = $assignment && in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <!-- Main Two-Column Content -->
    <main class="page-content flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-lg">
      <?php if (!$assignment): ?>
        <section class="bg-surface border border-outline rounded-lg p-2xl text-center flex flex-col items-center gap-md">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">text_fields</span></span>
          <h2 class="font-headline text-headline-md text-primary">No Text Annotation Task Assigned</h2>
          <p class="text-body-md text-on-surface-muted max-w-md">You currently do not have an active text annotation task assigned. Visit My Tasks to claim an available task.</p>
          <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Go to My Tasks</a>
        </section>
      <?php else: ?>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div>
            <div class="flex flex-wrap items-center gap-sm">
              <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded" data-design-text-token="mono-sm"><?= e($assignment['task_code']) ?></span>
              <span class="text-label-md text-on-surface-muted" data-design-text-token="label-md"><?= e(language_label($assignment['language'])) ?></span>
              <span id="text-task-status-badge" class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label"><?= e(status_label($assignment['assignment_status'])) ?></span>
            </div>
            <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg"><?= e($assignment['title']) ?></h2>
          </div>

          <?php if (!$isLocked): ?>
            <div class="flex items-center gap-sm">
              <button type="button" id="save-draft-btn" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft transition-colors duration-state-change">Save Draft</button>
              <button type="button" data-dialog-open="submit-dialog" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Submit Annotation</button>
            </div>
          <?php else: ?>
            <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-md hover:bg-primary-soft w-fit">Back to Queue</a>
          <?php endif; ?>
        </div>

        <div id="text-status-banner" hidden class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start" id="text-annotation-app"
             data-assignment-id="<?= e((string) $assignment['assignment_id']) ?>"
             data-api-url="<?= e(asset_url('api/annotations/annotations.php')) ?>"
             data-csrf="<?= e(csrf_token()) ?>"
             data-locked="<?= $isLocked ? '1' : '0' ?>">
          <!-- Left Section: Original Text & Language Information -->
          <section class="lg:col-span-6 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
            <div class="flex items-center justify-between pb-md border-b border-outline">
              <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Original Text</h3>
              <div class="flex items-center gap-sm">
                <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm" data-design-text-token="label-sm"><?= e(language_label($assignment['language'])) ?></span>
              </div>
            </div>

            <div class="bg-surface-subtle border border-outline rounded p-lg">
              <p id="source-text-box" class="text-body-lg text-on-surface leading-relaxed select-text whitespace-pre-wrap" data-design-text-token="body-lg"><?= e($assignment['source_text']) ?></p>
            </div>

            <?php if (!$isLocked): ?>
              <div class="flex flex-wrap items-center justify-between gap-sm pt-xs">
                <span id="selection-preview" class="text-label-sm text-on-surface-muted truncate max-w-xs">Highlight any span above to annotate</span>
                <button type="button" id="add-span-btn" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Add Selected Span</button>
              </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md pt-sm border-t border-outline">
              <div>
                <p class="text-label-sm text-on-surface-muted">Encoding</p>
                <p class="font-label text-label-md text-on-surface mt-xs">UTF-8 (Ge&#39;ez / Latin)</p>
              </div>
              <?php if (!empty($assignment['reference_text'])): ?>
                <div>
                  <p class="text-label-sm text-on-surface-muted">Reference Note</p>
                  <p class="text-body-md text-on-surface-muted mt-xs"><?= e($assignment['reference_text']) ?></p>
                </div>
              <?php endif; ?>
            </div>
          </section>

          <!-- Right Section: Annotation Workspace -->
          <section class="lg:col-span-6 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
            <div class="pb-md border-b border-outline">
              <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Annotation Workspace</h3>
              <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">Select a category, highlight text on the left, and click Add Selected Span.</p>
            </div>

            <div class="flex flex-col gap-sm">
              <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Annotation Categories</span>
              <div class="grid grid-cols-2 sm:grid-cols-3 gap-sm" id="category-buttons">
                <button type="button" data-cat="Institution" class="cat-btn px-3 py-2 rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md text-left">Institution</button>
                <button type="button" data-cat="Product / Service" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Product / Service</button>
                <button type="button" data-cat="Location" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Location</button>
                <button type="button" data-cat="Action / Event" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Action / Event</button>
                <button type="button" data-cat="Beneficiary" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Beneficiary</button>
                <button type="button" data-cat="Temporal" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Temporal</button>
              </div>
            </div>

            <label class="flex flex-col gap-xs">
              <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Annotator Notes (optional)</span>
              <textarea id="annotation-notes" rows="2" <?= $isLocked ? 'readonly' : '' ?> placeholder="Add context on dialect or span boundaries..." class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
            </label>

            <div class="flex flex-col gap-sm">
              <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Saved Annotations (<span id="annotation-count"><?= e((string) count($annotations)) ?></span>)</span>
              <div id="selected-spans-list" class="divide-y divide-outline border border-outline rounded bg-surface-subtle">
                <?php if ($annotations): ?>
                  <?php foreach ($annotations as $ann): ?>
                    <div class="p-3 flex items-start justify-between gap-sm" data-ann-id="<?= e((string) $ann['id']) ?>">
                      <div class="min-w-0">
                        <p class="text-body-md font-medium text-on-surface break-words"><?= e($ann['selected_text']) ?></p>
                        <p class="text-label-sm text-on-surface-muted">Category: <strong class="text-primary"><?= e($ann['label']) ?></strong> • Pos <?= e((string) $ann['start_pos']) ?>–<?= e((string) $ann['end_pos']) ?></p>
                        <?php if (!empty($ann['notes'])): ?><p class="text-label-sm text-on-surface-muted mt-xs"><?= e($ann['notes']) ?></p><?php endif; ?>
                      </div>
                      <?php if (!$isLocked && $ann['status'] === 'draft'): ?>
                        <div class="flex items-center gap-xs shrink-0">
                          <button type="button" class="edit-ann-btn px-2 py-1 rounded border border-outline-strong bg-surface text-primary text-label-sm font-label hover:bg-primary-soft" data-id="<?= e((string) $ann['id']) ?>" data-label="<?= e($ann['label']) ?>">Edit</button>
                          <button type="button" class="del-ann-btn px-2 py-1 rounded border border-outline-strong bg-surface text-on-surface-muted text-label-sm font-label hover:bg-primary-soft hover:text-primary" data-id="<?= e((string) $ann['id']) ?>">Delete</button>
                        </div>
                      <?php else: ?>
                        <span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label shrink-0"><?= e(ucfirst($ann['status'])) ?></span>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <p class="p-3 text-body-md text-on-surface-muted">No annotations saved yet. Highlight text on the left and click Add Selected Span.</p>
                <?php endif; ?>
              </div>
            </div>
          </section>
        </div>
      <?php endif; ?>
    </main>

  <?php if ($assignment && !$isLocked): ?>
  <!-- Submit Confirmation Dialog -->
  <dialog id="submit-dialog" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" class="dialog-panel rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface">Submit Text Annotation?</h2>
      <button type="button" data-dialog-close aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft hover:text-primary"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Task <?= e($assignment['task_code']) ?> will be locked and sent to Quality Review.</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
      <button type="button" data-dialog-close class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Cancel</button>
      <button type="button" id="confirm-submit-btn" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Confirm Submit</button>
    </footer>
  </dialog>
  <?php endif; ?>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
