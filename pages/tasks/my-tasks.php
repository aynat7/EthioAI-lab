<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'tasks';
$pageTitle = 'My Tasks';
$initialQuery = isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '';

$assignedTasks = [];
$availableTasks = [];
try {
    $assignedTasks = Task::forUser((int) $currentUser['id']);
    $availableTasks = Task::availableForUser((int) $currentUser['id'], 6);
} catch (Throwable $e) {
    error_log('[EthioAI Lab] My Tasks load error: ' . $e->getMessage());
}

$tasksError = flash('tasks_error');
$tasksSuccess = flash('tasks_success');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-lg">
      <?php if ($tasksSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($tasksSuccess) ?></div>
      <?php endif; ?>
      <?php if ($tasksError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($tasksError) ?></div>
      <?php endif; ?>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Assigned Task Queue</h2>
          <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">Filter by language or status to start, resume, or inspect your assigned tasks.</p>
        </div>
        <span id="task-count-badge" class="px-3 py-1.5 rounded bg-primary-soft text-primary font-label text-label-md tabular-nums w-fit" data-design-text-token="label-md"><?= e((string) count($assignedTasks)) ?> Tasks Shown</span>
      </div>

      <!-- Search and Filters -->
      <section class="bg-surface border border-outline rounded-lg p-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
        <div class="relative flex items-center">
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none" aria-hidden="true">search</span>
          <input id="filter-search" type="search" value="<?= e($initialQuery) ?>" placeholder="Filter by ID or keyword..." class="w-full pl-9 pr-3 py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
        </div>

        <select id="filter-lang" class="w-full px-3 py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          <option value="all">All Languages</option>
          <option value="am">Amharic (አማርኛ)</option>
          <option value="om">Afaan Oromo</option>
          <option value="en">English</option>
        </select>

        <select id="filter-status" class="w-full px-3 py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          <option value="all">All Statuses</option>
          <option value="assigned">Assigned</option>
          <option value="in_progress">In Progress</option>
          <option value="draft">Draft</option>
          <option value="submitted">Submitted</option>
          <option value="under_review">Under Review</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>

        <button id="reset-filters-btn" type="button" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft transition-colors duration-state-change">
          Reset Filters
        </button>
      </section>

      <!-- Task Listing Table -->
      <section data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="bg-surface border border-outline rounded-lg overflow-hidden">
        <div class="data-table-wrap">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-outline">
              <tr>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Task ID</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Title &amp; Type</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Language</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Priority</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Status</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Deadline</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted text-right">Action</th>
              </tr>
            </thead>
            <tbody id="tasks-tbody" class="divide-y divide-outline">
              <?php foreach ($assignedTasks as $task): ?>
                <?php
                  $status = (string) $task['assignment_status'];
                  $isDone = in_array($status, ['submitted', 'under_review', 'approved'], true);
                  $targetUrl = url(task_type_page((string) $task['task_type']), ['assignment_id' => (int) $task['assignment_id']]);
                ?>
                <tr data-lang="<?= e($task['language']) ?>" data-status="<?= e($status) ?>" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                  <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums"><?= e($task['task_code']) ?></td>
                  <td class="px-md py-3">
                    <p class="text-body-md text-on-surface font-medium"><?= e($task['title']) ?></p>
                    <p class="text-label-sm text-on-surface-muted"><?= e(TASK_TYPES[$task['task_type']] ?? $task['task_type']) ?></p>
                  </td>
                  <td class="px-md py-3 text-body-md text-on-surface-muted"><?= e(language_label($task['language'])) ?></td>
                  <td class="px-md py-3">
                    <span class="px-2 py-0.5 rounded <?= $task['priority'] === 'high' ? 'bg-primary text-on-primary' : 'bg-primary-soft text-primary' ?> text-label-sm font-label capitalize"><?= e($task['priority']) ?></span>
                  </td>
                  <td class="px-md py-3">
                    <span class="px-2 py-0.5 rounded <?= $status === 'approved' ? 'bg-primary text-on-primary' : 'bg-primary-soft text-primary' ?> text-label-sm font-label"><?= e(status_label($status)) ?></span>
                  </td>
                  <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums"><?= $task['due_date'] ? e(date('M j, Y', strtotime($task['due_date']))) : '—' ?></td>
                  <td class="px-md py-3 text-right">
                    <a href="<?= e($targetUrl) ?>" class="inline-flex px-3 py-1.5 rounded <?= $isDone ? 'border border-outline-strong text-primary hover:bg-primary-soft' : 'bg-primary text-on-primary hover:opacity-90' ?> font-label text-label-sm">
                      <?= $isDone ? 'View' : ($status === 'assigned' ? 'Start Task' : 'Continue') ?>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div id="empty-tasks-state" <?= count($assignedTasks) > 0 ? 'hidden' : '' ?> class="p-2xl text-center flex flex-col items-center gap-sm">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">inbox</span>
          </span>
          <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">No matching tasks found</h3>
          <p class="text-body-md text-on-surface-muted max-w-md" data-design-text-token="body-md">
            <?= count($assignedTasks) > 0 ? 'No tasks match your current search or filter criteria. Clear filters to view your full queue.' : 'You have no assigned tasks yet. Claim an available task below or ask an administrator to assign one.' ?>
          </p>
          <?php if (count($assignedTasks) > 0): ?>
            <button type="button" id="empty-reset-btn" class="mt-sm px-md py-sm rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Clear Filters</button>
          <?php endif; ?>
        </div>
      </section>

      <?php if ($availableTasks): ?>
        <section class="flex flex-col gap-md">
          <h3 class="font-headline text-headline-md text-on-surface">Available Tasks to Claim</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
            <?php foreach ($availableTasks as $avail): ?>
              <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
                <div class="flex flex-col gap-sm">
                  <div class="flex items-center justify-between gap-sm">
                    <span class="font-mono text-mono-sm text-primary"><?= e($avail['task_code']) ?></span>
                    <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm"><?= e(language_label($avail['language'])) ?></span>
                  </div>
                  <h4 class="font-headline text-headline-sm text-on-surface"><?= e($avail['title']) ?></h4>
                  <p class="text-body-md text-on-surface-muted"><?= e(TASK_TYPES[$avail['task_type']] ?? $avail['task_type']) ?></p>
                </div>
                <form action="<?= e(url('tasks')) ?>" method="post" class="pt-md border-t border-outline flex items-center justify-between gap-sm">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="claim_task">
                  <input type="hidden" name="task_id" value="<?= e((string) $avail['id']) ?>">
                  <span class="text-label-sm text-on-surface-muted tabular-nums"><?= $avail['due_date'] ? 'Due ' . e(date('M j, Y', strtotime($avail['due_date']))) : 'Open' ?></span>
                  <button type="submit" class="px-md py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Claim &amp; Open</button>
                </form>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>
    </main>

  <script>
    (function () {
      const searchInput = document.getElementById('filter-search');
      const langSelect = document.getElementById('filter-lang');
      const statusSelect = document.getElementById('filter-status');
      const rows = Array.from(document.querySelectorAll('.task-row'));
      const emptyState = document.getElementById('empty-tasks-state');
      const countBadge = document.getElementById('task-count-badge');

      function applyFilters() {
        const q = searchInput.value.trim().toLowerCase();
        const lang = langSelect.value;
        const status = statusSelect.value;
        let visible = 0;

        rows.forEach(function (row) {
          const text = row.textContent.toLowerCase();
          const matchQ = !q || text.includes(q);
          const matchL = lang === 'all' || row.dataset.lang === lang;
          const matchS = status === 'all' || row.dataset.status === status;
          const show = matchQ && matchL && matchS;
          row.hidden = !show;
          if (show) visible++;
        });

        emptyState.hidden = visible > 0;
        countBadge.textContent = visible + (visible === 1 ? ' Task Shown' : ' Tasks Shown');
      }

      function resetAll() {
        searchInput.value = '';
        langSelect.value = 'all';
        statusSelect.value = 'all';
        applyFilters();
      }

      searchInput.addEventListener('input', applyFilters);
      langSelect.addEventListener('change', applyFilters);
      statusSelect.addEventListener('change', applyFilters);
      document.getElementById('reset-filters-btn').addEventListener('click', resetAll);
      const emptyResetBtn = document.getElementById('empty-reset-btn');
      if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetAll);
      if (rows.length > 0) applyFilters();
    })();
  </script>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
