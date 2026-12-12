<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'evaluation';
$pageTitle = 'AI Response Evaluation';
require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-7xl w-full mx-auto flex flex-col gap-lg">
      <div class="feature-notice">Preview workspace: pairwise selection and rubric scoring run locally in your browser; database submission is not yet connected.</div>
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
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>