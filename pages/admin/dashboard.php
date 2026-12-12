<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
require_admin($currentUser);
$pageKey = 'admin';
$pageTitle = 'Admin Dashboard';

$users = [];
$tasks = [];
$taskCounts = ['total_tasks' => 0, 'completed_tasks' => 0, 'pending_reviews' => 0];
$totalUsers = 0;
$activeAnnotators = 0;
try {
    $users = User::all();
    $totalUsers = count($users);
    foreach ($users as $u) {
        if (($u['status'] ?? '') === 'active' && ($u['role'] ?? '') === 'annotator') {
            $activeAnnotators++;
        }
    }
    $tasks = Task::allWithDetails();
    $taskCounts = Task::adminCounts();
} catch (Throwable $e) {
    error_log('[EthioAI Lab] Admin dashboard load error: ' . $e->getMessage());
}

$adminSuccess = flash('admin_success');
$adminError = flash('admin_error');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-xl">
      <?php if ($adminSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($adminSuccess) ?></div>
      <?php endif; ?>
      <?php if ($adminError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($adminError) ?></div>
      <?php endif; ?>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Platform Operations</h2>
          <p class="text-body-md text-on-surface-muted mt-xs">Create annotation or audio transcription tasks, assign annotators, and monitor platform operations.</p>
        </div>
        <div class="flex flex-wrap items-center gap-sm">
          <button type="button" data-dialog-open="create-task-dialog" class="inline-flex items-center gap-sm px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Create Task</span>
          </button>
          <button type="button" data-dialog-open="assign-dialog" class="inline-flex items-center gap-sm px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Assign Task</span>
          </button>
        </div>
      </div>

      <!-- 5 Live Admin KPIs -->
      <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-md items-stretch">
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Total Users</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums"><?= e((string) $totalUsers) ?></p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Active Annotators</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums"><?= e((string) $activeAnnotators) ?></p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Total Tasks</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums"><?= e((string) $taskCounts['total_tasks']) ?></p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Approved Tasks</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums"><?= e((string) $taskCounts['completed_tasks']) ?></p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Pending Reviews</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums"><?= e((string) $taskCounts['pending_reviews']) ?></p>
        </article>
      </section>

      <!-- Task Management Table -->
      <section class="bg-surface border border-outline rounded-lg overflow-hidden">
        <div class="px-lg py-md border-b border-outline flex flex-wrap items-center justify-between gap-sm">
          <h3 class="font-headline text-headline-md text-on-surface">Task Management</h3>
          <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm">Live database · <?= e((string) count($tasks)) ?> tasks</span>
        </div>
        <div class="data-table-wrap">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-outline">
              <tr>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Code</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Title &amp; Type</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Language</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Audio</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Assigned</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline">
              <?php if ($tasks): ?>
                <?php foreach ($tasks as $t): ?>
                  <tr>
                    <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums"><?= e($t['task_code']) ?></td>
                    <td class="px-md py-3">
                      <p class="font-medium text-on-surface"><?= e($t['title']) ?></p>
                      <p class="text-label-sm text-on-surface-muted"><?= e(TASK_TYPES[$t['task_type']] ?? $t['task_type']) ?></p>
                    </td>
                    <td class="px-md py-3 text-body-md text-on-surface-muted"><?= e(language_label($t['language'])) ?></td>
                    <td class="px-md py-3 text-label-sm text-on-surface-muted"><?= !empty($t['audio_filename']) ? e($t['audio_filename']) : '—' ?></td>
                    <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums"><?= e((string) $t['assignment_count']) ?></td>
                    <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label"><?= e(status_label($t['status'])) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="6" class="px-md py-lg text-center text-body-md text-on-surface-muted">No tasks created yet. Click Create Task to add your first task.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- User Management Table -->
      <section class="bg-surface border border-outline rounded-lg overflow-hidden">
        <div class="px-lg py-md border-b border-outline flex flex-wrap items-center justify-between gap-sm">
          <h3 class="font-headline text-headline-md text-on-surface">Registered Users</h3>
          <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm">Live database · <?= e((string) $totalUsers) ?> total</span>
        </div>
        <div class="data-table-wrap">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-outline">
              <tr>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Name</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Email</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Role</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Language</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline">
              <?php if ($users): ?>
                <?php foreach ($users as $u): ?>
                  <tr>
                    <td class="px-md py-3 font-medium text-on-surface"><?= e($u['full_name']) ?></td>
                    <td class="px-md py-3 text-body-md text-on-surface-muted"><?= e($u['email']) ?></td>
                    <td class="px-md py-3 text-body-md text-on-surface-muted capitalize"><?= e($u['role']) ?></td>
                    <td class="px-md py-3 text-body-md text-on-surface-muted"><?= e(language_label($u['preferred_language'])) ?></td>
                    <td class="px-md py-3">
                      <span class="px-2 py-0.5 rounded <?= $u['status'] === 'active' ? 'bg-primary-soft text-primary' : 'border border-outline-strong text-on-surface-muted' ?> text-label-sm font-label capitalize"><?= e($u['status']) ?></span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="px-md py-lg text-center text-body-md text-on-surface-muted">No users found in the database.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  <!-- Create Task Dialog -->
  <dialog id="create-task-dialog" class="dialog-panel rounded-lg border border-outline bg-surface p-0 max-w-xl w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface">Create Annotation / Transcription Task</h2>
      <button type="button" data-dialog-close aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <form action="<?= e(url('admin')) ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create_task">
      <div class="p-lg flex flex-col gap-md">
        <label class="flex flex-col gap-xs">
          <span class="font-label text-label-md">Task Title</span>
          <input type="text" name="title" required maxlength="200" placeholder="e.g., Amharic Civic News Clause Annotation" class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
        </label>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md">Task Type</span>
            <select id="create-task-type" name="task_type" required class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
              <option value="text_annotation">Text Annotation</option>
              <option value="sentiment_analysis">Sentiment Analysis</option>
              <option value="named_entity">Named Entity Recognition</option>
              <option value="audio_transcription">Audio Transcription</option>
            </select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md">Language</span>
            <select name="language" required class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
              <option value="am">Amharic (አማርኛ)</option>
              <option value="om">Afaan Oromo</option>
              <option value="en">English</option>
            </select>
          </label>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md">Priority</span>
            <select name="priority" class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
              <option value="medium">Medium</option>
              <option value="high">High</option>
              <option value="low">Low</option>
            </select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md">Due Date</span>
            <input type="date" name="due_date" class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md">Assign To (optional)</span>
            <select name="assignee_id" class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
              <option value="0">Leave Available</option>
              <?php foreach ($users as $u): if ($u['status'] === 'active'): ?>
                <option value="<?= e((string) $u['id']) ?>"><?= e($u['full_name']) ?> (<?= e($u['role']) ?>)</option>
              <?php endif; endforeach; ?>
            </select>
          </label>
        </div>
        <label id="create-source-text-wrap" class="flex flex-col gap-xs">
          <span class="font-label text-label-md">Source Text (UTF-8 / Ge&#39;ez / Latin)</span>
          <textarea name="source_text" rows="4" placeholder="Paste Amharic, Afaan Oromo, or English text here..." class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md"></textarea>
        </label>
        <label id="create-audio-wrap" class="flex flex-col gap-xs" hidden>
          <span class="font-label text-label-md">Audio File (MP3, WAV, OGG, M4A · max 25 MB)</span>
          <input type="file" name="audio_file" accept=".mp3,.wav,.ogg,.m4a,audio/*" class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
        </label>
        <label class="flex flex-col gap-xs">
          <span class="font-label text-label-md">Instructions / Reference (optional)</span>
          <input type="text" name="reference_text" placeholder="Optional translation or annotator note" class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md">
        </label>
      </div>
      <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
        <button type="button" data-dialog-close class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button>
        <button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Create Task</button>
      </footer>
    </form>
  </dialog>

  <!-- Assign Task Dialog -->
  <dialog id="assign-dialog" class="dialog-panel rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between"><h2 class="font-headline text-headline-sm text-on-surface">Assign Existing Task</h2><button type="button" data-dialog-close aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button></header>
    <form action="<?= e(url('admin')) ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="assign_task">
      <div class="p-lg flex flex-col gap-md">
        <label class="flex flex-col gap-xs"><span class="font-label text-label-md">Task</span><select name="task_id" required class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md"><?php foreach ($tasks as $t): ?><option value="<?= e((string) $t['id']) ?>"><?= e($t['task_code'] . ' — ' . $t['title']) ?></option><?php endforeach; ?></select></label>
        <label class="flex flex-col gap-xs"><span class="font-label text-label-md">Annotator</span><select name="user_id" required class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md"><?php foreach ($users as $u): if ($u['status'] === 'active'): ?><option value="<?= e((string) $u['id']) ?>"><?= e($u['full_name']) ?> (<?= e($u['role']) ?>)</option><?php endif; endforeach; ?></select></label>
      </div>
      <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm"><button type="button" data-dialog-close class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button><button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Assign Task</button></footer>
    </form>
  </dialog>

  <script>
    (function () {
      const typeSelect = document.getElementById('create-task-type');
      const sourceWrap = document.getElementById('create-source-text-wrap');
      const audioWrap = document.getElementById('create-audio-wrap');
      if (typeSelect && sourceWrap && audioWrap) {
        function syncFields() {
          const isAudio = typeSelect.value === 'audio_transcription';
          audioWrap.hidden = !isAudio;
          sourceWrap.hidden = isAudio;
        }
        typeSelect.addEventListener('change', syncFields);
        syncFields();
      }
    })();
  </script>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
