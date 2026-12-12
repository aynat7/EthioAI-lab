<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'performance';
$pageTitle = 'Performance Analytics';
require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-xl">
      <div class="feature-notice">Sample performance metrics: throughput and accuracy charts below are placeholder examples until task and QA database tables are connected.</div>
      <div>
        <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Annotator Performance</h2>
        <p class="text-body-md text-on-surface-muted mt-xs">Quality metrics, language throughput, and weekly productivity.</p>
      </div>

      <!-- Summary Metrics -->
      <section class="grid grid-cols-1 sm:grid-cols-3 gap-lg items-stretch">
        <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
          <span class="font-label text-label-md text-on-surface-muted">Completed Tasks (All Time)</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">1,284</p>
          <span class="text-label-sm text-on-surface-muted">+130 this month</span>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
          <span class="font-label text-label-md text-on-surface-muted">Average Accuracy</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">97.4%</p>
          <span class="text-label-sm text-on-surface-muted">First-pass QA approval rate</span>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
          <span class="font-label text-label-md text-on-surface-muted">Avg. Turnaround Time</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">4m 18s</p>
          <span class="text-label-sm text-on-surface-muted">Per annotation item</span>
        </article>
      </section>

      <!-- Weekly Productivity & Tasks by Language -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-stretch">
        <article class="lg:col-span-7 bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-lg h-full">
          <h3 class="font-headline text-headline-md text-on-surface">Weekly Productivity</h3>
          <div class="grid grid-cols-4 gap-lg items-end h-44 border-b border-outline pb-sm pt-md">
            <div class="flex flex-col items-center gap-xs h-full justify-end">
              <span class="text-label-sm text-on-surface-muted tabular-nums">284</span>
              <div class="w-full max-w-[56px] bg-primary/80 rounded-t" style="height: 68%;"></div>
            </div>
            <div class="flex flex-col items-center gap-xs h-full justify-end">
              <span class="text-label-sm text-on-surface-muted tabular-nums">312</span>
              <div class="w-full max-w-[56px] bg-primary rounded-t" style="height: 78%;"></div>
            </div>
            <div class="flex flex-col items-center gap-xs h-full justify-end">
              <span class="text-label-sm text-on-surface-muted tabular-nums">340</span>
              <div class="w-full max-w-[56px] bg-primary rounded-t" style="height: 86%;"></div>
            </div>
            <div class="flex flex-col items-center gap-xs h-full justify-end">
              <span class="text-label-sm text-primary font-semibold tabular-nums">348</span>
              <div class="w-full max-w-[56px] bg-primary rounded-t" style="height: 90%;"></div>
            </div>
          </div>
          <div class="grid grid-cols-4 gap-lg text-center text-label-sm text-on-surface-muted">
            <span>Week 1</span><span>Week 2</span><span>Week 3</span><span class="text-primary font-semibold">Current</span>
          </div>
        </article>

        <article class="lg:col-span-5 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg h-full">
          <h3 class="font-headline text-headline-md text-on-surface">Tasks by Language</h3>
          <div class="flex flex-col gap-md">
            <div class="flex flex-col gap-xs">
              <div class="flex justify-between text-label-md"><span class="font-medium">Amharic</span><span class="tabular-nums text-primary font-semibold">560 (43.6%)</span></div>
              <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary rounded-full" style="width: 44%;"></div></div>
            </div>
            <div class="flex flex-col gap-xs">
              <div class="flex justify-between text-label-md"><span class="font-medium">Afaan Oromo</span><span class="tabular-nums text-primary font-semibold">412 (32.1%)</span></div>
              <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary/80 rounded-full" style="width: 32%;"></div></div>
            </div>
            <div class="flex flex-col gap-xs">
              <div class="flex justify-between text-label-md"><span class="font-medium">English</span><span class="tabular-nums text-primary font-semibold">312 (24.3%)</span></div>
              <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary/60 rounded-full" style="width: 24%;"></div></div>
            </div>
          </div>
        </article>
      </section>

      <!-- Recent Performance History -->
      <section class="bg-surface border border-outline rounded-lg overflow-hidden">
        <div class="px-lg py-md border-b border-outline">
          <h3 class="font-headline text-headline-md text-on-surface">Recent Performance History</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-outline">
              <tr>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Task ID</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Workflow</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Language</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">QA Accuracy</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Reviewed Date</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline">
              <tr>
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4092</td>
                <td class="px-md py-3 text-body-md">Named Entity Recognition</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">99.1%</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 12, 2026</td>
              </tr>
              <tr>
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4088</td>
                <td class="px-md py-3 text-body-md">Sentiment Analysis</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Afaan Oromo</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">96.8%</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 11, 2026</td>
              </tr>
              <tr>
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4079</td>
                <td class="px-md py-3 text-body-md">AI Response Evaluation</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">English</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">97.5%</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 10, 2026</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>