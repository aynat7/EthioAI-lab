<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'audio-transcription';
$pageTitle = 'Audio Transcription';

$userId = (int) $currentUser['id'];
$assignmentId = (int) ($_GET['assignment_id'] ?? 0);
$assignment = $assignmentId > 0
    ? Task::findAssignmentForUser($assignmentId, $userId)
    : Task::findFirstAssignedForType($userId, 'audio_transcription');

if ($assignment && $assignment['task_type'] !== 'audio_transcription') {
    $assignment = null;
}

$audio = $assignment ? Transcription::findAudioForTask((int) $assignment['task_id']) : null;
$transcript = $assignment ? Transcription::forAssignment((int) $assignment['assignment_id']) : null;
$isLocked = $assignment && in_array($assignment['assignment_status'], ['submitted', 'under_review', 'approved'], true);

$selectedLang = $transcript['language'] ?? ($assignment['language'] ?? 'am');
$transcribedText = $transcript['transcribed_text'] ?? '';
$speakerId = $transcript['speaker_id'] ?? '';
$punctuationVerified = !empty($transcript['punctuation_verified']);
$notes = $transcript['notes'] ?? '';
$qualityComments = $transcript['audio_quality_comments'] ?? '';

$initialWords = $transcribedText === '' ? 0 : count(preg_split('/\s+/u', trim($transcribedText), -1, PREG_SPLIT_NO_EMPTY) ?: []);
$initialChars = mb_strlen($transcribedText, 'UTF-8');

$transcriptionSuccess = flash('transcription_success');
$transcriptionError = flash('transcription_error');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-6xl w-full mx-auto flex flex-col gap-lg">
      <?php if ($transcriptionSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($transcriptionSuccess) ?></div>
      <?php endif; ?>
      <?php if ($transcriptionError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($transcriptionError) ?></div>
      <?php endif; ?>

      <?php if (!$assignment): ?>
        <section class="bg-surface border border-outline rounded-lg p-2xl text-center flex flex-col items-center gap-md">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center"><span class="material-symbols-outlined text-[24px]">graphic_eq</span></span>
          <h2 class="font-headline text-headline-md text-primary">No Audio Transcription Task Assigned</h2>
          <p class="text-body-md text-on-surface-muted max-w-md">You currently do not have an active audio transcription task assigned. Visit My Tasks to claim an available task.</p>
          <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Go to My Tasks</a>
        </section>
      <?php else: ?>
        <form id="transcription-form" action="<?= e(url('audio-transcription')) ?>" method="post" class="flex flex-col gap-lg">
          <?= csrf_field() ?>
          <input type="hidden" name="assignment_id" value="<?= e((string) $assignment['assignment_id']) ?>">

          <!-- Header & Actions -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
            <div>
              <div class="flex flex-wrap items-center gap-sm">
                <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded"><?= e($assignment['task_code']) ?></span>
                <?php if ($audio): ?>
                  <span class="text-label-md text-on-surface-muted"><?= e($audio['original_filename']) ?> • <?= e(number_format(((int) $audio['file_size']) / 1024, 1)) ?> KB</span>
                <?php endif; ?>
                <span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label"><?= e(status_label($assignment['assignment_status'])) ?></span>
              </div>
              <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg"><?= e($assignment['title']) ?></h2>
            </div>

            <?php if (!$isLocked && $audio): ?>
              <div class="flex items-center gap-sm">
                <button type="submit" name="submit_mode" value="draft" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Save Draft</button>
                <button type="button" data-dialog-open="audio-submit-dialog" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Submit Transcription</button>
              </div>
            <?php else: ?>
              <a href="<?= e(url('tasks')) ?>" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-md hover:bg-primary-soft w-fit">Back to Queue</a>
            <?php endif; ?>
          </div>

          <!-- Large Audio Player Card -->
          <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
            <?php if ($audio): ?>
              <audio id="audio-element" preload="metadata" src="<?= e(url('audio-stream', ['id' => (int) $audio['id']])) ?>"></audio>
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md pb-md border-b border-outline">
                <div class="flex items-center gap-sm">
                  <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">audio_file</span>
                  <div>
                    <p class="font-headline text-headline-sm text-on-surface"><?= e($audio['original_filename']) ?></p>
                    <p class="text-label-md text-on-surface-muted"><?= e($assignment['instructions'] ?: 'Listen carefully and transcribe verbatim.') ?></p>
                  </div>
                </div>

                <label class="flex items-center gap-sm">
                  <span class="font-label text-label-md text-on-surface-muted">Language:</span>
                  <select name="language" <?= $isLocked ? 'disabled' : '' ?> class="px-3 py-1.5 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="am" <?= $selectedLang === 'am' ? 'selected' : '' ?>>Amharic (አማርኛ)</option>
                    <option value="om" <?= $selectedLang === 'om' ? 'selected' : '' ?>>Afaan Oromo</option>
                    <option value="en" <?= $selectedLang === 'en' ? 'selected' : '' ?>>English</option>
                  </select>
                </label>
              </div>

              <!-- Progress Bar -->
              <div class="bg-surface-subtle border border-outline rounded p-md flex flex-col gap-sm">
                <input id="audio-scrubber" type="range" min="0" max="100" step="0.1" value="0" aria-label="Audio playback position" class="w-full accent-primary cursor-pointer">
                <div class="flex items-center justify-between text-mono-sm font-mono text-on-surface-muted tabular-nums">
                  <span id="current-time">00:00</span>
                  <span id="total-duration">00:00</span>
                </div>
              </div>

              <!-- Transport, Volume & Speed Controls -->
              <div class="flex flex-wrap items-center justify-between gap-md">
                <div class="flex flex-wrap items-center gap-sm">
                  <button type="button" id="rewind-btn" aria-label="Rewind 10 seconds" class="inline-flex items-center gap-xs px-3 py-2 rounded border border-outline-strong bg-surface text-primary hover:bg-primary-soft font-label text-label-md">
                    <span class="material-symbols-outlined text-[20px]">replay_10</span>
                    <span>-10s</span>
                  </button>
                  <button type="button" id="play-pause-btn" class="inline-flex items-center gap-sm px-lg py-2 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">
                    <span id="play-icon" class="material-symbols-outlined text-[22px]">play_arrow</span>
                    <span id="play-label">Play</span>
                  </button>
                  <button type="button" id="forward-btn" aria-label="Forward 10 seconds" class="inline-flex items-center gap-xs px-3 py-2 rounded border border-outline-strong bg-surface text-primary hover:bg-primary-soft font-label text-label-md">
                    <span>+10s</span>
                    <span class="material-symbols-outlined text-[20px]">forward_10</span>
                  </button>
                  <label class="inline-flex items-center gap-xs ml-sm text-label-md text-on-surface-muted">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">volume_up</span>
                    <input id="audio-volume" type="range" min="0" max="1" step="0.05" value="1" aria-label="Volume" class="w-20 accent-primary cursor-pointer">
                  </label>
                </div>

                <div class="flex flex-wrap items-center gap-xs">
                  <span class="font-label text-label-md text-on-surface-muted mr-xs">Speed:</span>
                  <?php foreach (['0.5', '0.75', '1.0', '1.25', '1.5', '2.0'] as $spd): ?>
                    <button type="button" data-speed="<?= e($spd) ?>" class="speed-btn px-2.5 py-1 rounded <?= $spd === '1.0' ? 'border-2 border-primary bg-primary-soft text-primary font-semibold' : 'border border-outline-strong text-on-surface hover:bg-primary-soft' ?> font-mono text-mono-sm"><?= e($spd) ?>x</button>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php else: ?>
              <div class="feature-notice">No audio file has been uploaded for this task yet. Contact an administrator.</div>
            <?php endif; ?>
          </section>

          <!-- Large Transcription Editor -->
          <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
            <div class="flex flex-wrap items-center justify-between gap-sm">
              <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Transcription Editor</h3>
              <div class="flex items-center gap-md text-label-md text-on-surface-muted tabular-nums">
                <span id="word-count"><?= e((string) $initialWords) ?> <?= $initialWords === 1 ? 'word' : 'words' ?></span>
                <span id="char-count"><?= e((string) $initialChars) ?> chars</span>
              </div>
            </div>

            <textarea id="transcription-editor" name="transcribed_text" rows="8" <?= $isLocked ? 'readonly' : '' ?> placeholder="Listen to the audio and type the manual transcription here..." class="w-full p-md rounded border border-outline-strong bg-surface text-body-lg leading-relaxed focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"><?= e($transcribedText) ?></textarea>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md pt-sm border-t border-outline">
              <label class="flex flex-col gap-xs">
                <span class="font-label text-label-md text-on-surface">Speaker Identification (optional)</span>
                <input type="text" name="speaker_id" value="<?= e($speakerId) ?>" <?= $isLocked ? 'readonly' : '' ?> placeholder="e.g., Speaker 1 (Host), Speaker 2" class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
              </label>

              <label class="flex items-center gap-sm pt-md cursor-pointer">
                <input type="checkbox" name="punctuation_verified" value="1" <?= $punctuationVerified ? 'checked' : '' ?> <?= $isLocked ? 'disabled' : '' ?> class="rounded border-outline-strong text-primary focus:ring-primary">
                <span class="text-body-md text-on-surface">Punctuation &amp; sentence boundaries verified</span>
              </label>

              <label class="flex flex-col gap-xs">
                <span class="font-label text-label-md text-on-surface">Transcription Notes (optional)</span>
                <textarea name="notes" rows="2" <?= $isLocked ? 'readonly' : '' ?> placeholder="Dialect notes, proper nouns, or unclear segments..." class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"><?= e($notes) ?></textarea>
              </label>

              <label class="flex flex-col gap-xs">
                <span class="font-label text-label-md text-on-surface">Audio Quality Comments (optional)</span>
                <textarea name="audio_quality_comments" rows="2" <?= $isLocked ? 'readonly' : '' ?> placeholder="Background noise, clipping, or overlapping speech..." class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"><?= e($qualityComments) ?></textarea>
              </label>
            </div>
          </section>

          <?php if ($isLocked): ?>
            <div class="feature-notice">This transcription has been submitted (<?= e(status_label($assignment['assignment_status'])) ?>) and is locked from further editing.</div>
          <?php endif; ?>

          <!-- Submit Confirmation Dialog -->
          <?php if (!$isLocked && $audio): ?>
          <dialog id="audio-submit-dialog" class="dialog-panel rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
            <header class="px-lg py-md border-b border-outline flex items-center justify-between">
              <h2 class="font-headline text-headline-sm text-on-surface">Submit Transcription?</h2>
              <button type="button" data-dialog-close aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button>
            </header>
            <div class="p-lg"><p class="text-body-md text-on-surface-muted">Confirm that your transcription for <?= e($assignment['task_code']) ?> is complete before sending to Quality Review.</p></div>
            <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
              <button type="button" data-dialog-close class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button>
              <button type="submit" name="submit_mode" value="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg">Confirm Submit</button>
            </footer>
          </dialog>
          <?php endif; ?>
        </form>
      <?php endif; ?>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
