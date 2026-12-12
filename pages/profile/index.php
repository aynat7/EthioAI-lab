<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$currentUser = require_authentication();
$pageKey = 'profile';
$pageTitle = 'Profile';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        http_response_code(419);
        flash('profile_error', 'Your form expired. Please try again.');
        redirect('profile');
    }

    $action = (string) ($_POST['action'] ?? '');
    $userId = (int) $currentUser['id'];

    if ($action === 'profile') {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $language = (string) ($_POST['preferred_language'] ?? '');

        if ($fullName === '' || mb_strlen($fullName, 'UTF-8') > 150) {
            flash('profile_error', 'Enter your full name (up to 150 characters).');
            redirect('profile');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            flash('profile_error', 'Enter a valid email address.');
            redirect('profile');
        }
        if (!in_array($language, ['am', 'om', 'en'], true)) {
            flash('profile_error', 'Choose Amharic, Afaan Oromo, or English.');
            redirect('profile');
        }

        try {
            $existing = User::findByEmail($email);
            if ($existing !== null && (int) $existing['id'] !== $userId) {
                flash('profile_error', 'Another account already uses that email address.');
                redirect('profile');
            }
            User::updateProfile($userId, $fullName, $email, $language);
            record_activity($userId, 'Updated profile details');
            $updated = User::findById($userId);
            if ($updated) {
                unset($updated['password']);
                $_SESSION['user'] = $updated;
            }
            flash('profile_success', 'Profile and language preference saved.');
        } catch (Throwable $e) {
            error_log('[EthioAI Lab] Profile update failed: ' . $e->getMessage());
            flash('profile_error', 'Could not update your profile right now.');
        }
        redirect('profile');
    }

    if ($action === 'password') {
        $currentPw = (string) ($_POST['current_password'] ?? '');
        $newPw = (string) ($_POST['new_password'] ?? '');
        $confirmPw = (string) ($_POST['confirm_password'] ?? '');

        if ($currentPw === '' || !User::verifyPassword($userId, $currentPw)) {
            flash('profile_error', 'Your current password is incorrect.');
            redirect('profile');
        }
        if (strlen($newPw) < 8 || strlen($newPw) > 4096) {
            flash('profile_error', 'Choose a new password with at least 8 characters.');
            redirect('profile');
        }
        if (!hash_equals($newPw, $confirmPw)) {
            flash('profile_error', 'The new password confirmation does not match.');
            redirect('profile');
        }

        try {
            User::updatePassword($userId, $newPw);
            record_activity($userId, 'Changed account password');
            flash('profile_success', 'Your password has been updated.');
        } catch (Throwable $e) {
            error_log('[EthioAI Lab] Password update failed: ' . $e->getMessage());
            flash('profile_error', 'Could not update your password right now.');
        }
        redirect('profile');
    }
}

$profileSuccess = flash('profile_success');
$profileError = flash('profile_error');

require dirname(__DIR__, 2) . '/includes/header.php';
require dirname(__DIR__, 2) . '/includes/navbar.php';
?>
    <main class="page-content flex-1 p-lg lg:p-xl max-w-4xl w-full mx-auto flex flex-col gap-xl">
      <div>
        <h2 class="font-headline text-headline-lg text-primary" data-design-text-token="headline-lg">Account &amp; Language Preferences</h2>
        <p class="text-body-md text-on-surface-muted mt-xs">Manage your profile information, working language, and security settings.</p>
      </div>

      <?php if ($profileSuccess): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="status"><?= e($profileSuccess) ?></div>
      <?php endif; ?>
      <?php if ($profileError): ?>
        <div class="p-sm rounded bg-primary-soft border border-primary-muted text-primary font-label text-label-md" role="alert"><?= e($profileError) ?></div>
      <?php endif; ?>

      <!-- Profile Information -->
      <form id="profile-form" action="<?= e(url('profile')) ?>" method="post" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="profile">
        <div class="flex items-center gap-md pb-md border-b border-outline">
          <div class="w-16 h-16 rounded-full bg-primary text-on-primary font-headline text-headline-md flex items-center justify-center shrink-0"><?= e(user_initials($currentUser)) ?></div>
          <div class="min-w-0">
            <h3 class="font-headline text-headline-md text-on-surface truncate"><?= e($currentUser['full_name']) ?></h3>
            <p class="text-body-md text-on-surface-muted capitalize"><?= e($currentUser['role']) ?> • <?= e(language_label($currentUser['preferred_language'])) ?></p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Full name</span>
            <input name="full_name" type="text" value="<?= e($currentUser['full_name']) ?>" required maxlength="150" class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Email address</span>
            <input name="email" type="email" value="<?= e($currentUser['email']) ?>" required maxlength="190" class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>
        </div>

        <label class="flex flex-col gap-xs sm:max-w-xs">
          <span class="font-label text-label-md text-on-surface">Preferred Language</span>
          <select name="preferred_language" required class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
            <option value="am" <?= $currentUser['preferred_language'] === 'am' ? 'selected' : '' ?>>Amharic (አማርኛ)</option>
            <option value="om" <?= $currentUser['preferred_language'] === 'om' ? 'selected' : '' ?>>Afaan Oromo</option>
            <option value="en" <?= $currentUser['preferred_language'] === 'en' ? 'selected' : '' ?>>English</option>
          </select>
        </label>

        <div class="flex justify-end pt-md border-t border-outline">
          <button type="submit" class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90">Save Profile</button>
        </div>
      </form>

      <!-- Account Settings & Change Password -->
      <form id="password-form" action="<?= e(url('profile')) ?>" method="post" class="bg-surface border border-outline rounded-lg p-lg flex flex-col gap-lg">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="password">
        <h3 class="font-headline text-headline-md text-on-surface pb-md border-b border-outline">Change Password</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-md">
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Current password</span>
            <input name="current_password" type="password" required placeholder="••••••••" autocomplete="current-password" class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">New password</span>
            <input id="new-pw" name="new_password" type="password" required minlength="8" placeholder="Min. 8 characters" autocomplete="new-password" class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>
          <label class="flex flex-col gap-xs">
            <span class="font-label text-label-md text-on-surface">Confirm new password</span>
            <input id="confirm-pw" name="confirm_password" type="password" required placeholder="Repeat password" autocomplete="new-password" class="px-md py-sm rounded border border-outline-strong bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
          </label>
        </div>
        <div class="flex justify-end pt-md border-t border-outline">
          <button type="submit" class="px-lg py-sm rounded border border-outline-strong bg-surface text-primary font-label text-label-lg hover:bg-primary-soft">Update Password</button>
        </div>
      </form>
    </main>
<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>