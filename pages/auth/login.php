<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
if (!empty($_SESSION['user_id'])) { redirect('dashboard'); }
$loginError = flash('login_error');
$loginSuccess = flash('success');
$pageTitle = 'Login';
require dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="min-h-screen flex flex-col justify-between p-lg bg-surface-subtle text-on-surface">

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
        <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Sign in to your workspace</h1>
        <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">
          Enter your annotator or reviewer credentials to continue.
        </p>
      </div>

      <form id="login-form" action="<?= e(url('login')) ?>" method="post" class="flex flex-col gap-md">
        <?= csrf_field() ?>
        <?php if ($loginError): ?><div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary text-label-md" role="alert"><?= e($loginError) ?></div><?php endif; ?>
        <?php if ($loginSuccess): ?><div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary text-label-md" role="status"><?= e($loginSuccess) ?></div><?php endif; ?>
        <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Email address</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none" aria-hidden="true">mail</span>
            <input id="login-email" name="email" type="email" required placeholder="selamawit@ethioailab.org" autocomplete="email" class="w-full pl-10 pr-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change">
          </div>
          <span id="email-error" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Please enter a valid work email address.</span>
        </label>

        <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="password" class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Password</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 pointer-events-none" aria-hidden="true">lock</span>
            <input id="login-password" name="password" type="password" required minlength="6" placeholder="Enter your password" autocomplete="current-password" class="w-full pl-10 pr-10 py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change">
            <button type="button" id="toggle-pw" aria-label="Toggle password visibility" class="absolute right-3 text-on-surface-muted hover:text-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
            </button>
          </div>
          <span id="password-error" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Password must be at least 6 characters.</span>
        </label>

        <div class="flex items-center justify-end gap-sm pt-xs">
          <button type="button" id="forgot-link" data-dialog-open="forgot-dialog" class="font-label text-label-md text-primary hover:underline underline-offset-4" data-design-text-token="label-md">Forgot password?</button>
        </div>

        <button id="login-submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full mt-sm inline-flex items-center justify-center gap-sm px-md py-2.5 rounded bg-primary text-on-primary font-label text-label-lg border border-primary hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change cursor-pointer">
          <span id="login-btn-text" data-design-text-token="label-lg">Login</span>
        </button>

        <div id="login-status" class="hidden p-sm rounded bg-primary-soft border border-primary-muted text-primary text-label-md" role="status" data-design-text-token="label-md"></div>
      </form>

      <div class="pt-md border-t border-outline text-center">
        <p class="text-body-md text-on-surface-muted" data-design-text-token="body-md">
          New to EthioAI Lab?
          <a href="index.php?page=register" class="font-label text-label-lg text-primary hover:underline underline-offset-4 ml-xs" data-design-text-token="label-lg">Create an account</a>
        </p>
      </div>
    </div>
  </main>

  <footer class="max-w-md w-full mx-auto text-center pb-md">
    <p class="text-label-sm text-on-surface-muted" data-design-text-token="label-sm">EthioAI Lab • Amharic, Afaan Oromo &amp; English Data Platform</p>
  </footer>
</div>

  <dialog id="forgot-dialog" class="dialog-panel rounded-lg border border-outline bg-surface p-0 max-w-md w-full text-on-surface backdrop:bg-primary/40">
    <header class="px-lg py-md border-b border-outline flex items-center justify-between">
      <h2 class="font-headline text-headline-sm text-on-surface">Password Reset</h2>
      <button type="button" data-dialog-close aria-label="Close dialog" class="p-xs rounded text-on-surface-muted hover:bg-primary-soft hover:text-primary"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </header>
    <div class="p-lg">
      <p class="text-body-md text-on-surface-muted">Self-service password reset is not yet available. Please contact your EthioAI Lab administrator to reset your account credentials.</p>
    </div>
    <footer class="px-lg py-md bg-surface-subtle border-t border-outline flex justify-end">
      <button type="button" data-dialog-close class="px-md py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Close</button>
    </footer>
  </dialog>

  <script>
    (function () {
      const toggleBtn = document.getElementById('toggle-pw');
      const password = document.getElementById('login-password');
      if (toggleBtn && password) {
        toggleBtn.addEventListener('click', function () {
          const isHidden = password.type === 'password';
          password.type = isHidden ? 'text' : 'password';
          const icon = toggleBtn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });
      }
    })();
  </script>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>