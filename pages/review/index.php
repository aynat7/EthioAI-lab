<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
require_role(['admin', 'reviewer'], $currentUser);
$pageKey = 'quality-review';
$pageTitle = 'Quality Review';

$queue = [];
try {
    $queue = Review::pendingQueue();
} catch (Throwable $e) {
    error_log('[EthioAI Lab] Review queue load error: ' . $e->getMessage());
}

$requestedAssignmentId = (int) ($_GET['assignment_id'] ?? 0);
$activeItem = null;
if ($queue) {
    foreach ($queue as $qItem) {
        if ((int) $qItem['assignment_id'] === $requestedAssignmentId) {
            $activeItem = $qItem;
            break;
        }
    }
    if (!$activeItem) {
        $activeItem = $queue[0];
    }
}

$activeAnnotations = [];
$activeSentiment = null;
$activeEntities = [];
$activeAudio = null;
$activeTranscription = null;

if ($activeItem) {
    $aid = (int) $activeItem['assignment_id'];
    $tid = (int) $activeItem['task_id'];
    $type = (string) $activeItem['task_type'];
    if ($type === 'text_annotation') {
        $activeAnnotations = Annotation::forAssignment($aid);
    } elseif ($type === 'sentiment_analysis') {
        $activeSentiment = Sentiment::forAssignment($aid);
    } elseif ($type === 'named_entity') {
        $activeEntities = Entity::forAssignment($aid);
    } elseif ($type === 'audio_transcription') {
        $activeAudio = Transcription::findAudioForTask($tid);
        $activeTranscription = Transcription::forAssignment($aid);
    }
}

$reviewSuccess = flash('review_success');
$reviewError = flash('review_error');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-6xl w-full mx-auto flex flex-col gap-lg">
      <?php if ($reviewSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($reviewSuccess) ?></div>
      <?php endif; ?>
      <?php if ($reviewError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($reviewError) ?></div>
      <?php endif; ?>

      <?php if (!$activeItem): ?>
        <section class="bg-surface border border-outline rounded-lg p-2xl text-center flex flex-col items-center gap-md">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">fact_check</span></span>
          <h2 class="font-headline text-headline-md text-primary">Review Queue Is Clear</h2>
          <p class="text-body-md text-on-surface-muted max-w-md">There are no submitted annotations or transcriptions waiting for quality review right now.</p>
          <a href="<?= e(url('dashboard')) ?>" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Return to Overview</a>
        </section>
      <?php else: ?>
        <?php if (count($queue) > 1): ?>
          <section class="bg-surface border border-outline rounded-lg p-md flex flex-wrap items-center justify-between gap-sm">
            <span class="font-label text-label-md text-on-surface">Pending Queue (<?= e((string) count($queue)) ?>)</span>
            <div class="flex flex-wrap gap-xs">
              <?php foreach ($queue as $qItem): $isCurrent = (int) $qItem['assignment_id'] === (int) $activeItem['assignment_id']; ?>
                <a href="<?= e(url('quality-review', ['assignment_id' => (int) $qItem['assignment_id']])) ?>" class="px-3 py-1 rounded <?= $isCurrent ? 'bg-primary text-on-primary' : 'border border-outline-strong bg-surface text-primary hover:bg-primary-soft' ?> font-mono text-mono-sm">
                  <?= e($qItem['task_code']) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>

        <!-- Submitted Task Info -->
        <section class="bg-surface border border-outline rounded-lg p-lg flex flex-wrap items-center justify-between gap-md">
          <div class="flex flex-col gap-xs">
            <div class="flex flex-wrap items-center gap-sm">
              <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded"><?= e($activeItem['task_code']) ?></span>
              <span class="px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label"><?= e(language_label($activeItem['language'])) ?> • <?= e(TASK_TYPES[$activeItem['task_type']] ?? $activeItem['task_type']) ?></span>
            </div>
            <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg"><?= e($activeItem['title']) ?></h2>
          </div>

          <div class="grid grid-cols-2 gap-lg text-label-md">
            <div><span class="text-on-surface-muted block text-label-sm">Annotator</span><span class="font-medium text-on-surface"><?= e($activeItem['annotator_name']) ?></span></div>
            <div><span class="text-on-surface-muted block text-label-sm">Submitted</span><span class="font-medium text-on-surface tabular-nums"><?= $activeItem['submitted_at'] ? e(date('M j, Y H:i', strtotime($activeItem['submitted_at']))) : '—' ?></span></div>
          </div>
        </section>

        <!-- Original Content vs Annotator Result -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg items-stretch">
          <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <h3 class="font-headline text-headline-md text-on-surface pb-sm border-b border-outline">Original Content</h3>
            <?php if ($activeItem['task_type'] === 'audio_transcription' && $activeAudio): ?>
              <p class="text-label-md text-on-surface-muted"><?= e($activeAudio['original_filename']) ?></p>
              <audio controls preload="metadata" class="w-full mt-sm" src="<?= e(url('audio-stream', ['id' => (int) $activeAudio['id']])) ?>"></audio>
            <?php else: ?>
              <p class="text-body-lg text-on-surface leading-relaxed whitespace-pre-wrap"><?= e($activeItem['source_text']) ?></p>
              <?php if (!empty($activeItem['reference_text'])): ?>
                <p class="text-body-md text-on-surface-muted pt-sm border-t border-outline">Reference: <?= e($activeItem['reference_text']) ?></p>
              <?php endif; ?>
            <?php endif; ?>
          </section>

          <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <h3 class="font-headline text-headline-md text-on-surface pb-sm border-b border-outline">Annotator&#39;s Result</h3>
            <?php if ($activeItem['task_type'] === 'sentiment_analysis' && $activeSentiment): ?>
              <div class="flex items-center gap-sm">
                <span class="text-label-md text-on-surface-muted">Classification:</span>
                <span class="px-3 py-1 rounded bg-primary text-on-primary font-label text-label-md"><?= e($activeSentiment['sentiment_label']) ?></span>
                <span class="text-label-sm text-on-surface-muted">Confidence: <?= e($activeSentiment['confidence_level']) ?></span>
              </div>
              <div class="p-md rounded bg-surface-subtle border border-outline mt-xs">
                <span class="text-label-sm text-on-surface-muted block mb-xs">Annotator Rationale</span>
                <p class="text-body-md text-on-surface"><?= e($activeSentiment['explanation']) ?></p>
              </div>
            <?php elseif ($activeItem['task_type'] === 'text_annotation'): ?>
              <ul class="divide-y divide-outline border border-outline rounded bg-surface-subtle">
                <?php foreach ($activeAnnotations as $ann): ?>
                  <li class="p-3 flex items-start justify-between gap-sm">
                    <div>
                      <p class="text-body-md font-medium text-on-surface"><?= e($ann['selected_text']) ?></p>
                      <p class="text-label-sm text-on-surface-muted">Pos <?= e((string) $ann['start_pos']) ?>–<?= e((string) $ann['end_pos']) ?></p>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label"><?= e($ann['label']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php elseif ($activeItem['task_type'] === 'named_entity'): ?>
              <ul class="divide-y divide-outline border border-outline rounded bg-surface-subtle">
                <?php foreach ($activeEntities as $ent): ?>
                  <li class="p-3 flex items-center justify-between gap-sm">
                    <span class="text-body-md font-medium text-on-surface"><?= e($ent['entity_text']) ?> <span class="text-label-sm text-on-surface-muted">(<?= e((string) $ent['start_pos']) ?>–<?= e((string) $ent['end_pos']) ?>)</span></span>
                    <span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label"><?= e($ent['entity_label']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php elseif ($activeItem['task_type'] === 'audio_transcription' && $activeTranscription): ?>
              <div class="p-md rounded bg-surface-subtle border border-outline">
                <p class="text-body-md text-on-surface whitespace-pre-wrap leading-relaxed"><?= e($activeTranscription['transcribed_text']) ?></p>
              </div>
              <div class="text-label-sm text-on-surface-muted flex flex-wrap gap-md">
                <span>Words: <?= e((string) $activeTranscription['word_count']) ?></span>
                <span>Chars: <?= e((string) $activeTranscription['char_count']) ?></span>
                <?php if (!empty($activeTranscription['speaker_id'])): ?><span>Speaker: <?= e($activeTranscription['speaker_id']) ?></span><?php endif; ?>
              </div>
            <?php else: ?>
              <p class="text-body-md text-on-surface-muted">No submission details recorded.</p>
            <?php endif; ?>
          </section>
        </div>

        <!-- Review Decision -->
        <form action="<?= e(url('quality-review')) ?>" method="post" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
          <?= csrf_field() ?>
          <input type="hidden" name="assignment_id" value="<?= e((string) $activeItem['assignment_id']) ?>">
          <h3 class="font-headline text-headline-md text-on-surface">Review Decision</h3>

          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Reviewer Feedback</span>
            <textarea id="qa-feedback" name="feedback" rows="3" placeholder="Provide feedback for the annotator (required if requesting correction)..." class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
          </label>

          <div class="flex flex-wrap items-center justify-end gap-sm pt-md border-t border-outline">
            <button type="submit" name="decision" value="rejected" class="px-lg py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Request Correction</button>
            <button type="submit" name="decision" value="approved" class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Approve Submission</button>
          </div>
        </form>
      <?php endif; ?>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
