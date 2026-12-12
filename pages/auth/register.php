<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration — EthioAI Lab</title>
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
<body class="bg-surface-subtle text-on-surface font-body antialiased min-h-[1024px] flex flex-col justify-between p-lg" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <header class="max-w-md w-full mx-auto pt-md">
    <a href="index.php?page=landing" class="inline-flex items-center gap-sm text-primary hover:opacity-80 transition-opacity">
      <div class="w-9 h-9 rounded bg-primary flex items-center justify-center shrink-0">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <rect x="3" y="3" width="8" height="8" rx="1.5" stroke="#FFFFFF" stroke-width="2"></rect>
          <rect x="13" y="3" width="8" height="8" rx="1.5" fill="#FFFFFF"></rect>
          <rect x="3" y="13" width="8" height="8" rx="1.5" fill="#FFFFFF" fill-opacity="0.4"></rect>
          <rect x="13" y="13" width="8" height="8" rx="1.5" stroke="#FFFFFF" stroke-width="2"></rect>
        </svg>
      </div>
      <span class="font-headline text-headline-md text-primary" data-design-text-token="headline-md">EthioAI Lab</span>
    </a>
  </header>

  <main class="max-w-md w-full mx-auto my-xl">
    <div class="bg-surface border border-outline rounded-lg p-xl flex flex-col gap-lg">
      <div>
        <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Create your account</h1>
        <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">
          Join the multilingual annotation and AI evaluation team.
        </p>
      </div>

      <form id="register-form" class="flex flex-col gap-md" novalidate>
        <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Full name</span>
          <input id="reg-name" type="text" required placeholder="Dawit Mekonnen" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change">
          <span id="reg-name-err" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Full name is required.</span>
        </label>

        <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Email address</span>
          <input id="reg-email" type="email" required placeholder="dawit@ethioailab.org" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change">
          <span id="reg-email-err" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Enter a valid email address.</span>
        </label>

        <label class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Preferred language</span>
          <select id="reg-lang" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
            <option value="am">Amharic (አማርኛ)</option>
            <option value="om">Afaan Oromo</option>
            <option value="en">English</option>
          </select>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
          <label class="flex flex-col gap-xs w-full">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Password</span>
            <input id="reg-pw" type="password" required minlength="8" placeholder="Min. 8 characters" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>

          <label class="flex flex-col gap-xs w-full">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm password</span>
            <input id="reg-pw2" type="password" required placeholder="Repeat password" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>
        </div>
        <span id="reg-pw-err" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Passwords must match and be at least 8 characters.</span>

        <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full mt-sm inline-flex items-center justify-center gap-sm px-md py-2.5 rounded bg-primary text-on-primary font-label text-label-lg border border-primary hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change cursor-pointer">
          <span id="reg-btn-text" data-design-text-token="label-lg">Register</span>
        </button>

        <div id="reg-status" class="hidden p-sm rounded bg-primary-soft border border-primary-muted text-primary text-label-md" role="status" data-design-text-token="label-md"></div>
      </form>

      <div class="pt-md border-t border-outline text-center">
        <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
          Already have an account?
          <a href="index.php?page=login" class="font-label text-label-lg text-primary hover:underline underline-offset-4 ml-xs" data-design-text-token="label-lg">Sign in</a>
        </p>
      </div>
    </div>
  </main>

  <footer class="max-w-md w-full mx-auto text-center pb-md">
    <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">EthioAI Lab • Multilingual AI Data Annotation &amp; Evaluation</p>
  </footer>

  <script>
    (function () {
      const form = document.getElementById('register-form');
      const nameEl = document.getElementById('reg-name');
      const emailEl = document.getElementById('reg-email');
      const pw1 = document.getElementById('reg-pw');
      const pw2 = document.getElementById('reg-pw2');
      const nameErr = document.getElementById('reg-name-err');
      const emailErr = document.getElementById('reg-email-err');
      const pwErr = document.getElementById('reg-pw-err');
      const statusBox = document.getElementById('reg-status');
      const btnText = document.getElementById('reg-btn-text');

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        nameErr.classList.add('hidden');
        emailErr.classList.add('hidden');
        pwErr.classList.add('hidden');
        statusBox.classList.add('hidden');

        let valid = true;
        if (!nameEl.value.trim()) { nameErr.classList.remove('hidden'); valid = false; }
        if (!emailEl.value.includes('@')) { emailErr.classList.remove('hidden'); valid = false; }
        if (pw1.value.length < 8 || pw1.value !== pw2.value) { pwErr.classList.remove('hidden'); valid = false; }
        if (!valid) return;

        btnText.textContent = 'Creating account...';
        setTimeout(function () {
          btnText.textContent = 'Register';
          statusBox.textContent = 'Account created for ' + nameEl.value.trim() + '. You can now sign in.';
          statusBox.classList.remove('hidden');
        }, 600);
      });
    })();
  </script>


</body></html>