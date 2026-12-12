<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
if (!empty($_SESSION['user_id'])) { redirect('dashboard'); }
$registerError = flash('register_error');
$pageTitle = 'Registration';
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
        <h1 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Create your account</h1>
        <p class="text-body-md text-on-surface-muted mt-xs" data-design-text-token="body-md">
          Join the multilingual annotation and AI evaluation team.
        </p>
      </div>

      <form id="register-form" action="<?= e(url('register')) ?>" method="post" class="flex flex-col gap-md">
        <?= csrf_field() ?>
        <?php if ($registerError): ?><div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary text-label-md" role="alert"><?= e($registerError) ?></div><?php endif; ?>
        <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Full name</span>
          <input id="reg-name" name="full_name" type="text" required placeholder="Dawit Mekonnen" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change">
          <span id="reg-name-err" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Full name is required.</span>
        </label>

        <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Email address</span>
          <input id="reg-email" name="email" type="email" required placeholder="dawit@ethioailab.org" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change">
          <span id="reg-email-err" class="text-label-sm text-primary hidden" role="alert" data-design-text-token="label-sm">Enter a valid email address.</span>
        </label>

        <label class="flex flex-col gap-xs w-full">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Preferred language</span>
          <select id="reg-lang" name="preferred_language" required class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
            <option value="am">Amharic (አማርኛ)</option>
            <option value="om">Afaan Oromo</option>
            <option value="en">English</option>
          </select>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
          <label class="flex flex-col gap-xs w-full">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Password</span>
            <input id="reg-pw" name="password" type="password" required minlength="8" placeholder="Min. 8 characters" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>

          <label class="flex flex-col gap-xs w-full">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm password</span>
            <input id="reg-pw2" name="password_confirmation" type="password" required placeholder="Repeat password" class="w-full px-md py-sm rounded border border-outline-strong bg-surface text-on-surface text-body-md placeholder:text-on-surface-muted focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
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
</div>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>