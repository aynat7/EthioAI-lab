<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'sentiment-analysis';
$pageTitle = 'Sentiment Analysis';

$userId = (int) $currentUser['id'];
$assignmentId = (int) ($_GET['assignment_id'] ?? 0);
$assignment = $assignmentId > 0
    ? Task::findAssignmentForUser($assignmentId, $userId)
    : Task::findFirstAssignedForType($userId, 'sentiment_analysis');

if ($assignment && $assignment['task_type'] !== 'sentiment_analysis') {
    $assignment = null;
}

$existing = $assignment ? Sentiment::forAssignment((int) $assignment['assignment_id']) : null;
$isLocked = $assignment && in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);
$selectedLabel = $existing['sentiment_label'] ?? 'Positive';
$selectedConf = $existing['confidence_level'] ?? 'High';
$explanation = $existing['explanation'] ?? '';

$sentimentSuccess = flash('sentiment_success');
$sentimentError = flash('sentiment_error');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-4xl w-full mx-auto flex flex-col gap-lg">
      <?php if ($sentimentSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($sentimentSuccess) ?></div>
      <?php endif; ?>
      <?php if ($sentimentError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($sentimentError) ?></div>
      <?php endif; ?>

      <?php if (!$assignment): ?>
        <section class="bg-surface border border-outline rounded-lg p-2xl text-center flex flex-col items-center gap-md">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">sentiment_satisfied</span></span>
          <h2 class="font-headline text-headline-md text-primary">No Sentiment Analysis Task Assigned</h2>
          <p class="text-body-md text-on-surface-muted max-w-md">You currently do not have an active sentiment classification task assigned. Check My Tasks to claim an available task.</p>
          <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Go to My Tasks</a>
        </section>
      <?php else: ?>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
          <div>
            <div class="flex flex-wrap items-center gap-sm">
              <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded"><?= e($assignment['task_code']) ?></span>
              <span class="px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label"><?= e(language_label($assignment['language'])) ?></span>
              <span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label"><?= e(status_label($assignment['assignment_status'])) ?></span>
            </div>
            <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg"><?= e($assignment['title']) ?></h2>
          </div>
          <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-md hover:bg-primary-soft w-fit">Back to Queue</a>
        </div>

        <!-- Original Text -->
        <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm">
          <span class="font-label text-label-md text-on-surface-muted">Original Text</span>
          <p class="text-body-lg text-on-surface leading-relaxed"><?= nl2br(e($assignment['source_text'])) ?></p>
          <?php if (!empty($assignment['reference_text'])): ?>
            <p class="text-body-md text-on-surface-muted pt-sm border-t border-outline">Reference: <?= e($assignment['reference_text']) ?></p>
          <?php endif; ?>
        </section>

        <!-- Classification & Confidence Form -->
        <form id="sentiment-form" action="<?= e(url('sentiment-analysis')) ?>" method="post" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
          <?= csrf_field() ?>
          <input type="hidden" name="assignment_id" value="<?= e((string) $assignment['assignment_id']) ?>">
          <input type="hidden" id="sentiment-label-input" name="sentiment_label" value="<?= e($selectedLabel) ?>">
          <input type="hidden" id="sentiment-conf-input" name="confidence_level" value="<?= e($selectedConf) ?>">

          <div class="flex flex-col gap-sm">
            <span class="font-label text-label-md text-on-surface">Sentiment Classification</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-md" id="sentiment-options">
              <?php
                $sentMeta = [
                    'Positive' => 'sentiment_satisfied',
                    'Neutral' => 'sentiment_neutral',
                    'Negative' => 'sentiment_dissatisfied',
                ];
              ?>
              <?php foreach ($sentMeta as $label => $icon): $active = $selectedLabel === $label; ?>
                <button type="button" data-val="<?= e($label) ?>" <?= $isLocked ? 'disabled' : '' ?> class="sent-btn p-md rounded-lg <?= $active ? 'border-2 border-primary bg-primary-soft text-primary' : 'border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft' ?> flex items-center justify-between font-label text-label-lg">
                  <span class="flex items-center gap-sm"><span class="material-symbols-outlined text-[20px]"><?= e($icon) ?></span><?= e($label) ?></span>
                  <?php if ($active): ?><span class="material-symbols-outlined text-[20px] sent-check">check_circle</span><?php endif; ?>
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="flex flex-col gap-sm">
            <span class="font-label text-label-md text-on-surface">Confidence Level</span>
            <div class="flex flex-wrap gap-sm" id="confidence-options">
              <?php
                $confLabels = [
                    'Low' => 'Low (50–70%)',
                    'Medium' => 'Medium (71–89%)',
                    'High' => 'High (90–100%)',
                ];
              ?>
              <?php foreach ($confLabels as $val => $text): $active = $selectedConf === $val; ?>
                <button type="button" data-conf="<?= e($val) ?>" <?= $isLocked ? 'disabled' : '' ?> class="conf-btn px-md py-sm rounded <?= $active ? 'border-2 border-primary bg-primary-soft text-primary' : 'border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft' ?> font-label text-label-md"><?= e($text) ?></button>
              <?php endforeach; ?>
            </div>
          </div>

          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Explanation</span>
            <textarea id="sentiment-explanation" name="explanation" rows="3" <?= $isLocked ? 'readonly' : '' ?> placeholder="Briefly explain the linguistic cues supporting your classification..." class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"><?= e($explanation) ?></textarea>
          </label>

          <?php if (!$isLocked): ?>
            <div class="flex flex-wrap items-center justify-end gap-sm pt-md border-t border-outline">
              <button type="submit" name="submit_mode" value="draft" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Save Draft</button>
              <button type="submit" name="submit_mode" value="submit" class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Submit Classification</button>
            </div>
          <?php else: ?>
            <div class="feature-notice">This classification has been submitted (<?= e(status_label($assignment['assignment_status'])) ?>) and is locked from further editing.</div>
          <?php endif; ?>
        </form>
      <?php endif; ?>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
