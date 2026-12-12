<?php
$navigation = [
    ['key' => 'dashboard', 'label' => 'Overview', 'icon' => 'dashboard', 'page' => 'dashboard'],
    ['key' => 'tasks', 'label' => 'My Tasks', 'icon' => 'assignment', 'page' => 'tasks'],
    ['key' => 'text-annotation', 'label' => 'Text Annotation', 'icon' => 'text_fields', 'page' => 'text-annotation'],
    ['key' => 'audio-transcription', 'label' => 'Audio Transcription', 'icon' => 'graphic_eq', 'page' => 'audio-transcription'],
    ['key' => 'sentiment-analysis', 'label' => 'Sentiment Analysis', 'icon' => 'sentiment_satisfied', 'page' => 'sentiment-analysis'],
    ['key' => 'named-entity', 'label' => 'Named Entity Recognition', 'icon' => 'label', 'page' => 'named-entity'],
    ['key' => 'evaluation', 'label' => 'AI Response Evaluation', 'icon' => 'compare', 'page' => 'evaluation'],
];
if (in_array($currentUser['role'] ?? '', ['admin', 'reviewer'], true)) {
    $navigation[] = ['key' => 'quality-review', 'label' => 'Quality Review', 'icon' => 'fact_check', 'page' => 'quality-review'];
}
$navigation[] = ['key' => 'performance', 'label' => 'Performance', 'icon' => 'bar_chart', 'page' => 'performance'];
$navigation[] = ['key' => 'profile', 'label' => 'Profile', 'icon' => 'person', 'page' => 'profile'];
$navigation[] = ['key' => 'settings', 'label' => 'Settings', 'icon' => 'settings', 'page' => 'settings'];
if (($currentUser['role'] ?? '') === 'admin') {
    $navigation[] = ['key' => 'admin', 'label' => 'Admin Dashboard', 'icon' => 'admin_panel_settings', 'page' => 'admin'];
}
?>
<div id="app-shell" class="min-h-screen lg:flex">
  <button id="sidebar-backdrop" class="sidebar-backdrop" type="button" aria-label="Close navigation menu" hidden></button>
  <aside id="app-sidebar" class="app-sidebar fixed inset-y-0 left-0 z-40 flex w-64 max-w-[85vw] -translate-x-full flex-col justify-between border-r border-outline bg-surface transition-transform duration-200 lg:static lg:translate-x-0" aria-label="Main navigation">
    <div class="flex min-h-0 flex-1 flex-col">
      <div class="flex h-16 shrink-0 items-center justify-between border-b border-outline px-lg">
        <a href="<?= e(url('dashboard')) ?>" class="flex items-center gap-sm" aria-label="EthioAI Lab overview">
          <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded bg-primary text-on-primary" aria-hidden="true"><span class="material-symbols-outlined">grid_view</span></span>
          <span class="font-headline text-headline-sm text-primary">EthioAI Lab</span>
        </a>
        <button id="mobile-sidebar-close" type="button" aria-label="Close navigation menu" class="rounded border border-outline p-xs text-on-surface-muted hover:bg-primary-soft hover:text-primary lg:hidden">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <nav class="flex flex-col gap-xs overflow-y-auto p-md" aria-label="Workspace">
        <p class="px-3 pb-xs pt-sm text-label-sm uppercase tracking-wide text-on-surface-muted">Workspace</p>
        <?php foreach ($navigation as $item): $active = ($pageKey ?? '') === $item['key']; ?>
          <a href="<?= e(url($item['page'])) ?>" class="sidebar-link <?= $active ? 'sidebar-link-active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true"><?= e($item['icon']) ?></span>
            <span><?= e($item['label']) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>
    <div class="border-t border-outline p-md">
      <div class="mb-sm flex items-center gap-sm px-3 py-2">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-label-sm font-semibold text-on-primary"><?= e(user_initials($currentUser)) ?></span>
        <span class="min-w-0"><span class="block truncate text-label-md text-on-surface"><?= e($currentUser['full_name']) ?></span><span class="block text-label-sm capitalize text-on-surface-muted"><?= e($currentUser['role']) ?></span></span>
      </div>
      <form action="<?= e(url('logout')) ?>" method="post"><?= csrf_field() ?><button type="submit" class="sidebar-link w-full text-left"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span><span>Logout</span></button></form>
    </div>
  </aside>
  <div class="app-main flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-20 flex min-h-16 items-center justify-between gap-md border-b border-outline bg-surface px-md sm:px-lg">
      <div class="flex min-w-0 items-center gap-md">
        <button id="mobile-menu-btn" type="button" aria-label="Open navigation menu" aria-controls="app-sidebar" aria-expanded="false" class="mobile-menu-button rounded border border-outline p-sm text-primary hover:bg-primary-soft lg:hidden">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
        </button>
        <div class="min-w-0">
          <nav aria-label="Breadcrumb" class="hidden items-center gap-xs text-label-sm text-on-surface-muted sm:flex"><a href="<?= e(url('dashboard')) ?>" class="hover:text-primary">EthioAI Lab</a><span aria-hidden="true">/</span><span class="truncate text-primary"><?= e($pageTitle ?? 'Overview') ?></span></nav>
          <h1 class="truncate font-headline text-headline-sm text-on-surface"><?= e($pageTitle ?? 'Overview') ?></h1>
        </div>
      </div>
      <div class="flex shrink-0 items-center gap-sm sm:gap-md">
        <form action="<?= e(url('tasks')) ?>" method="get" class="hidden w-44 items-center gap-xs md:flex lg:w-64">
          <input type="hidden" name="page" value="tasks">
          <label class="sr-only" for="global-task-search">Search tasks</label>
          <span class="material-symbols-outlined text-[18px] text-on-surface-muted" aria-hidden="true">search</span>
          <input id="global-task-search" type="search" name="q" value="<?= e(isset($_GET['q']) && is_string($_GET['q']) ? $_GET['q'] : '') ?>" placeholder="Search tasks or IDs" class="w-full rounded border border-outline bg-surface-subtle px-3 py-2 text-body-md placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
        </form>
        <button type="button" disabled aria-label="Notifications unavailable" title="Notifications are not available yet" class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded border border-outline bg-surface text-on-surface-muted opacity-60">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
        </button>
        <button id="theme-toggle" type="button" aria-label="Switch to dark mode" aria-pressed="false" class="inline-flex h-9 w-9 items-center justify-center rounded border border-outline bg-surface text-on-surface-muted hover:bg-primary-soft hover:text-primary">
          <span id="theme-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">dark_mode</span>
        </button>
        <div class="relative">
          <button type="button" id="user-menu-btn" aria-expanded="false" aria-controls="user-menu-dropdown" class="flex items-center gap-sm rounded border border-outline px-2 py-1 hover:bg-primary-soft/40">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-label-sm text-on-primary"><?= e(user_initials($currentUser)) ?></span>
            <span class="hidden max-w-36 truncate text-label-md text-on-surface sm:inline"><?= e($currentUser['full_name']) ?></span>
            <span class="material-symbols-outlined text-[18px] text-on-surface-muted" aria-hidden="true">expand_more</span>
          </button>
          <div id="user-menu-dropdown" hidden class="absolute right-0 z-30 mt-xs w-52 rounded-lg border border-outline bg-surface py-xs">
            <a href="<?= e(url('profile')) ?>" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Profile</a>
            <a href="<?= e(url('settings')) ?>" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Settings</a>
            <?php if (($currentUser['role'] ?? '') === 'admin'): ?><a href="<?= e(url('admin')) ?>" class="block px-md py-sm text-body-md text-on-surface hover:bg-primary-soft">Admin Dashboard</a><?php endif; ?>
            <form action="<?= e(url('logout')) ?>" method="post" class="border-t border-outline"><?= csrf_field() ?><button type="submit" class="w-full px-md py-sm text-left text-body-md text-primary hover:bg-primary-soft">Logout</button></form>
          </div>
        </div>
      </div>
    </header>
