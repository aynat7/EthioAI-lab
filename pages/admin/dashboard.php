<?php require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; $currentUser = require_authentication(); require_admin($currentUser); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — EthioAI Lab</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#1E3A5F',
        'on-primary': '#FFFFFF',
        'primary-soft': '#EBF1FF',
        'on-primary-soft': '#1E3A5F',
        'primary-muted': '#D5E3FF',
        'on-primary-muted': '#1E3A5F',
        'surface': '#FFFFFF',
        'on-surface': '#1A1C1E',
        'surface-subtle': '#F8FAFC',
        'on-surface-subtle': '#1A1C1E',
        'surface-container': '#F1F5F9',
        'on-surface-container': '#1A1C1E',
        'on-surface-muted': '#5E5E61',
        'outline': '#E2E8F0',
        'outline-strong': '#CBD5E1',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '10px',
        'lg': '12px',
        'full': '9999px',
      },
      spacing: {
        'xs': '4px',
        'sm': '8px',
        'md': '16px',
        'lg': '24px',
        'xl': '32px',
        '2xl': '48px',
      },
      fontFamily: {
        'display': ['"Inter"', 'sans-serif'],
        'headline': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-hero': ['40px', { lineHeight: '48px', letterSpacing: '-0.75px', fontWeight: '700' }],
        'display-hero-mobile': ['30px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-sm': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
        'mono-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '180ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; } [hidden] { display: none !important; }</style>
</head>
<body class="bg-surface-subtle text-on-surface font-body antialiased min-h-[1024px] flex" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <!-- Shared Left Sidebar -->
  <aside id="app-sidebar" class="w-64 shrink-0 bg-surface border-r border-outline hidden lg:flex flex-col justify-between min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <div class="flex flex-col">
      <div class="h-16 px-lg border-b border-outline flex items-center gap-sm">
        <div class="w-8 h-8 rounded bg-primary flex items-center justify-center shrink-0">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="3" width="8" height="8" rx="1.5" stroke="#FFFFFF" stroke-width="2"></rect>
            <rect x="13" y="3" width="8" height="8" rx="1.5" fill="#FFFFFF"></rect>
            <rect x="3" y="13" width="8" height="8" rx="1.5" fill="#FFFFFF" fill-opacity="0.4"></rect>
            <rect x="13" y="13" width="8" height="8" rx="1.5" stroke="#FFFFFF" stroke-width="2"></rect>
          </svg>
        </div>
        <span class="font-headline text-headline-sm text-primary">EthioAI Lab</span>
      </div>

      <nav class="p-md flex flex-col gap-xs" aria-label="Sidebar Navigation">
        <a href="index.php?page=dashboard" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">dashboard</span><span>Overview</span></a>
        <a href="index.php?page=tasks" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">assignment</span><span>My Tasks</span></a>
        <a href="index.php?page=text-annotation" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">text_fields</span><span>Text Annotation</span></a>
        <a href="index.php?page=audio-transcription" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">graphic_eq</span><span>Audio Transcription</span></a>
        <a href="index.php?page=sentiment-analysis" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">sentiment_satisfied</span><span>Sentiment Analysis</span></a>
        <a href="index.php?page=named-entity" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">label</span><span>Named Entity Recognition</span></a>
        <a href="index.php?page=evaluation" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">compare</span><span>AI Response Evaluation</span></a>
        <?php if (in_array(($currentUser['role'] ?? ''), ['admin', 'reviewer'], true)): ?><a href="index.php?page=quality-review" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">fact_check</span><span>Quality Review</span></a><?php endif; ?>
        <a href="index.php?page=performance" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">bar_chart</span><span>Performance</span></a>
        <a href="index.php?page=profile" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">person</span><span>Profile</span></a>
        <a href="index.php?page=profile" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg"><span class="material-symbols-outlined text-[20px]">settings</span><span>Settings</span></a>
      </nav>
    </div>

    <div class="p-md border-t border-outline">
      <button type="button" onclick="document.getElementById(&#39;logout-dialog&#39;).showModal()" class="w-full flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span>Logout</span></button>
    </div>
  </aside>

  <!-- Main Shell -->
  <div class="flex-1 flex flex-col min-w-0 min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <header class="h-16 bg-surface border-b border-outline px-lg flex items-center justify-between gap-md sticky top-0 z-20">
      <div class="flex items-center gap-md min-w-0">
        <button type="button" id="mobile-menu-btn" aria-label="Open navigation menu" class="lg:hidden p-sm rounded border border-outline text-primary hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">menu</span></button>
        <div class="flex flex-col min-w-0">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-label-sm text-on-surface-muted"><span>EthioAI Lab</span><span aria-hidden="true">/</span><span class="text-primary">Admin Dashboard</span></nav>
          <h1 class="font-headline text-headline-sm text-on-surface truncate">Admin Dashboard</h1>
        </div>
      </div>

      <div class="flex items-center gap-md">
        <div class="hidden md:flex relative items-center w-64">
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none">search</span>
          <input type="search" placeholder="Search users, tasks, datasets..." class="w-full pl-9 pr-3 py-1.5 rounded border border-outline bg-surface-subtle text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
        </div>
        <button type="button" aria-label="Notifications" class="relative inline-flex items-center justify-center w-9 h-9 rounded bg-surface text-on-surface-muted border border-outline hover:bg-primary-soft hover:text-primary"><span class="material-symbols-outlined text-[20px]">notifications</span><span class="w-2 h-2 rounded-full bg-primary absolute top-1.5 right-1.5"></span></button>
        <div class="relative">
          <button type="button" id="user-menu-btn" class="flex items-center gap-sm pl-sm pr-2 py-1 rounded border border-outline hover:bg-primary-soft/40">
            <span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label text-label-sm flex items-center justify-center"><?= e(user_initials($currentUser)) ?></span>
            <span class="hidden sm:inline font-label text-label-md text-on-surface"><?= e($currentUser['full_name']) ?></span>
            <span class="material-symbols-outlined text-[18px] text-on-surface-muted">expand_more</span>
          </button>
          <div id="user-menu-dropdown" hidden class="absolute right-0 mt-xs w-48 bg-surface border border-outline rounded-lg py-xs z-30">
            <a href="index.php?page=profile" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Profile &amp; Settings</a>
            <a href="index.php?page=dashboard" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Annotator Overview</a>
            <button type="button" onclick="document.getElementById(&#39;logout-dialog&#39;).showModal()" class="w-full text-left px-md py-sm text-body-md text-primary hover:bg-primary-soft border-t border-outline">Logout</button>
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-xl">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Platform Operations</h2>
          <p class="text-body-md text-on-surface-muted mt-xs">Manage annotators, task queues, datasets, and quality benchmarks.</p>
        </div>
        <button type="button" onclick="document.getElementById(&#39;assign-dialog&#39;).showModal()" class="inline-flex items-center gap-sm px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 w-fit">
          <span class="material-symbols-outlined text-[18px]">add</span>
          <span>Assign New Task</span>
        </button>
      </div>

      <!-- 5 Admin KPIs -->
      <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-md items-stretch">
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Total Users</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">84</p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Active Annotators</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">62</p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Total Tasks</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">4,820</p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Completed Tasks</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">4,195</p>
        </article>
        <article class="bg-surface border border-outline rounded-lg p-md flex flex-col gap-xs h-full">
          <span class="text-label-md text-on-surface-muted">Pending Reviews</span>
          <p class="font-headline text-headline-lg text-primary tabular-nums">142</p>
        </article>
      </section>

      <!-- User Management Table -->
      <section class="bg-surface border border-outline rounded-lg overflow-hidden">
        <div class="px-lg py-md border-b border-outline flex items-center justify-between">
          <h3 class="font-headline text-headline-md text-on-surface">User Management</h3>
          <span class="text-label-md text-on-surface-muted">Showing 4 team members</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-outline">
              <tr>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Name</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Role</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Languages</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">QA Accuracy</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline">
              <tr>
                <td class="px-md py-3 font-medium text-on-surface">Selamawit Bekele</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Senior Annotator</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic, Afaan Oromo, English</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">97.4%</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">Active</span></td>
              </tr>
              <tr>
                <td class="px-md py-3 font-medium text-on-surface">Beka Tadesse</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Annotator</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Afaan Oromo, English</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">96.2%</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">Active</span></td>
              </tr>
              <tr>
                <td class="px-md py-3 font-medium text-on-surface">Hanna Tesfaye</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Quality Reviewer</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic, English</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">99.0%</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">Active</span></td>
              </tr>
              <tr>
                <td class="px-md py-3 font-medium text-on-surface">Dawit Mekonnen</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Annotator</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic</td>
                <td class="px-md py-3 font-label text-label-md text-primary tabular-nums">94.8%</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded border border-outline-strong text-on-surface-muted text-label-sm font-label">Offline</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Task, Dataset Management & Reports -->
      <section class="grid grid-cols-1 lg:grid-cols-2 gap-lg items-stretch">
        <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md h-full">
          <div class="flex items-center justify-between">
            <h3 class="font-headline text-headline-md text-on-surface">Dataset Management</h3>
            <span class="text-label-sm text-on-surface-muted">3 Active Corpora</span>
          </div>
          <div class="flex flex-col gap-md">
            <div class="p-md rounded border border-outline bg-surface-subtle flex flex-col gap-xs">
              <div class="flex justify-between font-label text-label-md"><span>Ethio-News NER v2.4</span><span class="tabular-nums text-primary">88%</span></div>
              <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary rounded-full" style="width: 88%;"></div></div>
            </div>
            <div class="p-md rounded border border-outline bg-surface-subtle flex flex-col gap-xs">
              <div class="flex justify-between font-label text-label-md"><span>Oromo Speech Corpus v1.2</span><span class="tabular-nums text-primary">74%</span></div>
              <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary rounded-full" style="width: 74%;"></div></div>
            </div>
            <div class="p-md rounded border border-outline bg-surface-subtle flex flex-col gap-xs">
              <div class="flex justify-between font-label text-label-md"><span>Multilingual LLM Eval Set</span><span class="tabular-nums text-primary">92%</span></div>
              <div class="w-full h-2 bg-surface-container rounded-full overflow-hidden"><div class="h-full bg-primary rounded-full" style="width: 92%;"></div></div>
            </div>
          </div>
        </article>

        <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex flex-col gap-sm">
            <h3 class="font-headline text-headline-md text-on-surface">Reports &amp; Analytics</h3>
            <p class="text-body-md text-on-surface-muted">Platform-wide agreement and task throughput summary for December 2026.</p>
            <div class="grid grid-cols-2 gap-md pt-sm">
              <div class="p-md rounded border border-outline bg-surface-subtle">
                <span class="text-label-sm text-on-surface-muted">Inter-Annotator Kappa</span>
                <p class="font-headline text-headline-md text-primary tabular-nums mt-xs">0.89</p>
              </div>
              <div class="p-md rounded border border-outline bg-surface-subtle">
                <span class="text-label-sm text-on-surface-muted">Weekly Throughput</span>
                <p class="font-headline text-headline-md text-primary tabular-nums mt-xs">1,420 items</p>
              </div>
            </div>
          </div>
          <div class="pt-md border-t border-outline flex justify-end">
            <a href="index.php?page=performance" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">View Detailed Performance</a>
          </div>
        </article>
      </section>
    </main>
  </div>

  <!-- Assign Task Dialog -->
  <dialog id="assign-dialog" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between"><h2 class="font-headline text-headline-sm text-on-surface">Assign New Task</h2><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button></header>
    <div class="p-lg flex flex-col gap-md">
      <label class="flex flex-col gap-xs"><span class="font-label text-label-md">Annotator</span><select class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md"><option>Selamawit Bekele</option><option>Beka Tadesse</option><option>Dawit Mekonnen</option></select></label>
      <label class="flex flex-col gap-xs"><span class="font-label text-label-md">Task Type</span><select class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md"><option>Text Annotation</option><option>Audio Transcription</option><option>Sentiment Analysis</option><option>Named Entity Recognition</option><option>AI Response Evaluation</option></select></label>
    </div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm"><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg">Assign Task</button></footer>
  </dialog>

  <dialog id="logout-dialog" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between"><h2 class="font-headline text-headline-sm text-on-surface">Confirm Logout</h2><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button></header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Are you sure you want to log out of EthioAI Lab?</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm"><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button><form action="<?= e(url('logout')) ?>" method="post"><?= csrf_field() ?><button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg">Logout</button></form></footer>
  </dialog>

  <script>
    (function () {
      document.getElementById('user-menu-btn').addEventListener('click', function () { const dd = document.getElementById('user-menu-dropdown'); dd.hidden = !dd.hidden; });
      document.getElementById('mobile-menu-btn').addEventListener('click', function () {
        const sb = document.getElementById('app-sidebar');
        sb.classList.toggle('hidden'); sb.classList.toggle('fixed'); sb.classList.toggle('inset-y-0'); sb.classList.toggle('left-0'); sb.classList.toggle('z-40');
      });
    })();
  </script>


</body></html>