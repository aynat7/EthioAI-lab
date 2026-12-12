<?php require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; $currentUser = require_authentication(); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Text Annotation — EthioAI Lab</title>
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
        <a href="index.php?page=dashboard" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">dashboard</span><span>Overview</span></a>
        <a href="index.php?page=tasks" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">assignment</span><span>My Tasks</span></a>
        <a href="index.php?page=text-annotation" class="flex items-center gap-3 px-3 py-2 rounded bg-primary-soft text-primary font-label text-label-lg" aria-current="page"><span class="material-symbols-outlined text-[20px]">text_fields</span><span>Text Annotation</span></a>
        <a href="index.php?page=audio-transcription" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">graphic_eq</span><span>Audio Transcription</span></a>
        <a href="index.php?page=sentiment-analysis" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">sentiment_satisfied</span><span>Sentiment Analysis</span></a>
        <a href="index.php?page=named-entity" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">label</span><span>Named Entity Recognition</span></a>
        <a href="index.php?page=evaluation" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">compare</span><span>AI Response Evaluation</span></a>
        <?php if (in_array(($currentUser['role'] ?? ''), ['admin', 'reviewer'], true)): ?><a href="index.php?page=quality-review" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">fact_check</span><span>Quality Review</span></a><?php endif; ?>
        <a href="index.php?page=performance" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">bar_chart</span><span>Performance</span></a>
        <a href="index.php?page=profile" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">person</span><span>Profile</span></a>
        <a href="index.php?page=profile" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">settings</span><span>Settings</span></a>
      </nav>
    </div>

    <div class="p-md border-t border-outline">
      <button type="button" onclick="document.getElementById(&#39;logout-dialog&#39;).showModal()" class="w-full flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span>Logout</span></button>
    </div>
  </aside>

  <!-- Main Shell -->
  <div class="flex-1 flex flex-col min-w-0 min-h-[1024px]" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <header class="h-16 bg-surface border-b border-outline px-lg flex items-center justify-between gap-md sticky top-0 z-20">
      <div class="flex items-center gap-md min-w-0">
        <button type="button" id="mobile-menu-btn" aria-label="Open navigation menu" class="lg:hidden p-sm rounded border border-outline text-primary hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">menu</span></button>
        <div class="flex flex-col min-w-0">
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-label-sm text-on-surface-muted">
            <span>EthioAI Lab</span><span aria-hidden="true">/</span><span class="text-primary">Text Annotation</span>
          </nav>
          <h1 class="font-headline text-headline-sm text-on-surface truncate" data-design-text-token="headline-sm">Text Annotation Workspace</h1>
        </div>
      </div>

      <div class="flex items-center gap-md">
        <div class="hidden md:flex relative items-center w-64">
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none">search</span>
          <input type="search" placeholder="Search tasks or IDs..." class="w-full pl-9 pr-3 py-1.5 rounded border border-outline bg-surface-subtle text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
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
            <?php if (($currentUser['role'] ?? '') === 'admin'): ?><a href="index.php?page=admin" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Admin Dashboard</a><?php endif; ?>
            <button type="button" onclick="document.getElementById(&#39;logout-dialog&#39;).showModal()" class="w-full text-left px-md py-sm text-body-md text-primary hover:bg-primary-soft border-t border-outline">Logout</button>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Two-Column Content -->
    <main class="flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-lg">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <div class="flex items-center gap-sm">
            <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded" data-design-text-token="mono-sm">EAI-4110</span>
            <span class="text-label-md text-on-surface-muted" data-design-text-token="label-md">Civic &amp; Economic Corpus • Item 4 of 25</span>
          </div>
          <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg">Clause &amp; Topic Annotation</h2>
        </div>

        <div class="flex items-center gap-sm">
          <button type="button" id="save-draft-btn" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft transition-colors duration-state-change">Save Draft</button>
          <button type="button" onclick="document.getElementById(&#39;submit-dialog&#39;).showModal()" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Submit Annotation</button>
        </div>
      </div>

      <div id="text-status-banner" hidden class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"></div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
        <!-- Left Section: Original Text & Language Information -->
        <section class="lg:col-span-6 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
          <div class="flex items-center justify-between pb-md border-b border-outline">
            <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Original Text</h3>
            <div class="flex items-center gap-sm">
              <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm" data-design-text-token="label-sm">Amharic (am-ET)</span>
              <span class="px-sm py-xs rounded border border-outline text-on-surface-muted font-label text-label-sm" data-design-text-token="label-sm">News Domain</span>
            </div>
          </div>

          <div class="bg-surface-subtle border border-outline rounded p-lg">
            <p class="text-body-lg text-on-surface leading-relaxed" data-design-text-token="body-lg">
              <span class="phrase-token cursor-pointer px-1 rounded bg-primary text-on-primary font-medium" data-phrase="የኢትዮጵያ ንግድ ባንክ">የኢትዮጵያ ንግድ ባንክ</span>
              <span class="phrase-token cursor-pointer px-1 rounded hover:bg-primary-soft" data-phrase="በአዲስ አበባ ከተማ">በአዲስ አበባ ከተማ</span>
              <span class="phrase-token cursor-pointer px-1 rounded bg-primary-soft text-primary border border-primary-muted font-medium" data-phrase="አዲስ የዲጂታል ክፍያ አገልግሎት">አዲስ የዲጂታል ክፍያ አገልግሎት</span>
              <span class="phrase-token cursor-pointer px-1 rounded hover:bg-primary-soft" data-phrase="በይፋ ጀመረ።">በይፋ ጀመረ።</span>
              <span class="phrase-token cursor-pointer px-1 rounded hover:bg-primary-soft" data-phrase="ይህ አገልግሎት አነስተኛ ነጋዴዎችን">ይህ አገልግሎት አነስተኛ ነጋዴዎችን</span>
              <span class="phrase-token cursor-pointer px-1 rounded hover:bg-primary-soft" data-phrase="በፍጥነት ለማገልገል ያለመ ነው።">በፍጥነት ለማገልገል ያለመ ነው።</span>
            </p>
          </div>

          <div class="grid grid-cols-2 gap-md pt-sm border-t border-outline">
            <div>
              <p class="text-label-sm text-on-surface-muted">Script &amp; Encoding</p>
              <p class="font-label text-label-md text-on-surface mt-xs">Ethiopic (Ge&#39;ez) • UTF-8</p>
            </div>
            <div>
              <p class="text-label-sm text-on-surface-muted">Reference Translation</p>
              <p class="text-body-md text-on-surface-muted mt-xs">Commercial Bank of Ethiopia officially launched a new digital payment service in Addis Ababa.</p>
            </div>
          </div>
        </section>

        <!-- Right Section: Annotation Workspace -->
        <section class="lg:col-span-6 bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
          <div class="pb-md border-b border-outline">
            <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Annotation Workspace</h3>
            <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">Click any phrase on the left to toggle selection, then assign an annotation category.</p>
          </div>

          <div class="flex flex-col gap-sm">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Annotation Categories</span>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-sm" id="category-buttons">
              <button type="button" data-cat="Institution" class="cat-btn px-3 py-2 rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md text-left">Institution</button>
              <button type="button" data-cat="Product / Service" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Product / Service</button>
              <button type="button" data-cat="Location" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Location</button>
              <button type="button" data-cat="Action / Event" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Action / Event</button>
              <button type="button" data-cat="Beneficiary" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Beneficiary</button>
              <button type="button" data-cat="Temporal" class="cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left">Temporal</button>
            </div>
          </div>

          <div class="flex flex-col gap-sm">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Selected Spans</span>
            <div id="selected-spans-list" class="divide-y divide-outline border border-outline rounded bg-surface-subtle">
              <div class="p-3 flex items-center justify-between gap-sm">
                <div>
                  <p class="text-body-md font-medium text-on-surface">የኢትዮጵያ ንግድ ባንክ</p>
                  <p class="text-label-sm text-on-surface-muted">Category: Institution</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">Active</span>
              </div>
              <div class="p-3 flex items-center justify-between gap-sm">
                <div>
                  <p class="text-body-md font-medium text-on-surface">አዲስ የዲጂታል ክፍያ አገልግሎት</p>
                  <p class="text-label-sm text-on-surface-muted">Category: Product / Service</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-primary-soft text-primary text-label-sm font-label">Tagged</span>
              </div>
            </div>
          </div>

          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Annotator Notes</span>
            <textarea rows="3" placeholder="Add context on dialect or ambiguous span boundaries..." class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
          </label>
        </section>
      </div>
    </main>
  </div>

  <!-- Submit Confirmation Dialog -->
  <dialog id="submit-dialog" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface">Submit Text Annotation?</h2>
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft hover:text-primary"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Task EAI-4110 will be locked and sent to Quality Review.</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Cancel</button>
      <button type="button" id="confirm-submit-btn" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Confirm Submit</button>
    </footer>
  </dialog>

  <!-- Logout Dialog -->
  <dialog id="logout-dialog" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface">Confirm Logout</h2>
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Are you sure you want to log out of EthioAI Lab?</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button>
      <form action="<?= e(url('logout')) ?>" method="post"><?= csrf_field() ?><button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg">Logout</button></form>
    </footer>
  </dialog>

  <script>
    (function () {
      let activeCategory = 'Institution';
      const statusBanner = document.getElementById('text-status-banner');

      document.querySelectorAll('.cat-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.cat-btn').forEach(function (b) {
            b.className = 'cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left';
          });
          btn.className = 'cat-btn px-3 py-2 rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md text-left';
          activeCategory = btn.dataset.cat;
        });
      });

      document.querySelectorAll('.phrase-token').forEach(function (span) {
        span.addEventListener('click', function () {
          const isSelected = span.classList.contains('bg-primary');
          if (isSelected) {
            span.className = 'phrase-token cursor-pointer px-1 rounded hover:bg-primary-soft';
          } else {
            span.className = 'phrase-token cursor-pointer px-1 rounded bg-primary text-on-primary font-medium';
          }
        });
      });

      document.getElementById('save-draft-btn').addEventListener('click', function () {
        statusBanner.textContent = 'Draft saved locally for EAI-4110.';
        statusBanner.hidden = false;
      });

      document.getElementById('confirm-submit-btn').addEventListener('click', function () {
        document.getElementById('submit-dialog').close();
        statusBanner.textContent = 'Annotation submitted to Quality Review queue.';
        statusBanner.hidden = false;
      });

      document.getElementById('user-menu-btn').addEventListener('click', function () {
        const dd = document.getElementById('user-menu-dropdown'); dd.hidden = !dd.hidden;
      });
      document.getElementById('mobile-menu-btn').addEventListener('click', function () {
        const sb = document.getElementById('app-sidebar');
        sb.classList.toggle('hidden'); sb.classList.toggle('fixed'); sb.classList.toggle('inset-y-0'); sb.classList.toggle('left-0'); sb.classList.toggle('z-40');
      });
    })();
  </script>


</body></html>