<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EthioAI Lab — Multilingual AI Data Annotation &amp; Evaluation Platform</title>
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
<body class="bg-surface text-on-surface font-body antialiased min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <!-- Top Site Navigation -->
  <header class="bg-surface border-b border-outline sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-lg h-16 flex items-center justify-between gap-md">
      <a href="index.php?page=landing" class="flex items-center gap-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
        <div class="w-9 h-9 rounded bg-primary flex items-center justify-center shrink-0">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="3" width="8" height="8" rx="1.5" stroke="#FFFFFF" stroke-width="2"></rect>
            <rect x="13" y="3" width="8" height="8" rx="1.5" fill="#FFFFFF"></rect>
            <rect x="3" y="13" width="8" height="8" rx="1.5" fill="#FFFFFF" fill-opacity="0.4"></rect>
            <rect x="13" y="13" width="8" height="8" rx="1.5" stroke="#FFFFFF" stroke-width="2"></rect>
          </svg>
        </div>
        <span class="font-headline text-headline-sm text-primary" data-design-text-token="headline-sm">EthioAI Lab</span>
      </a>

      <nav class="hidden md:flex items-center gap-xl" aria-label="Primary">
        <a href="#features" class="font-label text-label-lg text-on-surface-muted hover:text-primary transition-colors duration-state-change" data-design-text-token="label-lg">Platform</a>
        <a href="#languages" class="font-label text-label-lg text-on-surface-muted hover:text-primary transition-colors duration-state-change" data-design-text-token="label-lg">Languages</a>
        <a href="#workflow" class="font-label text-label-lg text-on-surface-muted hover:text-primary transition-colors duration-state-change" data-design-text-token="label-lg">Quality Review</a>
      </nav>

      <div class="flex items-center gap-sm">
        <a href="index.php?page=login" class="px-md py-sm rounded font-label text-label-lg text-primary hover:bg-primary-soft transition-colors duration-state-change" data-design-text-token="label-lg">Log in</a>
        <a href="index.php?page=register" class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-colors duration-state-change" data-design-text-token="label-lg">Get Started</a>
      </div>
    </div>
  </header>

  <main class="flex-1">
    <!-- Hero Section -->
    <section class="bg-surface-subtle border-b border-outline py-2xl">
      <div class="max-w-7xl mx-auto px-lg grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
        <div class="lg:col-span-7 flex flex-col gap-lg">
          <div class="inline-flex items-center gap-sm px-3 py-1 rounded-full bg-primary-soft text-primary w-fit border border-primary-muted">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
            <span class="font-label text-label-sm" data-design-text-token="label-sm">Multilingual AI Data Annotation &amp; Evaluation</span>
          </div>

          <h1 class="font-headline text-display-hero-mobile md:text-display-hero text-primary text-balance" data-design-text-token="display-hero">
            Empowering Multilingual AI Data Quality
          </h1>

          <p class="text-body-lg text-on-surface-muted max-w-prose text-pretty" data-design-text-token="body-lg">
            EthioAI Lab is a unified annotation, audio transcription, and LLM evaluation workspace built for teams training reliable AI models across Amharic, Afaan Oromo, and English.
          </p>

          <div class="flex flex-wrap items-center gap-md pt-xs">
            <a href="index.php?page=register" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-sm px-lg py-3 rounded bg-primary text-on-primary font-label text-label-lg border border-primary hover:opacity-90 transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Get Started</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="index.php?page=dashboard" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-sm px-lg py-3 rounded bg-surface text-primary font-label text-label-lg border border-outline-strong hover:bg-primary-soft hover:border-primary transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Explore Platform</span>
            </a>
          </div>

          <div class="grid grid-cols-3 gap-lg pt-lg border-t border-outline max-w-lg">
            <div>
              <p class="font-headline text-headline-md text-primary tabular-nums" data-design-text-token="headline-md">98.4%</p>
              <p class="text-label-md text-on-surface-muted" data-design-text-token="label-md">Inter-annotator agreement</p>
            </div>
            <div>
              <p class="font-headline text-headline-md text-primary tabular-nums" data-design-text-token="headline-md">3 Languages</p>
              <p class="text-label-md text-on-surface-muted" data-design-text-token="label-md">Native script &amp; audio</p>
            </div>
            <div>
              <p class="font-headline text-headline-md text-primary tabular-nums" data-design-text-token="headline-md">6 Workflows</p>
              <p class="text-label-md text-on-surface-muted" data-design-text-token="label-md">Annotation to QA review</p>
            </div>
          </div>
        </div>

        <!-- Product Preview Card -->
        <div class="lg:col-span-5">
          <div class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
            <div class="flex items-center justify-between pb-md border-b border-outline">
              <div class="flex items-center gap-sm">
                <span class="font-mono text-mono-sm text-primary" data-design-text-token="mono-sm">EAI-4092</span>
                <span class="px-sm py-xs rounded bg-primary-soft text-primary font-label text-label-sm" data-design-text-token="label-sm">Amharic NER</span>
              </div>
              <span class="text-label-sm text-on-surface-muted tabular-nums" data-design-text-token="label-sm">99.1% QA Score</span>
            </div>

            <div class="bg-surface-subtle border border-outline rounded p-md flex flex-col gap-sm">
              <span class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Source Sample</span>
              <p class="text-body-md text-on-surface leading-relaxed" data-design-text-token="body-md">
                <span class="px-1.5 py-0.5 rounded bg-primary-soft text-primary font-medium border border-primary-muted">የኢትዮጵያ ንግድ ባንክ [ORG]</span>
                በ
                <span class="px-1.5 py-0.5 rounded bg-primary text-on-primary font-medium">አዲስ አበባ [LOC]</span>
                አዲስ የዲጂታል ክፍያ አገልግሎት ጀመረ።
              </p>
            </div>

            <div class="grid grid-cols-2 gap-sm">
              <div class="p-sm rounded border border-outline bg-surface">
                <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Entities Tagged</p>
                <p class="font-headline text-headline-sm text-primary tabular-nums mt-xs" data-design-text-token="headline-sm">2 Verified</p>
              </div>
              <div class="p-sm rounded border border-outline bg-surface">
                <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">Review Status</p>
                <p class="font-headline text-headline-sm text-primary mt-xs" data-design-text-token="headline-sm">Approved</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Feature Overview -->
    <section id="features" class="py-2xl bg-surface">
      <div class="max-w-7xl mx-auto px-lg">
        <div class="max-w-2xl mb-xl">
          <h2 class="font-headline text-headline-lg text-primary mb-sm" data-design-text-token="headline-lg">Built for High-Precision Linguistic Operations</h2>
          <p class="text-body-lg text-on-surface-muted" data-design-text-token="body-lg">
            Every annotation tool, evaluation rubric, and quality review queue lives in one consistent workspace.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg items-stretch">
          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <span class="w-10 h-10 rounded bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">text_fields</span>
            </span>
            <h3 class="font-headline text-headline-sm text-on-surface mt-xs" data-design-text-token="headline-sm">Text &amp; Entity Annotation</h3>
            <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
              Two-column span highlighting for Ge&#39;ez and Latin scripts with structured categories for Person, Location, Organization, and Date.
            </p>
          </article>

          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <span class="w-10 h-10 rounded bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">graphic_eq</span>
            </span>
            <h3 class="font-headline text-headline-sm text-on-surface mt-xs" data-design-text-token="headline-sm">Audio Transcription</h3>
            <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
              Precision playback controls with variable speed, skip intervals, and distraction-free transcription editors for speech datasets.
            </p>
          </article>

          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <span class="w-10 h-10 rounded bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">compare</span>
            </span>
            <h3 class="font-headline text-headline-sm text-on-surface mt-xs" data-design-text-token="headline-sm">AI Response Evaluation</h3>
            <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
              Side-by-side Response A and Response B comparison scored on Accuracy, Relevance, Completeness, and Language Quality.
            </p>
          </article>

          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <span class="w-10 h-10 rounded bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">sentiment_satisfied</span>
            </span>
            <h3 class="font-headline text-headline-sm text-on-surface mt-xs" data-design-text-token="headline-sm">Sentiment Classification</h3>
            <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
              Structured Positive, Negative, and Neutral labeling paired with annotator confidence levels and rationale notes.
            </p>
          </article>

          <article id="workflow" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <span class="w-10 h-10 rounded bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fact_check</span>
            </span>
            <h3 class="font-headline text-headline-sm text-on-surface mt-xs" data-design-text-token="headline-sm">Quality Review</h3>
            <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
              Dedicated reviewer queue to inspect original content against submitted annotations, approve work, or request corrections.
            </p>
          </article>

          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-sm h-full">
            <span class="w-10 h-10 rounded bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">admin_panel_settings</span>
            </span>
            <h3 class="font-headline text-headline-sm text-on-surface mt-xs" data-design-text-token="headline-sm">Dataset &amp; Team Governance</h3>
            <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
              Centralized admin oversight for annotator allocation, dataset progress, accuracy benchmarks, and exportable reports.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- Supported Languages -->
    <section id="languages" class="py-2xl bg-surface-subtle border-t border-outline">
      <div class="max-w-7xl mx-auto px-lg">
        <div class="max-w-2xl mb-xl">
          <h2 class="font-headline text-headline-lg text-primary mb-sm" data-design-text-token="headline-lg">Supported Languages</h2>
          <p class="text-body-lg text-on-surface-muted" data-design-text-token="body-lg">
            Purpose-built tokenization, typography, and native reviewer workflows for three core languages.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md h-full">
            <div class="flex items-center justify-between">
              <h3 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">Amharic</h3>
              <span class="px-sm py-xs rounded bg-primary-soft text-primary font-mono text-mono-sm" data-design-text-token="mono-sm">am-ET</span>
            </div>
            <p class="text-body-md text-on-surface" data-design-text-token="body-md">አማርኛ — Full Ge&#39;ez script support for NER, sentiment, transcription, and LLM evaluation.</p>
            <p class="text-label-md text-on-surface-muted mt-auto pt-md border-t border-outline tabular-nums" data-design-text-token="label-md">42,800+ annotated items</p>
          </article>

          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md h-full">
            <div class="flex items-center justify-between">
              <h3 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">Afaan Oromo</h3>
              <span class="px-sm py-xs rounded bg-primary-soft text-primary font-mono text-mono-sm" data-design-text-token="mono-sm">om-ET</span>
            </div>
            <p class="text-body-md text-on-surface" data-design-text-token="body-md">Qubee Afaan Oromoo — Dedicated morphological and dialect-aware annotation pipelines.</p>
            <p class="text-label-md text-on-surface-muted mt-auto pt-md border-t border-outline tabular-nums" data-design-text-token="label-md">38,450+ annotated items</p>
          </article>

          <article class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md h-full">
            <div class="flex items-center justify-between">
              <h3 class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">English</h3>
              <span class="px-sm py-xs rounded bg-primary-soft text-primary font-mono text-mono-sm" data-design-text-token="mono-sm">en-US</span>
            </div>
            <p class="text-body-md text-on-surface" data-design-text-token="body-md">Cross-lingual alignment, prompt evaluation, and benchmark verification datasets.</p>
            <p class="text-label-md text-on-surface-muted mt-auto pt-md border-t border-outline tabular-nums" data-design-text-token="label-md">51,200+ annotated items</p>
          </article>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-primary text-on-primary py-xl border-t border-primary">
    <div class="max-w-7xl mx-auto px-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-lg">
      <div class="flex items-center gap-sm">
        <div class="w-8 h-8 rounded bg-surface flex items-center justify-center shrink-0">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="3" width="8" height="8" rx="1.5" stroke="#1E3A5F" stroke-width="2.5"></rect>
            <rect x="13" y="3" width="8" height="8" rx="1.5" fill="#1E3A5F"></rect>
            <rect x="3" y="13" width="8" height="8" rx="1.5" fill="#1E3A5F" fill-opacity="0.35"></rect>
            <rect x="13" y="13" width="8" height="8" rx="1.5" stroke="#1E3A5F" stroke-width="2.5"></rect>
          </svg>
        </div>
        <div>
          <p class="font-headline text-headline-sm text-on-primary" data-design-text-token="headline-sm">EthioAI Lab</p>
          <p class="text-label-sm text-on-primary/80" data-design-text-token="label-sm">Multilingual AI Data Annotation &amp; Evaluation Platform</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-lg text-label-md text-on-primary/90">
        <a href="index.php?page=login" class="hover:text-on-primary underline-offset-4 hover:underline" data-design-text-token="label-md">Annotator Login</a>
        <a href="index.php?page=register" class="hover:text-on-primary underline-offset-4 hover:underline" data-design-text-token="label-md">Create Account</a>
        <a href="index.php?page=dashboard" class="hover:text-on-primary underline-offset-4 hover:underline" data-design-text-token="label-md">Workspace</a>
        <span class="text-label-sm text-on-primary/70" data-design-text-token="label-sm">© 2026 EthioAI Lab</span>
      </div>
    </div>
  </footer>



</body></html>