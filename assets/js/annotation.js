(function () {
  'use strict';

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getSelectionOffsets(container) {
    const sel = window.getSelection();
    if (!sel || sel.rangeCount === 0 || sel.isCollapsed) return null;
    const range = sel.getRangeAt(0);
    if (!container.contains(range.commonAncestorContainer)) return null;

    const preRange = document.createRange();
    preRange.selectNodeContents(container);
    preRange.setEnd(range.startContainer, range.startOffset);
    const startOffset = Array.from(preRange.toString()).length;
    const selectedStr = range.toString();
    const endOffset = startOffset + Array.from(selectedStr).length;

    if (!selectedStr.trim() || endOffset <= startOffset) return null;
    return { start: startOffset, end: endOffset, text: selectedStr };
  }

  async function postJson(url, csrf, payload) {
    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrf,
      },
      body: JSON.stringify(payload),
    });
    const data = await res.json();
    if (!res.ok || !data.ok) {
      throw new Error(data.error || 'Request failed.');
    }
    return data;
  }

  // 1. Text Annotation Module
  const textApp = document.getElementById('text-annotation-app');
  if (textApp) {
    const apiUrl = textApp.dataset.apiUrl;
    const csrf = textApp.dataset.csrf;
    const assignmentId = Number(textApp.dataset.assignmentId);
    const isLocked = textApp.dataset.locked === '1';
    const sourceBox = document.getElementById('source-text-box');
    const banner = document.getElementById('text-status-banner');
    const listEl = document.getElementById('selected-spans-list');
    const countEl = document.getElementById('annotation-count');
    const notesEl = document.getElementById('annotation-notes');
    const previewEl = document.getElementById('selection-preview');
    const statusBadge = document.getElementById('text-task-status-badge');
    const catButtons = document.querySelectorAll('.cat-btn');
    let activeCategory = 'Institution';

    function showBanner(msg) {
      if (!banner) return;
      banner.textContent = msg;
      banner.hidden = false;
    }

    function renderAnnotations(items) {
      if (countEl) countEl.textContent = String(items.length);
      if (!listEl) return;
      if (items.length === 0) {
        listEl.innerHTML = '<p class="p-3 text-body-md text-on-surface-muted">No annotations saved yet. Highlight text on the left and click Add Selected Span.</p>';
        return;
      }
      listEl.innerHTML = items.map(function (ann) {
        const actions = (!isLocked && ann.status === 'draft')
          ? '<div class="flex items-center gap-xs shrink-0">'
            + '<button type="button" class="edit-ann-btn px-2 py-1 rounded border border-outline-strong bg-surface text-primary text-label-sm font-label hover:bg-primary-soft" data-id="' + ann.id + '" data-label="' + escapeHtml(ann.label) + '">Edit</button>'
            + '<button type="button" class="del-ann-btn px-2 py-1 rounded border border-outline-strong bg-surface text-on-surface-muted text-label-sm font-label hover:bg-primary-soft hover:text-primary" data-id="' + ann.id + '">Delete</button>'
            + '</div>'
          : '<span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label shrink-0">' + escapeHtml(ann.status) + '</span>';

        const notesHtml = ann.notes ? '<p class="text-label-sm text-on-surface-muted mt-xs">' + escapeHtml(ann.notes) + '</p>' : '';
        return '<div class="p-3 flex items-start justify-between gap-sm">'
          + '<div class="min-w-0">'
          + '<p class="text-body-md font-medium text-on-surface break-words">' + escapeHtml(ann.selected_text) + '</p>'
          + '<p class="text-label-sm text-on-surface-muted">Category: <strong class="text-primary">' + escapeHtml(ann.label) + '</strong> • Pos ' + ann.start_pos + '–' + ann.end_pos + '</p>'
          + notesHtml
          + '</div>' + actions + '</div>';
      }).join('');
    }

    catButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        catButtons.forEach(function (b) {
          b.className = 'cat-btn px-3 py-2 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md text-left';
        });
        btn.className = 'cat-btn px-3 py-2 rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md text-left';
        activeCategory = btn.dataset.cat || 'Institution';
      });
    });

    if (sourceBox && previewEl) {
      document.addEventListener('selectionchange', function () {
        const sel = getSelectionOffsets(sourceBox);
        previewEl.textContent = sel
          ? 'Selected (' + sel.start + '–' + sel.end + '): "' + sel.text.slice(0, 40) + '"'
          : 'Highlight any span above to annotate';
      });
    }

    const addBtn = document.getElementById('add-span-btn');
    if (addBtn && sourceBox && !isLocked) {
      addBtn.addEventListener('click', async function () {
        const sel = getSelectionOffsets(sourceBox);
        if (!sel) {
          showBanner('Please highlight a text span inside Original Text first.');
          return;
        }
        addBtn.disabled = true;
        try {
          const data = await postJson(apiUrl, csrf, {
            module: 'text',
            action: 'add',
            assignment_id: assignmentId,
            start_pos: sel.start,
            end_pos: sel.end,
            label: activeCategory,
            notes: notesEl ? notesEl.value : '',
          });
          renderAnnotations(data.annotations || []);
          if (notesEl) notesEl.value = '';
          window.getSelection().removeAllRanges();
          showBanner(data.message);
        } catch (err) {
          showBanner(err.message);
        } finally {
          addBtn.disabled = false;
        }
      });
    }

    if (listEl && !isLocked) {
      listEl.addEventListener('click', async function (event) {
        const editBtn = event.target.closest('.edit-ann-btn');
        if (editBtn) {
          const id = Number(editBtn.dataset.id);
          const nextLabel = window.prompt('Update annotation category:', activeCategory || editBtn.dataset.label);
          if (!nextLabel || !nextLabel.trim()) return;
          try {
            const data = await postJson(apiUrl, csrf, {
              module: 'text',
              action: 'edit',
              assignment_id: assignmentId,
              id: id,
              label: nextLabel.trim(),
              notes: notesEl ? notesEl.value : '',
            });
            renderAnnotations(data.annotations || []);
            showBanner(data.message);
          } catch (err) {
            showBanner(err.message);
          }
          return;
        }

        const delBtn = event.target.closest('.del-ann-btn');
        if (delBtn) {
          const id = Number(delBtn.dataset.id);
          try {
            const data = await postJson(apiUrl, csrf, {
              module: 'text',
              action: 'delete',
              assignment_id: assignmentId,
              id: id,
            });
            renderAnnotations(data.annotations || []);
            showBanner(data.message);
          } catch (err) {
            showBanner(err.message);
          }
        }
      });
    }

    const saveDraftBtn = document.getElementById('save-draft-btn');
    if (saveDraftBtn) {
      saveDraftBtn.addEventListener('click', async function () {
        try {
          const data = await postJson(apiUrl, csrf, {
            module: 'text',
            action: 'save_draft',
            assignment_id: assignmentId,
          });
          if (statusBadge) statusBadge.textContent = 'Draft';
          showBanner(data.message);
        } catch (err) {
          showBanner(err.message);
        }
      });
    }

    const confirmSubmitBtn = document.getElementById('confirm-submit-btn');
    if (confirmSubmitBtn) {
      confirmSubmitBtn.addEventListener('click', async function () {
        const dialog = document.getElementById('submit-dialog');
        if (dialog) dialog.close();
        try {
          const data = await postJson(apiUrl, csrf, {
            module: 'text',
            action: 'submit',
            assignment_id: assignmentId,
          });
          showBanner(data.message);
          window.location.reload();
        } catch (err) {
          showBanner(err.message);
        }
      });
    }
  }

  // 2. Sentiment Analysis Module (Syncs UI buttons to hidden POST inputs)
  const sentimentForm = document.getElementById('sentiment-form');
  if (sentimentForm) {
    const labelInput = document.getElementById('sentiment-label-input');
    const confInput = document.getElementById('sentiment-conf-input');
    const sentButtons = document.querySelectorAll('.sent-btn');
    const confButtons = document.querySelectorAll('.conf-btn');

    sentButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (btn.disabled) return;
        sentButtons.forEach(function (b) {
          b.className = 'sent-btn p-md rounded-lg border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft flex items-center justify-between font-label text-label-lg';
          const chk = b.querySelector('.sent-check');
          if (chk) chk.remove();
        });
        btn.className = 'sent-btn p-md rounded-lg border-2 border-primary bg-primary-soft text-primary flex items-center justify-between font-label text-label-lg';
        const icon = document.createElement('span');
        icon.className = 'material-symbols-outlined text-[20px] sent-check';
        icon.textContent = 'check_circle';
        btn.appendChild(icon);
        if (labelInput) labelInput.value = btn.dataset.val || 'Positive';
      });
    });

    confButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (btn.disabled) return;
        confButtons.forEach(function (b) {
          b.className = 'conf-btn px-md py-sm rounded border border-outline-strong bg-surface text-on-surface font-label text-label-md hover:bg-primary-soft';
        });
        btn.className = 'conf-btn px-md py-sm rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md';
        if (confInput) confInput.value = btn.dataset.conf || 'High';
      });
    });
  }

  // 3. Named Entity Recognition (NER) Module
  const nerApp = document.getElementById('ner-app');
  if (nerApp) {
    const apiUrl = nerApp.dataset.apiUrl;
    const csrf = nerApp.dataset.csrf;
    const assignmentId = Number(nerApp.dataset.assignmentId);
    const isLocked = nerApp.dataset.locked === '1';
    const sourceEl = document.getElementById('ner-source-text');
    const listEl = document.getElementById('ner-entities-list');
    const countEl = document.getElementById('ner-count');
    const statusEl = document.getElementById('ner-status');
    const selInfoEl = document.getElementById('ner-selection-info');
    const catBtns = document.querySelectorAll('.ner-cat-btn');
    let currentCat = 'PERSON';

    function showNerStatus(msg) {
      if (!statusEl) return;
      statusEl.textContent = msg;
      statusEl.hidden = false;
    }

    function renderEntities(items) {
      if (countEl) countEl.textContent = String(items.length);
      if (!listEl) return;
      if (items.length === 0) {
        listEl.innerHTML = '<li class="px-3 py-4 text-body-md text-on-surface-muted">No entities tagged yet.</li>';
        return;
      }
      listEl.innerHTML = items.map(function (ent) {
        const controls = (!isLocked && ent.status === 'draft')
          ? '<button type="button" class="edit-ner-btn px-2 py-0.5 rounded border border-outline-strong bg-surface text-primary text-label-sm font-label" data-id="' + ent.id + '" data-label="' + escapeHtml(ent.entity_label) + '">Edit</button>'
            + '<button type="button" class="del-ner-btn px-2 py-0.5 rounded border border-outline-strong bg-surface text-on-surface-muted text-label-sm font-label" data-id="' + ent.id + '">Delete</button>'
          : '';
        return '<li class="px-3 py-2 flex items-center justify-between gap-sm text-body-md">'
          + '<div class="min-w-0">'
          + '<p class="font-medium text-on-surface break-words">' + escapeHtml(ent.entity_text) + '</p>'
          + '<p class="text-label-sm text-on-surface-muted">Pos ' + ent.start_pos + '–' + ent.end_pos + '</p>'
          + '</div>'
          + '<div class="flex items-center gap-xs shrink-0">'
          + '<span class="px-2 py-0.5 rounded bg-primary text-on-primary text-label-sm font-label">' + escapeHtml(ent.entity_label) + '</span>'
          + controls
          + '</div></li>';
      }).join('');
    }

    catBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        catBtns.forEach(function (b) {
          b.className = 'ner-cat-btn px-3 py-1.5 rounded border border-outline-strong bg-surface text-on-surface hover:bg-primary-soft font-label text-label-md';
        });
        btn.className = 'ner-cat-btn px-3 py-1.5 rounded border-2 border-primary bg-primary-soft text-primary font-label text-label-md';
        currentCat = btn.dataset.entity || 'PERSON';
      });
    });

    if (sourceEl && selInfoEl) {
      document.addEventListener('selectionchange', function () {
        const sel = getSelectionOffsets(sourceEl);
        selInfoEl.textContent = sel
          ? 'Selected (' + sel.start + '–' + sel.end + '): "' + sel.text.slice(0, 40) + '"'
          : 'Highlight any text span above, choose a category, and click Tag Selected Span.';
      });
    }

    const tagBtn = document.getElementById('ner-tag-btn');
    if (tagBtn && sourceEl && !isLocked) {
      tagBtn.addEventListener('click', async function () {
        const sel = getSelectionOffsets(sourceEl);
        if (!sel) {
          showNerStatus('Please highlight a text span in Original Text first.');
          return;
        }
        tagBtn.disabled = true;
        try {
          const data = await postJson(apiUrl, csrf, {
            module: 'ner',
            action: 'add',
            assignment_id: assignmentId,
            start_pos: sel.start,
            end_pos: sel.end,
            entity_label: currentCat,
          });
          renderEntities(data.entities || []);
          window.getSelection().removeAllRanges();
          showNerStatus(data.message);
        } catch (err) {
          showNerStatus(err.message);
        } finally {
          tagBtn.disabled = false;
        }
      });
    }

    if (listEl && !isLocked) {
      listEl.addEventListener('click', async function (event) {
        const editBtn = event.target.closest('.edit-ner-btn');
        if (editBtn) {
          const id = Number(editBtn.dataset.id);
          const nextCat = window.prompt('Enter category (PERSON, LOCATION, ORGANIZATION, DATE, OTHER):', currentCat);
          if (!nextCat || !nextCat.trim()) return;
          try {
            const data = await postJson(apiUrl, csrf, {
              module: 'ner',
              action: 'edit',
              assignment_id: assignmentId,
              id: id,
              entity_label: nextCat.trim().toUpperCase(),
            });
            renderEntities(data.entities || []);
            showNerStatus(data.message);
          } catch (err) {
            showNerStatus(err.message);
          }
          return;
        }

        const delBtn = event.target.closest('.del-ner-btn');
        if (delBtn) {
          const id = Number(delBtn.dataset.id);
          try {
            const data = await postJson(apiUrl, csrf, {
              module: 'ner',
              action: 'delete',
              assignment_id: assignmentId,
              id: id,
            });
            renderEntities(data.entities || []);
            showNerStatus(data.message);
          } catch (err) {
            showNerStatus(err.message);
          }
        }
      });
    }

    const draftBtn = document.getElementById('ner-draft-btn');
    if (draftBtn) {
      draftBtn.addEventListener('click', async function () {
        try {
          const data = await postJson(apiUrl, csrf, {
            module: 'ner',
            action: 'save_draft',
            assignment_id: assignmentId,
          });
          const badge = document.getElementById('ner-status-badge');
          if (badge) badge.textContent = 'Draft';
          showNerStatus(data.message);
        } catch (err) {
          showNerStatus(err.message);
        }
      });
    }

    const submitBtn = document.getElementById('ner-submit-btn');
    if (submitBtn) {
      submitBtn.addEventListener('click', async function () {
        try {
          const data = await postJson(apiUrl, csrf, {
            module: 'ner',
            action: 'submit',
            assignment_id: assignmentId,
          });
          showNerStatus(data.message);
          window.location.reload();
        } catch (err) {
          showNerStatus(err.message);
        }
      });
    }
  }
})();
