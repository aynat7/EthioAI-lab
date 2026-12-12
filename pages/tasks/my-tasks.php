<?php require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; $currentUser = require_authentication(); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Tasks — EthioAI Lab</title>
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
        <a href="index.php?page=dashboard" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
          <span data-design-text-token="label-lg">Overview</span>
        </a>
        <a href="index.php?page=tasks" class="flex items-center gap-3 px-3 py-2 rounded bg-primary-soft text-primary font-label text-label-lg" aria-current="page">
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
    <header class="h-16 bg-surface border-b border-outline px-lg flex items-center justify-between gap-md sticky top-0 z-20">
      <div class="flex items-center gap-md min-w-0">
        <button type="button" id="mobile-menu-btn" aria-label="Open navigation menu" class="lg:hidden p-sm rounded border border-outline text-primary hover:bg-primary-soft">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
        </button>
        <div class="flex flex-col min-w-0">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-label-sm text-on-surface-muted">
            <span data-design-text-token="label-sm">EthioAI Lab</span>
            <span aria-hidden="true">/</span>
            <span class="text-primary" data-design-text-token="label-sm">My Tasks</span>
          </nav>
          <h1 class="font-headline text-headline-sm text-on-surface truncate" data-design-text-token="headline-sm">My Tasks</h1>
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

    <main class="flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-lg">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Assigned Task Queue</h2>
          <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">Filter by language, priority, or status to resume an annotation task.</p>
        </div>
        <span id="task-count-badge" class="px-3 py-1.5 rounded bg-primary-soft text-primary font-label text-label-md tabular-nums w-fit" data-design-text-token="label-md">6 Tasks Shown</span>
      </div>

      <!-- Search and Filters -->
      <section class="bg-surface border border-outline rounded-lg p-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
        <div class="relative flex items-center">
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none" aria-hidden="true">search</span>
          <input id="filter-search" type="search" placeholder="Filter by ID or keyword..." class="w-full pl-9 pr-3 py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
        </div>

        <select id="filter-lang" class="w-full px-3 py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          <option value="all">All Languages</option>
          <option value="Amharic">Amharic</option>
          <option value="Afaan Oromo">Afaan Oromo</option>
          <option value="English">English</option>
        </select>

        <select id="filter-status" class="w-full px-3 py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          <option value="all">All Statuses</option>
          <option value="Pending">Pending</option>
          <option value="In Progress">In Progress</option>
          <option value="Completed">Completed</option>
        </select>

        <button id="reset-filters-btn" type="button" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft transition-colors duration-state-change">
          Reset Filters
        </button>
      </section>

      <!-- Task Listing Table -->
      <section data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="bg-surface border border-outline rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-outline">
              <tr>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Task ID</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Task Type</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Language</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Priority</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Status</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted">Deadline</th>
                <th scope="col" class="px-md py-3 font-label text-label-md text-on-surface-muted text-right">Action</th>
              </tr>
            </thead>
            <tbody id="tasks-tbody" class="divide-y divide-outline">
              <tr data-lang="Amharic" data-status="In Progress" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4110</td>
                <td class="px-md py-3 text-body-md text-on-surface font-medium">Text Annotation</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">High</span></td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">In Progress</span></td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 15, 2026</td>
                <td class="px-md py-3 text-right"><a href="index.php?page=text-annotation" class="inline-flex px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-sm hover:opacity-90">Continue</a></td>
              </tr>
              <tr data-lang="Afaan Oromo" data-status="Pending" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4112</td>
                <td class="px-md py-3 text-body-md text-on-surface font-medium">Audio Transcription</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Afaan Oromo</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">High</span></td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded border border-outline-strong text-on-surface-muted text-label-sm font-label">Pending</span></td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 16, 2026</td>
                <td class="px-md py-3 text-right"><a href="index.php?page=audio-transcription" class="inline-flex px-3 py-1.5 rounded border border-outline-strong text-primary font-label text-label-sm hover:bg-primary-soft">Start Task</a></td>
              </tr>
              <tr data-lang="Amharic" data-status="Pending" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4114</td>
                <td class="px-md py-3 text-body-md text-on-surface font-medium">Sentiment Analysis</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">Medium</span></td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded border border-outline-strong text-on-surface-muted text-label-sm font-label">Pending</span></td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 17, 2026</td>
                <td class="px-md py-3 text-right"><a href="index.php?page=sentiment-analysis" class="inline-flex px-3 py-1.5 rounded border border-outline-strong text-primary font-label text-label-sm hover:bg-primary-soft">Start Task</a></td>
              </tr>
              <tr data-lang="English" data-status="In Progress" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4115</td>
                <td class="px-md py-3 text-body-md text-on-surface font-medium">AI Response Evaluation</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">English</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">Medium</span></td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">In Progress</span></td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 17, 2026</td>
                <td class="px-md py-3 text-right"><a href="index.php?page=evaluation" class="inline-flex px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-sm hover:opacity-90">Continue</a></td>
              </tr>
              <tr data-lang="Amharic" data-status="Completed" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4092</td>
                <td class="px-md py-3 text-body-md text-on-surface font-medium">Named Entity Recognition</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Amharic</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label">Normal</span></td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">Completed</span></td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 12, 2026</td>
                <td class="px-md py-3 text-right"><a href="index.php?page=named-entity" class="inline-flex px-3 py-1.5 rounded border border-outline-strong text-primary font-label text-label-sm hover:bg-primary-soft">View</a></td>
              </tr>
              <tr data-lang="Afaan Oromo" data-status="Completed" class="task-row hover:bg-primary-soft/30 transition-colors duration-state-change">
                <td class="px-md py-3 font-mono text-mono-sm text-primary tabular-nums">EAI-4088</td>
                <td class="px-md py-3 text-body-md text-on-surface font-medium">Quality Review</td>
                <td class="px-md py-3 text-body-md text-on-surface-muted">Afaan Oromo</td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label">Normal</span></td>
                <td class="px-md py-3"><span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">Completed</span></td>
                <td class="px-md py-3 text-body-md text-on-surface-muted tabular-nums">Dec 11, 2026</td>
                <td class="px-md py-3 text-right"><?php if (in_array(($currentUser['role'] ?? ''), ['admin', 'reviewer'], true)): ?><a href="index.php?page=quality-review" class="inline-flex px-3 py-1.5 rounded border border-outline-strong text-primary font-label text-label-sm hover:bg-primary-soft">View</a><?php endif; ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div id="empty-tasks-state" hidden class="p-2xl text-center flex flex-col items-center gap-sm">
          <span class="w-12 h-12 rounded-full bg-primary-soft text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">inbox</span>
          </span>
          <h3 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">No matching tasks found</h3>
          <p class="text-body-md text-on-surface-muted max-w-md" data-design-text-token="body-md">No tasks match your current search or filter criteria. Clear filters to view your full queue.</p>
          <button type="button" id="empty-reset-btn" class="mt-sm px-md py-sm rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Clear Filters</button>
        </div>
      </section>
    </main>
  </div>

  <!-- Logout Confirmation Dialog -->
  <dialog id="logout-dialog" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">Confirm Logout</h2>
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft hover:text-primary"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Are you sure you want to log out of EthioAI Lab?</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Cancel</button>
      <form action="<?= e(url('logout')) ?>" method="post"><?= csrf_field() ?><button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Logout</button></form>
    </footer>
  </dialog>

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
      document.getElementById('empty-reset-btn').addEventListener('click', resetAll);

      document.getElementById('user-menu-btn').addEventListener('click', function () {
        const dd = document.getElementById('user-menu-dropdown');
        dd.hidden = !dd.hidden;
      });
      document.getElementById('mobile-menu-btn').addEventListener('click', function () {
        const sb = document.getElementById('app-sidebar');
        sb.classList.toggle('hidden'); sb.classList.toggle('fixed'); sb.classList.toggle('inset-y-0'); sb.classList.toggle('left-0'); sb.classList.toggle('z-40');
      });
    })();
  </script>


</body></html>