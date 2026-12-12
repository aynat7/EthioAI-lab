(function () {
  'use strict';

  const cardA = document.getElementById('card-resp-a');
  const cardB = document.getElementById('card-resp-b');
  const badgeA = document.getElementById('badge-resp-a');
  const badgeB = document.getElementById('badge-resp-b');
  const evalForm = document.getElementById('eval-form');

  if (!cardA || !cardB || !evalForm) return;

  let chosen = 'Response A';

  function selectCard(which) {
    chosen = which;
    if (which === 'Response A') {
      cardA.className = 'bg-surface border-2 border-primary bg-primary-soft/15 rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer';
      if (badgeA) {
        badgeA.className = 'px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label';
        badgeA.textContent = 'Selected Better';
      }
      cardB.className = 'bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer hover:border-primary';
      if (badgeB) {
        badgeB.className = 'px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label';
        badgeB.textContent = 'Click to Select';
      }
    } else {
      cardB.className = 'bg-surface border-2 border-primary bg-primary-soft/15 rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer';
      if (badgeB) {
        badgeB.className = 'px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label';
        badgeB.textContent = 'Selected Better';
      }
      cardA.className = 'bg-surface border border-outline rounded-lg p-lg flex flex-col justify-between gap-md h-full cursor-pointer hover:border-primary';
      if (badgeA) {
        badgeA.className = 'px-2 py-0.5 rounded border border-outline text-on-surface-muted text-label-sm font-label';
        badgeA.textContent = 'Click to Select';
      }
    }
  }

  cardA.addEventListener('click', function () { selectCard('Response A'); });
  cardB.addEventListener('click', function () { selectCard('Response B'); });

  evalForm.addEventListener('submit', function (event) {
    event.preventDefault();
    const status = document.getElementById('eval-status');
    if (status) {
      status.textContent = 'Preview only: Selected ' + chosen + ' as preferred response (database submission not yet connected).';
      status.hidden = false;
    }
  });
})();
