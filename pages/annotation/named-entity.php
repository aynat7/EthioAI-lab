<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'named-entity';
$pageTitle = 'Named Entity Recognition';

$userId = (int) $currentUser['id'];
$assignmentId = (int) ($_GET['assignment_id'] ?? 0);
$assignment = $assignmentId > 0
    ? Task::findAssignmentForUser($assignmentId, $userId)
    : Task::findFirstAssignedForType($userId, 'named_entity');

if ($assignment && $assignment['task_type'] !== 'named_entity') {
    $assignment = null;
}

$entities = $assignment ? Entity::forAssignment((int) $assignment['assignment_id']) : [];
$isLocked = $assignment && in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-6xl w-full mx-auto flex flex-col gap-lg">
      <?php if (!$assignment): ?>
        <section class="bg-surface border border-outline rounded-lg p-2xl text-center flex flex-col items-center gap-md">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">label</span></span>
          <h2 class="font-headline text-headline-md text-primary">No Named Entity Task Assigned</h2>
          <p class="text-body-md text-on-surface-muted max-w-md">You currently do not have an active NER task assigned. Visit My Tasks to claim an available task.</p>
          <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Go to My Tasks</a>
        </section>
      <?php else: ?>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div>
            <div class="flex flex-wrap items-center gap-sm">
              <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded"><?= e($assignment['task_code']) ?></span>
              <span class="text-label-md text-on-surface-muted"><?= e(language_label($assignment['language'])) ?> • NER Corpus</span>
              <span id="ner-status-badge" class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label"><?= e(status_label($assignment['assignment_status'])) ?></span>
            </div>
            <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg"><?= e($assignment['title']) ?></h2>
          </div>

          <?php if (!$isLocked): ?>
            <div class="flex items-center gap-sm">
              <button type="button" id="ner-draft-btn" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Save Draft</button>
              <button type="button" id="ner-submit-btn" class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Submit NER</button>
            </div>
          <?php else: ?>
            <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-md hover:bg-primary-soft w-fit">Back to Queue</a>
          <?php endif; ?>
        </div>

        <div id="ner-status" hidden class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"></div>

        <!-- Entity Category Toolbar -->
        <section class="bg-surface border border-outline rounded-lg p-md flex flex-wrap items-center justify-between gap-md">
          <div class="flex flex-wrap items-center gap-sm" id="entity-cats">
            <span class="font-label text-label-md text-on-surface-muted mr-xs">Entity Categories:</span>
            <button type="button" data-entity="PERSON" class="ner-cat-btn px-3 py-1.5 rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md">PERSON</button>
            <button type="button" data-entity="LOCATION" class="ner-cat-btn px-3 py-1.5 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md">LOCATION</button>
            <button type="button" data-entity="ORGANIZATION" class="ner-cat-btn px-3 py-1.5 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md">ORGANIZATION</button>
            <button type="button" data-entity="DATE" class="ner-cat-btn px-3 py-1.5 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md">DATE</button>
            <button type="button" data-entity="OTHER" class="ner-cat-btn px-3 py-1.5 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md">OTHER</button>
          </div>
          <?php if (!$isLocked): ?>
            <button type="button" id="ner-tag-btn" class="px-md py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Tag Selected Span</button>
          <?php endif; ?>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start" id="ner-app"
             data-assignment-id="<?= e((string) $assignment['assignment_id']) ?>"
             data-api-url="<?= e(asset_url('api/annotations/annotations.php')) ?>"
             data-csrf="<?= e(csrf_token()) ?>"
             data-locked="<?= $isLocked ? '1' : '0' ?>">
          <!-- Highlightable Text -->
          <section class="lg:col-span-7 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
            <h3 class="font-headline text-headline-md text-on-surface">Original Text</h3>
            <div class="bg-surface-subtle border border-outline rounded p-lg text-body-lg leading-loose">
              <p id="ner-source-text" class="select-text whitespace-pre-wrap text-on-surface"><?= e($assignment['source_text']) ?></p>
            </div>
            <p id="ner-selection-info" class="text-label-sm text-on-surface-muted">Highlight any text span above, choose a category, and click Tag Selected Span.</p>
          </section>

          <!-- Selected Entity Information -->
          <section class="lg:col-span-5 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
            <h3 class="font-headline text-headline-md text-on-surface">Tagged Entities (<span id="ner-count"><?= e((string) count($entities)) ?></span>)</h3>
            <ul id="ner-entities-list" class="divide-y divide-outline border border-outline rounded bg-surface-subtle">
              <?php if ($entities): ?>
                <?php foreach ($entities as $ent): ?>
                  <li class="px-3 py-2 flex items-center justify-between gap-sm text-body-md">
                    <div class="min-w-0">
                      <p class="font-medium text-on-surface break-words"><?= e($ent['entity_text']) ?></p>
                      <p class="text-label-sm text-on-surface-muted">Pos <?= e((string) $ent['start_pos']) ?>–<?= e((string) $ent['end_pos']) ?></p>
                    </div>
                    <div class="flex items-center gap-xs shrink-0">
                      <span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label"><?= e($ent['entity_label']) ?></span>
                      <?php if (!$isLocked && $ent['status'] === 'draft'): ?>
                        <button type="button" class="edit-ner-btn px-2 py-0.5 rounded border border-outline-strong bg-surface text-primary text-label-sm font-label" data-id="<?= e((string) $ent['id']) ?>" data-label="<?= e($ent['entity_label']) ?>">Edit</button>
                        <button type="button" class="del-ner-btn px-2 py-0.5 rounded border border-outline-strong bg-surface text-on-surface-muted text-label-sm font-label" data-id="<?= e((string) $ent['id']) ?>">Delete</button>
                      <?php endif; ?>
                    </div>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <li class="px-3 py-4 text-body-md text-on-surface-muted">No entities tagged yet.</li>
              <?php endif; ?>
            </ul>
          </section>
        </div>
      <?php endif; ?>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
