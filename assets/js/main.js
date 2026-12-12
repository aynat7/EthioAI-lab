(function () {
  'use strict';

  const sidebar = document.getElementById('app-sidebar');
  const mobileBtn = document.getElementById('mobile-menu-btn');
  const mobileCloseBtn = document.getElementById('mobile-sidebar-close');
  const backdrop = document.getElementById('sidebar-backdrop');

  function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('-translate-x-full');
    if (backdrop) backdrop.hidden = false;
    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'true');
  }

  function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('-translate-x-full');
    if (backdrop) backdrop.hidden = true;
    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
  }

  if (mobileBtn && sidebar) {
    mobileBtn.addEventListener('click', function () {
      const isClosed = sidebar.classList.contains('-translate-x-full');
      if (isClosed) {
        openSidebar();
      } else {
        closeSidebar();
      }
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', closeSidebar);
  }
  if (mobileCloseBtn) {
    mobileCloseBtn.addEventListener('click', closeSidebar);
  }

  window.addEventListener('resize', function () {
    if (window.innerWidth >= 1024 && backdrop && !backdrop.hidden) {
      closeSidebar();
    }
  });

  const userBtn = document.getElementById('user-menu-btn');
  const userMenu = document.getElementById('user-menu-dropdown');

  function closeUserMenu() {
    if (!userMenu || !userBtn) return;
    userMenu.hidden = true;
    userBtn.setAttribute('aria-expanded', 'false');
  }

  if (userBtn && userMenu) {
    userBtn.addEventListener('click', function (event) {
      event.stopPropagation();
      const willOpen = userMenu.hidden;
      userMenu.hidden = !willOpen;
      userBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
      if (!userMenu.hidden && !userMenu.contains(event.target) && !userBtn.contains(event.target)) {
        closeUserMenu();
      }
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeUserMenu();
      closeSidebar();
    }
  });

  const themeToggle = document.getElementById('theme-toggle');
  const themeIcon = document.getElementById('theme-icon');

  function syncThemeUI(isDark) {
    if (themeToggle) {
      themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    }
    if (themeIcon) {
      themeIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
    }
    document.querySelectorAll('[data-theme-choice]').forEach(function (btn) {
      const active = btn.getAttribute('data-theme-choice') === (isDark ? 'dark' : 'light');
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      btn.classList.toggle('border-2', active);
      btn.classList.toggle('border-primary', active);
      btn.classList.toggle('bg-primary-soft', active);
      btn.classList.toggle('text-primary', active);
      btn.classList.toggle('border', !active);
      btn.classList.toggle('border-outline-strong', !active);
      btn.classList.toggle('bg-surface', !active);
      btn.classList.toggle('text-on-surface', !active);
    });
  }

  function applyTheme(mode) {
    const isDark = mode === 'dark';
    document.documentElement.classList.toggle('dark', isDark);
    try {
      localStorage.setItem('ethioai-theme', isDark ? 'dark' : 'light');
    } catch (e) {}
    syncThemeUI(isDark);
  }

  syncThemeUI(document.documentElement.classList.contains('dark'));

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
      applyTheme(next);
    });
  }

  document.querySelectorAll('[data-theme-choice]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      applyTheme(btn.getAttribute('data-theme-choice'));
    });
  });

  document.querySelectorAll('[data-dialog-open]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const dialog = document.getElementById(btn.getAttribute('data-dialog-open'));
      if (dialog && typeof dialog.showModal === 'function') {
        dialog.showModal();
      }
    });
  });

  document.querySelectorAll('[data-dialog-close]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const dialog = btn.closest('dialog');
      if (dialog) dialog.close();
    });
  });
})();
