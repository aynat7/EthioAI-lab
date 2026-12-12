<?php require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; $currentUser = require_authentication(); ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Audio Transcription — EthioAI Lab</title>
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
        <a href="index.php?page=text-annotation" class="flex items-center gap-3 px-3 py-2 rounded text-on-surface-muted hover:bg-primary-soft/50 hover:text-primary font-label text-label-lg transition-colors duration-state-change"><span class="material-symbols-outlined text-[20px]">text_fields</span><span>Text Annotation</span></a>
        <a href="index.php?page=audio-transcription" class="flex items-center gap-3 px-3 py-2 rounded bg-primary-soft text-primary font-label text-label-lg" aria-current="page"><span class="material-symbols-outlined text-[20px]">graphic_eq</span><span>Audio Transcription</span></a>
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
            <span>EthioAI Lab</span><span aria-hidden="true">/</span><span class="text-primary">Audio Transcription</span>
          </nav>
          <h1 class="font-headline text-headline-sm text-on-surface truncate" data-design-text-token="headline-sm">Audio Transcription Workspace</h1>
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

    <main class="flex-1 p-lg lg:p-xl max-w-6xl w-full mx-auto flex flex-col gap-lg">
      <!-- Header & Actions -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
          <div class="flex items-center gap-sm">
            <span class="font-mono text-mono-sm text-primary bg-primary-soft px-2 py-0.5 rounded">EAI-4112</span>
            <span class="text-label-md text-on-surface-muted">oromo_agri_radio_04.wav • 16kHz Mono • 03:42</span>
          </div>
          <h2 class="font-headline text-headline-lg text-primary mt-xs" data-design-text-token="headline-lg">Speech-to-Text Transcription</h2>
        </div>

        <div class="flex items-center gap-sm">
          <button type="button" id="audio-save-btn" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Save Draft</button>
          <button type="button" onclick="document.getElementById(&#39;audio-submit-dialog&#39;).showModal()" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Submit Transcription</button>
        </div>
      </div>

      <div id="audio-status-banner" hidden class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"></div>

      <!-- Large Audio Player Card -->
      <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md pb-md border-b border-outline">
          <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">audio_file</span>
            <div>
              <p class="font-headline text-headline-sm text-on-surface">Agricultural Advisory Broadcast</p>
              <p class="text-label-md text-on-surface-muted">Speaker 1 (Host) • Clean studio recording</p>
            </div>
          </div>

          <div class="flex items-center gap-md">
            <label class="flex items-center gap-sm">
              <span class="font-label text-label-md text-on-surface-muted">Language:</span>
              <select class="px-3 py-1.5 rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
                <option selected>Afaan Oromo</option>
                <option>Amharic</option>
                <option>English</option>
              </select>
            </label>
          </div>
        </div>

        <!-- Waveform Bar -->
        <div class="bg-surface-subtle border border-outline rounded p-md flex flex-col gap-sm">
          <div class="flex items-end justify-between gap-1 h-16 px-sm" aria-hidden="true">
            <div class="w-1.5 bg-primary rounded-full" style="height: 40%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 75%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 55%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 90%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 60%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 85%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 45%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 70%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 95%;"></div>
            <div class="w-1.5 bg-primary rounded-full" style="height: 50%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 65%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 40%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 80%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 55%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 70%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 35%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 60%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 85%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 45%;"></div>
            <div class="w-1.5 bg-primary-muted rounded-full" style="height: 50%;"></div>
          </div>

          <input id="audio-scrubber" type="range" min="0" max="222" value="84" aria-label="Audio playback position" class="w-full accent-primary cursor-pointer">

          <div class="flex items-center justify-between text-mono-sm font-mono text-on-surface-muted tabular-nums">
            <span id="current-time">01:24</span>
            <span>03:42</span>
          </div>
        </div>

        <!-- Transport & Speed Controls -->
        <div class="flex flex-wrap items-center justify-between gap-md">
          <div class="flex items-center gap-sm">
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
          </div>

          <div class="flex items-center gap-xs">
            <span class="font-label text-label-md text-on-surface-muted mr-xs">Speed:</span>
            <button type="button" class="speed-btn px-2.5 py-1 rounded border border-outline-strong text-on-surface font-mono text-mono-sm hover:bg-primary-soft">0.75x</button>
            <button type="button" class="speed-btn px-2.5 py-1 rounded border-2 border-primary bg-primary-soft text-primary font-mono text-mono-sm font-semibold">1.0x</button>
            <button type="button" class="speed-btn px-2.5 py-1 rounded border border-outline-strong text-on-surface font-mono text-mono-sm hover:bg-primary-soft">1.25x</button>
            <button type="button" class="speed-btn px-2.5 py-1 rounded border border-outline-strong text-on-surface font-mono text-mono-sm hover:bg-primary-soft">1.5x</button>
          </div>
        </div>
      </section>

      <!-- Large Transcription Editor -->
      <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
        <div class="flex items-center justify-between">
          <h3 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Transcription Editor</h3>
          <span class="text-label-md text-on-surface-muted tabular-nums" id="word-count">19 words</span>
        </div>

        <textarea id="transcription-editor" rows="8" class="w-full p-md rounded border border-outline-strong bg-surface text-body-lg text-on-surface leading-relaxed focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">Qonnaan bultoonni naannoo Oromiyaa bara kana sanyii filatamaa fayyadamuun oomisha isaanii dabaluuf qophii gahaa taasisaa jiru.</textarea>
      </section>
    </main>
  </div>

  <!-- Submit Confirmation Dialog -->
  <dialog id="audio-submit-dialog" class="rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface">Submit Transcription?</h2>
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <div class="p-lg"><p class="text-body-md text-on-surface-muted">Confirm that your Afaan Oromo transcription matches the audio segment before sending to Quality Review.</p></div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex items-center justify-end gap-sm">
      <button type="button" onclick="this.closest(&#39;dialog&#39;).close()" class="px-md py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg">Cancel</button>
      <button type="button" id="confirm-audio-submit" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg">Confirm Submit</button>
    </footer>
  </dialog>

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
      const scrubber = document.getElementById('audio-scrubber');
      const timeDisplay = document.getElementById('current-time');
      const playBtn = document.getElementById('play-pause-btn');
      const playIcon = document.getElementById('play-icon');
      const playLabel = document.getElementById('play-label');
      const editor = document.getElementById('transcription-editor');
      const wordCount = document.getElementById('word-count');
      const banner = document.getElementById('audio-status-banner');
      let playing = false;

      function fmt(sec) {
        const m = String(Math.floor(sec / 60)).padStart(2, '0');
        const s = String(sec % 60).padStart(2, '0');
        return m + ':' + s;
      }

      scrubber.addEventListener('input', function () {
        timeDisplay.textContent = fmt(Number(scrubber.value));
      });

      document.getElementById('rewind-btn').addEventListener('click', function () {
        scrubber.value = Math.max(0, Number(scrubber.value) - 10);
        timeDisplay.textContent = fmt(Number(scrubber.value));
      });

      document.getElementById('forward-btn').addEventListener('click', function () {
        scrubber.value = Math.min(222, Number(scrubber.value) + 10);
        timeDisplay.textContent = fmt(Number(scrubber.value));
      });

      playBtn.addEventListener('click', function () {
        playing = !playing;
        playIcon.textContent = playing ? 'pause' : 'play_arrow';
        playLabel.textContent = playing ? 'Pause' : 'Play';
      });

      document.querySelectorAll('.speed-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.speed-btn').forEach(function (b) {
            b.className = 'speed-btn px-2.5 py-1 rounded border border-outline-strong text-on-surface font-mono text-mono-sm hover:bg-primary-soft';
          });
          btn.className = 'speed-btn px-2.5 py-1 rounded border-2 border-primary bg-primary-soft text-primary font-mono text-mono-sm font-semibold';
        });
      });

      editor.addEventListener('input', function () {
        const words = editor.value.trim() ? editor.value.trim().split(/\s+/).length : 0;
        wordCount.textContent = words + (words === 1 ? ' word' : ' words');
      });

      document.getElementById('audio-save-btn').addEventListener('click', function () {
        banner.textContent = 'Transcription draft saved.';
        banner.hidden = false;
      });
      document.getElementById('confirm-audio-submit').addEventListener('click', function () {
        document.getElementById('audio-submit-dialog').close();
        banner.textContent = 'Transcription submitted to Quality Review.';
        banner.hidden = false;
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