<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'settings';
$pageTitle = 'Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        http_response_code(419);
        flash('settings_error', 'Your form expired. Please try again.');
        redirect('settings');
    }

    $language = (string) ($_POST['preferred_language'] ?? '');
    if (!in_array($language, ['am', 'om', 'en'], true)) {
        flash('settings_error', 'Choose Amharic, Afaan Oromo, or English.');
        redirect('settings');
    }

    try {
        User::updateLanguage((int) $currentUser['id'], $language);
        record_activity((int) $currentUser['id'], 'Updated workspace language setting');
        $updated = User::findById((int) $currentUser['id']);
        if ($updated) {
            unset($updated['password']);
            $_SESSION['user'] = $updated;
        }
        flash('settings_success', 'Workspace settings saved.');
    } catch (Throwable $e) {
        error_log('[EthioAI Lab] Settings update failed: ' . $e->getMessage());
        flash('settings_error', 'Could not save settings right now.');
    }
    redirect('settings');
}

$settingsSuccess = flash('settings_success');
$settingsError = flash('settings_error');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-4xl w-full mx-auto flex flex-col gap-xl">
      <div>
        <h2 class="font-headline text-headline-lg text-primary">Workspace Settings</h2>
        <p class="text-body-md text-on-surface-muted mt-xs">Configure your default annotation language and interface appearance.</p>
      </div>

      <?php if ($settingsSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($settingsSuccess) ?></div>
      <?php endif; ?>
      <?php if ($settingsError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($settingsError) ?></div>
      <?php endif; ?>

      <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
        <div class="pb-md border-b border-outline">
          <h3 class="font-headline text-headline-md text-on-surface">Appearance</h3>
          <p class="text-body-md text-on-surface-muted mt-xs">Choose how EthioAI Lab renders in this browser.</p>
        </div>
        <div class="flex flex-wrap gap-sm">
          <button type="button" data-theme-choice="light" aria-pressed="false" class="px-md py-sm rounded border border-outline-strong bg-surface text-on-surface font-label text-label-md inline-flex items-center gap-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">light_mode</span>
            <span>Light Mode</span>
          </button>
          <button type="button" data-theme-choice="dark" aria-pressed="false" class="px-md py-sm rounded border border-outline-strong bg-surface text-on-surface font-label text-label-md inline-flex items-center gap-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dark_mode</span>
            <span>Dark Mode</span>
          </button>
        </div>
      </section>

      <form action="<?= e(url('settings')) ?>" method="post" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
        <?= csrf_field() ?>
        <div class="pb-md border-b border-outline">
          <h3 class="font-headline text-headline-md text-on-surface">Default Annotation Language</h3>
          <p class="text-body-md text-on-surface-muted mt-xs">Saved to your database account and used across workspace views.</p>
        </div>
        <label class="flex flex-col gap-xs sm:max-w-xs">
          <span class="font-label text-label-md text-on-surface">Preferred language</span>
          <select name="preferred_language" required class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
            <option value="am" <?= $currentUser['preferred_language'] === 'am' ? 'selected' : '' ?>>Amharic (አማርኛ)</option>
            <option value="om" <?= $currentUser['preferred_language'] === 'om' ? 'selected' : '' ?>>Afaan Oromo</option>
            <option value="en" <?= $currentUser['preferred_language'] === 'en' ? 'selected' : '' ?>>English</option>
          </select>
        </label>
        <div class="flex justify-end pt-md border-t border-outline">
          <button type="submit" class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Save Settings</button>
        </div>
      </form>

      <section class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-md">
        <div class="pb-md border-b border-outline">
          <h3 class="font-headline text-headline-md text-on-surface">Notifications &amp; API Access</h3>
          <p class="text-body-md text-on-surface-muted mt-xs">Email digests, webhook alerts, and API tokens are not yet available in this phase.</p>
        </div>
        <div class="feature-notice">Notification delivery and API key management are disabled until background notification services are connected.</div>
      </section>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
