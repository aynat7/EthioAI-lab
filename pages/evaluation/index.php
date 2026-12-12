<?php require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; $currentUser = require_authentication(); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Response Evaluation — EthioAI Lab</title>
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
        <a href="index.php?page=evaluation" class="flex items-center gap-3 px-3 py-2 rounded bg-primary-soft text-primary font-label text-label-lg" aria-current="page"><span class="material-symbols-outlined text-[20px]">compare</span><span>AI Response Evaluation</span></a>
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
          <nav aria-label="Breadcrumb" class="flex items-center gap-xs text-label-sm text-on-surface-muted"><span>EthioAI Lab</span><span aria-hidden="true">/</span><span class="text-primary">AI Response Evaluation</span></nav>
          <h1 class="font-headline text-headline-sm text-on-surface truncate">AI Response Evaluation</h1>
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

    <main class="flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-lg">
      <div>
        <div class="flex items-center gap-sm">
          <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded">EAI-4115</span>
          <span class="text-label-md text-on-surface-muted">English &amp; Ethiopian Context • Pairwise LLM Evaluation</span>
        </div>
        <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg">Compare Model Responses</h2>
      </div>

      <div id="eval-status" hidden class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"></div>

      <!-- User Question -->
      <section class="bg-surface border border-outline rounded-lg p-lg">
        <span class="font-label text-label-md text-on-surface-muted">User Question</span>
        <p class="font-headline text-headline-sm text-on-surface mt-xs">
          How does Ethiopia&#39;s coffee washing process differ from dry natural processing, and which regions are known for each?
        </p>
      </section>

      <!-- Response A and Response B -->
      <section class="grid grid-cols-1 lg:grid-cols-2 gap-lg items-stretch">
        <article id="card-resp-a" class="bg-surface border-2 border-primary bg-primary-soft/15 rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer">
          <div class="flex flex-col gap-sm">
            <div class="flex items-center justify-between pb-sm border-b border-outline">
              <span class="font-headline text-headline-sm text-primary">Response A</span>
              <span id="badge-resp-a" class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">Selected Better</span>
            </div>
            <p class="text-body-md text-on-surface leading-relaxed">
              In Ethiopia, washed processing removes the outer cherry skin and mucilage using fermentation and clean water before drying on raised beds, producing bright acidity and floral clarity—characteristic of Yirgacheffe and Sidama. Natural (dry) processing dries the whole cherry intact in the sun for 2–4 weeks, yielding heavier body and berry notes, widely practiced in Harrar and Guji.
            </p>
          </div>
          <div class="pt-sm border-t border-outline text-label-sm text-on-surface-muted">Length: 62 words • Citations: Regional accuracy verified</div>
        </article>

        <article id="card-resp-b" class="bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer hover:border-primary">
          <div class="flex flex-col gap-sm">
            <div class="flex items-center justify-between pb-sm border-b border-outline">
              <span class="font-headline text-headline-sm text-on-surface">Response B</span>
              <span id="badge-resp-b" class="px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label">Click to Select</span>
            </div>
            <p class="text-body-md text-on-surface leading-relaxed">
              Washed coffee uses water to clean the beans after harvest, while natural coffee is dried without water. Both methods are used in Ethiopia to prepare coffee for export. Washed coffee is usually lighter in flavor and natural coffee is sweeter.
            </p>
          </div>
          <div class="pt-sm border-t border-outline text-label-sm text-on-surface-muted">Length: 39 words • Missing regional details</div>
        </article>
      </section>

      <!-- Evaluation Criteria & Explanation -->
      <form id="eval-form" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
        <h3 class="font-headline text-headline-md text-on-surface">Evaluation Criteria (1–5 Scale)</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Accuracy</span>
            <select class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
              <option>5 — Completely accurate</option>
              <option>4 — Minor omissions</option>
              <option>3 — Partially accurate</option>
              <option>2 — Major errors</option>
              <option>1 — Inaccurate</option>
            </select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Relevance</span>
            <select class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
              <option>5 — Directly answers prompt</option>
              <option>4 — Mostly relevant</option>
              <option>3 — Somewhat relevant</option>
              <option>2 — Off-topic parts</option>
              <option>1 — Irrelevant</option>
            </select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Completeness</span>
            <select class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
              <option>5 — Thorough coverage</option>
              <option>4 — Good coverage</option>
              <option>3 — Missing nuances</option>
              <option>2 — Incomplete</option>
              <option>1 — Stub only</option>
            </select>
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Language Quality</span>
            <select class="px-3 py-2 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
              <option>5 — Natural &amp; clear</option>
              <option>4 — Minor phrasing issues</option>
              <option>3 — Understandable</option>
              <option>2 — Awkward grammar</option>
              <option>1 — Unreadable</option>
            </select>
          </label>
        </div>

        <label class="flex flex-col gap-xs">
          <span class="font-label text-label-md text-on-surface">Explanation</span>
          <textarea rows="3" required class="w-full p-3 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">Response A explains both processing techniques accurately and correctly identifies Yirgacheffe, Sidama, Harrar, and Guji, whereas Response B omits regional context.</textarea>
        </label>

        <div class="flex items-center justify-end gap-sm pt-md border-t border-outline">
          <button type="submit" class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Submit Evaluation</button>
        </div>
      </form>
    </main>
  </div>

  <dialog id="logout-dialog" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between"><h2 class="font-headline text-headline-sm text-on-surface">Confirm Logout</h2><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button></header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Are you sure you want to log out of EthioAI Lab?</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm"><button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button><form action="<?= e(url('logout')) ?>" method="post"><?= csrf_field() ?><button type="submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg">Logout</button></form></footer>
  </dialog>

  <script>
    (function () {
      let chosen = 'Response A';
      const cardA = document.getElementById('card-resp-a');
      const cardB = document.getElementById('card-resp-b');
      const badgeA = document.getElementById('badge-resp-a');
      const badgeB = document.getElementById('badge-resp-b');

      function selectCard(which) {
        chosen = which;
        if (which === 'Response A') {
          cardA.className = 'bg-surface border-2 border-primary bg-primary-soft/15 rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer';
          badgeA.className = 'px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label'; badgeA.textContent = 'Selected Better';
          cardB.className = 'bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer hover:border-primary';
          badgeB.className = 'px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label'; badgeB.textContent = 'Click to Select';
        } else {
          cardB.className = 'bg-surface border-2 border-primary bg-primary-soft/15 rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer';
          badgeB.className = 'px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label'; badgeB.textContent = 'Selected Better';
          cardA.className = 'bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer hover:border-primary';
          badgeA.className = 'px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label'; badgeA.textContent = 'Click to Select';
        }
      }

      cardA.addEventListener('click', function () { selectCard('Response A'); });
      cardB.addEventListener('click', function () { selectCard('Response B'); });

      document.getElementById('eval-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const st = document.getElementById('eval-status');
        st.textContent = 'Evaluation submitted: ' + chosen + ' selected as preferred response.';
        st.hidden = false;
      });

      document.getElementById('user-menu-btn').addEventListener('click', function () { const dd = document.getElementById('user-menu-dropdown'); dd.hidden = !dd.hidden; });
      document.getElementById('mobile-menu-btn').addEventListener('click', function () {
        const sb = document.getElementById('app-sidebar');
        sb.classList.toggle('hidden'); sb.classList.toggle('fixed'); sb.classList.toggle('inset-y-0'); sb.classList.toggle('left-0'); sb.classList.toggle('z-40');
      });
    })();
  </script>


</body></html>