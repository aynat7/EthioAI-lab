<?php require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; $currentUser = require_authentication(); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Overview — EthioAI Lab</title>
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
        <span class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">EthioAI Lab</span>
      </div>

      <nav class="p-md flex flex-col gap-xs" aria-label="Sidebar Navigation">
        <a href="index.php?page=dashboard" class="flex items-center gap-3 px-3 py-2 rounded bg-primary-soft text-primary font-label text-label-lg" aria-current="page">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
          <span data-design-text-token="label-lg">Overview</span>
        </a>
        <a href="index.php?page=tasks" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">assignment</span>
          <span data-design-text-token="label-lg">My Tasks</span>
        </a>
        <a href="index.php?page=text-annotation" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">text_fields</span>
          <span data-design-text-token="label-lg">Text Annotation</span>
        </a>
        <a href="index.php?page=audio-transcription" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">graphic_eq</span>
          <span data-design-text-token="label-lg">Audio Transcription</span>
        </a>
        <a href="index.php?page=sentiment-analysis" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">sentiment_satisfied</span>
          <span data-design-text-token="label-lg">Sentiment Analysis</span>
        </a>
        <a href="index.php?page=named-entity" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">label</span>
          <span data-design-text-token="label-lg">Named Entity Recognition</span>
        </a>
        <a href="index.php?page=evaluation" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">compare</span>
          <span data-design-text-token="label-lg">AI Response Evaluation</span>
        </a>
        <?php if (in_array(($currentUser['role'] ?? ''), ['admin', 'reviewer'], true)): ?><a href="index.php?page=quality-review" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fact_check</span>
          <span data-design-text-token="label-lg">Quality Review</span>
        </a><?php endif; ?>
        <a href="index.php?page=performance" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">bar_chart</span>
          <span data-design-text-token="label-lg">Performance</span>
        </a>
        <a href="index.php?page=profile" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
          <span data-design-text-token="label-lg">Profile</span>
        </a>
        <a href="index.php?page=profile" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">settings</span>
          <span data-design-text-token="label-lg">Settings</span>
        </a>
      </nav>
    </div>

    <div class="p-md border-t border-outline">
      <button type="button" onclick="document.getElementById(&#39;logout-dialog&#39;).showModal()" class="w-full flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change cursor-pointer">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
        <span data-design-text-token="label-lg">Logout</span>
      </button>
    </div>
  </aside>

  <!-- Main Shell -->
  <div class="flex-1 flex flex-col min-w-0 min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Top Navigation -->
    <header class="h-16 bg-surface border-b border-outline px-lg flex items-center justify-between gap-md sticky top-0 z-20">
      <div class="flex items-center gap-md min-w-0">
        <button type="button" id="mobile-menu-btn" aria-label="Open navigation menu" class="lg:hidden p-sm rounded border border-outline text-primary hover:bg-primary-soft">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
        </button>
        <div class="flex flex-col min-w-0">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-label-sm text-on-surface-muted">
            <span data-design-text-token="label-sm">EthioAI Lab</span>
            <span aria-hidden="true">/</span>
            <span class="text-primary" data-design-text-token="label-sm">Overview</span>
          </nav>
          <h1 class="font-headline text-headline-sm text-on-surface truncate" data-design-text-token="headline-sm">Dashboard Overview</h1>
        </div>
      </div>

      <div class="flex items-center gap-md">
        <div class="hidden md:flex relative items-center w-64">
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none" aria-hidden="true">search</span>
          <input type="search" placeholder="Search tasks or IDs..." class="w-full pl-9 pr-3 py-1.5 rounded border border-outline bg-surface-subtle text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
        </div>

        <button type="button" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" aria-label="Notifications" class="relative inline-flex items-center justify-center w-9 h-9 rounded bg-surface text-on-surface-muted border border-outline hover:bg-primary-soft hover:text-primary transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
          <span class="w-2 h-2 rounded-full bg-primary absolute top-1.5 right-1.5"></span>
        </button>

        <div class="relative">
          <button type="button" id="user-menu-btn" class="flex items-center gap-sm pl-sm pr-2 py-1 rounded border border-outline hover:bg-primary-soft/40 transition-colors duration-state-change">
            <span class="w-7 h-7 rounded-full bg-primary text-on-primary font-label text-label-sm flex items-center justify-center"><?= e(user_initials($currentUser)) ?></span>
            <span class="hidden sm:inline font-label text-label-md text-on-surface" data-design-text-token="label-md"><?= e($currentUser['full_name']) ?></span>
            <span class="material-symbols-outlined text-[18px] text-on-surface-muted" aria-hidden="true">expand_more</span>
          </button>
          <div id="user-menu-dropdown" hidden class="absolute right-0 mt-xs w-48 bg-surface border border-outline rounded-lg py-xs z-30">
            <a href="index.php?page=profile" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Profile &amp; Settings</a>
            <?php if (($currentUser['role'] ?? '') === 'admin'): ?><a href="index.php?page=admin" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Admin Dashboard</a><?php endif; ?>
            <button type="button" onclick="document.getElementById(&#39;logout-dialog&#39;).showModal()" class="w-full text-left px-md py-sm text-body-md text-primary hover:bg-primary-soft border-t border-outline">Logout</button>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-xl">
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
        <p class="text-label-sm text-on-surface-muted">Sample statistics · placeholders until task and evaluation data are connected</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-lg items-stretch">
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Total Assigned Tasks</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">assignment</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">148</p>
            <p class="text-label-sm text-on-surface-muted mt-xs" data-design-text-token="label-sm">+12 assigned this week</p>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Completed Tasks</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">task_alt</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">130</p>
            <p class="text-label-sm text-on-surface-muted mt-xs tabular-nums" data-design-text-token="label-sm">87.8% queue completion</p>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Pending Tasks</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">pending_actions</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">18</p>
            <p class="text-label-sm text-on-surface-muted mt-xs" data-design-text-token="label-sm">4 due within 24 hours</p>
          </div>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-muted" data-design-text-token="label-md">Accuracy Percentage</span>
            <span class="material-symbols-outlined text-primary text-[20px]" aria-hidden="true">verified</span>
          </div>
          <div>
            <p class="font-headline text-headline-lg text-primary tabular-nums" data-design-text-token="headline-lg">97.4%</p>
            <p class="text-label-sm text-on-surface-muted mt-xs" data-design-text-token="label-sm">Above 95.0% QA target</p>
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
            <a href="index.php?page=performance" class="font-label text-label-md text-primary hover:underline" data-design-text-token="label-md">History</a>
          </div>

          <ul class="divide-y divide-outline flex-1">
            <li class="py-3 flex items-start justify-between gap-sm">
              <div class="flex items-start gap-sm">
                <span class="material-symbols-outlined text-primary text-[18px] mt-0.5" aria-hidden="true">check_circle</span>
                <div>
                  <p class="text-body-md text-on-surface font-medium" data-design-text-token="body-md">Submitted NER batch EAI-4092</p>
                  <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Amharic • Approved by QA</p>
                </div>
              </div>
              <span class="text-label-sm text-on-surface-muted tabular-nums shrink-0" data-design-text-token="label-sm">18m ago</span>
            </li>
            <li class="py-3 flex items-start justify-between gap-sm">
              <div class="flex items-start gap-sm">
                <span class="material-symbols-outlined text-primary text-[18px] mt-0.5" aria-hidden="true">graphic_eq</span>
                <div>
                  <p class="text-body-md text-on-surface font-medium" data-design-text-token="body-md">Saved draft for Audio EAI-4101</p>
                  <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Afaan Oromo • 03:42 duration</p>
                </div>
              </div>
              <span class="text-label-sm text-on-surface-muted tabular-nums shrink-0" data-design-text-token="label-sm">1h ago</span>
            </li>
            <li class="py-3 flex items-start justify-between gap-sm">
              <div class="flex items-start gap-sm">
                <span class="material-symbols-outlined text-primary text-[18px] mt-0.5" aria-hidden="true">compare</span>
                <div>
                  <p class="text-body-md text-on-surface font-medium" data-design-text-token="body-md">Evaluated LLM prompt EAI-4088</p>
                  <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">English • Response A selected</p>
                </div>
              </div>
              <span class="text-label-sm text-on-surface-muted tabular-nums shrink-0" data-design-text-token="label-sm">3h ago</span>
            </li>
            <li class="py-3 flex items-start justify-between gap-sm">
              <div class="flex items-start gap-sm">
                <span class="material-symbols-outlined text-primary text-[18px] mt-0.5" aria-hidden="true">sentiment_satisfied</span>
                <div>
                  <p class="text-body-md text-on-surface font-medium" data-design-text-token="body-md">Completed Sentiment EAI-4079</p>
                  <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Amharic • 98% confidence</p>
                </div>
              </div>
              <span class="text-label-sm text-on-surface-muted tabular-nums shrink-0" data-design-text-token="label-sm">Yesterday</span>
            </li>
          </ul>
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
  </div>

  <!-- Logout Confirmation Dialog -->
  <dialog id="logout-dialog" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Confirm Logout</h2>
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft hover:text-primary">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </header>
    <div class="p-lg">
      <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">Are you sure you want to log out of EthioAI Lab? Any unsaved drafts should be saved first.</p>
    </div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Cancel</button>
      <form action="<?= e(url('logout')) ?>" method="post"><?= csrf_field() ?><button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Logout</button></form>
    </footer>
  </dialog>

  <script>
    (function () {
      const userBtn = document.getElementById('user-menu-btn');
      const userMenu = document.getElementById('user-menu-dropdown');
      const sidebar = document.getElementById('app-sidebar');
      const mobileBtn = document.getElementById('mobile-menu-btn');

      userBtn.addEventListener('click', function () {
        userMenu.hidden = !userMenu.hidden;
      });
      mobileBtn.addEventListener('click', function () {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('inset-y-0');
        sidebar.classList.toggle('left-0');
        sidebar.classList.toggle('z-40');
      });
    })();
  </script>


</body></html>
