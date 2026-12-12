<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'dashboard';
$pageTitle = 'Dashboard Overview';

$recentActivities = [];
$userCounts = ['total' => 0, 'completed' => 0, 'pending' => 0, 'approved' => 0];
$availableTasks = [];
try {
    $stmt = db()->prepare('SELECT activity, created_at FROM activity_logs WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 5');
    $stmt->execute(['user_id' => (int) $currentUser['id']]);
    $recentActivities = $stmt->fetchAll();
    $userCounts = Task::countsForUser((int) $currentUser['id']);
    $availableTasks = Task::availableForUser((int) $currentUser['id'], 3);
} catch (Throwable $e) {
    error_log('[EthioAI Lab] Could not load dashboard data: ' . $e->getMessage());
}

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <!-- Main Content -->
    <main class="page-content flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-xl">
      <!-- Welcome Banner -->
      <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Welcome back, <?= e($currentUser['full_name']) ?></h2>
          <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">
            Your account is ready. Assigned task information will appear here when task workflows are connected.
          </p>
        </div>
        <a href="index.php?page=tasks" class="inline-flex items-center justify-center gap-sm px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-colors duration-state-change w-fit">
          <span data-design-text-token="label-lg">View All Tasks</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
      </section>

      <section class="bg-surface border border-outline rounded-lg p-lg" aria-labelledby="account-details-title">
        <div class="flex items-center justify-between gap-md mb-md">
          <h2 id="account-details-title" class="font-headline text-headline-sm text-on-surface">Account details</h2>
          <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm">Live account information</span>
        </div>
        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
          <div><dt class="text-label-sm text-on-surface-muted">Full name</dt><dd class="mt-xs text-body-md"><?= e($currentUser['full_name']) ?></dd></div>
          <div><dt class="text-label-sm text-on-surface-muted">Email</dt><dd class="mt-xs text-body-md break-all"><?= e($currentUser['email']) ?></dd></div>
          <div><dt class="text-label-sm text-on-surface-muted">Role</dt><dd class="mt-xs text-body-md"><?= e(ucfirst($currentUser['role'])) ?></dd></div>
          <div><dt class="text-label-sm text-on-surface-muted">Preferred language</dt><dd class="mt-xs text-body-md"><?= e(language_label($currentUser['preferred_language'])) ?></dd></div>
          <div><dt class="text-label-sm text-on-surface-muted">Account created</dt><dd class="mt-xs text-body-md"><?= e(date('F j, Y', strtotime($currentUser['created_at']))) ?></dd></div>
        </dl>
      </section>

      <!-- KPI Cards -->
      <section class="flex flex-col gap-md">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg items-stretch">
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Total Assigned Tasks</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">assignment</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg"><?= e((string) $userCounts['total']) ?></p>
            <p class="text-label-sm text-on-surface-muted mt-xs" data-design-text-token="label-sm">Live database count</p>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Submitted / Reviewed</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">task_alt</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg"><?= e((string) $userCounts['completed']) ?></p>
            <p class="text-label-sm text-on-surface-muted mt-xs tabular-nums" data-design-text-token="label-sm"><?= e((string) $userCounts['approved']) ?> QA approved</p>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Pending Tasks</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">pending_actions</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg"><?= e((string) $userCounts['pending']) ?></p>
            <p class="text-label-sm text-on-surface-muted mt-xs" data-design-text-token="label-sm">Assigned, draft, or returned</p>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Approval Rate</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">verified</span>
          </div>
          <div>
            <?php $rate = $userCounts['completed'] > 0 ? round(($userCounts['approved'] / $userCounts['completed']) * 100, 1) . '%' : '—'; ?>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg"><?= e($rate) ?></p>
            <p class="text-label-sm text-on-surface-muted mt-xs" data-design-text-token="label-sm">Based on reviewed submissions</p>
          </div>
        </article>
        </div>
      </section>

      <p class="text-label-sm text-on-surface-muted">Charts, recent activity, and available task examples below are also placeholders, not live database records.</p>

      <!-- Chart & Recent Activities -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-stretch">
        <!-- Task Progress Chart -->
        <article class="lg:col-span-7 bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-lg h-full">
          <div class="flex items-center justify-between gap-md">
            <div>
              <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Task Progress</h3>
              <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">Daily completed annotations over the past 7 days</p>
            </div>
            <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm tabular-nums" data-design-text-token="label-sm">130 Total</span>
          </div>

          <div class="w-full pt-md">
            <div class="grid grid-cols-7 gap-md items-end h-44 border-b border-outline pb-sm">
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-on-surface-muted tabular-nums">14</span>
                <div class="w-full max-w-[36px] bg-primary rounded-t" style="height: 52%;"></div>
              </div>
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-on-surface-muted tabular-nums">19</span>
                <div class="w-full max-w-[36px] bg-primary rounded-t" style="height: 70%;"></div>
              </div>
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-on-surface-muted tabular-nums">16</span>
                <div class="w-full max-w-[36px] bg-primary/80 rounded-t" style="height: 60%;"></div>
              </div>
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-on-surface-muted tabular-nums">24</span>
                <div class="w-full max-w-[36px] bg-primary rounded-t" style="height: 88%;"></div>
              </div>
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-on-surface-muted tabular-nums">21</span>
                <div class="w-full max-w-[36px] bg-primary rounded-t" style="height: 78%;"></div>
              </div>
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-on-surface-muted tabular-nums">18</span>
                <div class="w-full max-w-[36px] bg-primary/80 rounded-t" style="height: 66%;"></div>
              </div>
              <div class="flex flex-col items-center gap-xs h-full justify-end">
                <span class="text-label-sm text-primary font-semibold tabular-nums">18</span>
                <div class="w-full max-w-[36px] bg-primary-soft border border-primary rounded-t" style="height: 66%;"></div>
              </div>
            </div>
            <div class="grid grid-cols-7 gap-md pt-sm text-center text-label-sm text-on-surface-muted">
              <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span class="text-primary font-semibold">Sun</span>
            </div>
          </div>
        </article>

        <!-- Recent Activities -->
        <article class="lg:col-span-5 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md h-full">
          <div class="flex items-center justify-between">
            <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Recent Activities</h3>
            <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm">Live log</span>
          </div>

          <?php if ($recentActivities): ?>
            <ul class="divide-y divide-outline flex-1">
              <?php foreach ($recentActivities as $item): ?>
                <li class="py-3 flex items-start justify-between gap-sm">
                  <div class="flex items-start gap-sm min-w-0">
                    <span class="material-symbols-outlined text-primary text-[18px] mt-0.5 shrink-0" aria-hidden="true">history</span>
                    <div class="min-w-0">
                      <p class="text-body-md text-on-surface font-medium truncate"><?= e($item['activity']) ?></p>
                      <p class="text-label-sm text-on-surface-muted">Account activity</p>
                    </div>
                  </div>
                  <span class="text-label-sm text-on-surface-muted tabular-nums shrink-0"><?= e(date('M j, H:i', strtotime($item['created_at']))) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="text-body-md text-on-surface-muted py-md">No account activity recorded yet.</p>
          <?php endif; ?>
        </article>
      </section>

      <!-- Available Tasks -->
      <section class="flex flex-col gap-md">
        <div class="flex items-center justify-between">
          <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Available Tasks</h3>
          <a href="index.php?page=tasks" class="font-label text-label-md text-primary hover:underline" data-design-text-token="label-md">Browse queue</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
            <div class="flex flex-col gap-sm">
              <div class="flex items-center justify-between">
                <span class="font-mono text-mono-sm text-primary" data-design-text-token="mono-sm">EAI-4110</span>
                <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm" data-design-text-token="label-sm">Amharic</span>
              </div>
              <h4 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Civic News Text Annotation</h4>
              <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">Label topical clauses and domain categories across 25 Amharic news excerpts.</p>
            </div>
            <div class="pt-md border-t border-outline flex items-center justify-between">
              <span class="text-label-sm text-on-surface-muted tabular-nums" data-design-text-token="label-sm">Due Dec 15, 2026</span>
              <a href="index.php?page=text-annotation" class="px-md py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Open Task</a>
            </div>
          </article>

          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
            <div class="flex flex-col gap-sm">
              <div class="flex items-center justify-between">
                <span class="font-mono text-mono-sm text-primary" data-design-text-token="mono-sm">EAI-4112</span>
                <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm" data-design-text-token="label-sm">Afaan Oromo</span>
              </div>
              <h4 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Radio Broadcast Transcription</h4>
              <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">Transcribe clean 4-minute agricultural advisory audio with speaker punctuation.</p>
            </div>
            <div class="pt-md border-t border-outline flex items-center justify-between">
              <span class="text-label-sm text-on-surface-muted tabular-nums" data-design-text-token="label-sm">Due Dec 16, 2026</span>
              <a href="index.php?page=audio-transcription" class="px-md py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Open Task</a>
            </div>
          </article>

          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
            <div class="flex flex-col gap-sm">
              <div class="flex items-center justify-between">
                <span class="font-mono text-mono-sm text-primary" data-design-text-token="mono-sm">EAI-4115</span>
                <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm" data-design-text-token="label-sm">English</span>
              </div>
              <h4 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">AI Response Pair Evaluation</h4>
              <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">Compare two assistant responses on factual accuracy and regional context.</p>
            </div>
            <div class="pt-md border-t border-outline flex items-center justify-between">
              <span class="text-label-sm text-on-surface-muted tabular-nums" data-design-text-token="label-sm">Due Dec 17, 2026</span>
              <a href="index.php?page=evaluation" class="px-md py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Open Task</a>
            </div>
          </article>
        </div>
      </section>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
