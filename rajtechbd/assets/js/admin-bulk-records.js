/**
 * RajTech BD — WordPress Admin Bulk & Single Deletion Controller
 * Handles Discovery Inquiries & Job Applications without full page reloads.
 */
(function () {
  'use strict';

  var cfg = window.rajtechbdAdminBulk || {};
  if (!cfg.postType) return;

  var isBusy = false;

  function getRowCheckboxes() {
    return Array.from(document.querySelectorAll('#the-list input[name="post[]"]'));
  }

  function getSelectedIds() {
    return getRowCheckboxes()
      .filter(function (cb) { return cb.checked; })
      .map(function (cb) { return parseInt(cb.value, 10); })
      .filter(function (id) { return !isNaN(id) && id > 0; });
  }

  function showNotice(msg, type) {
    var existing = document.getElementById('rajtechbd-cpt-ajax-notice');
    if (existing && existing.parentNode) {
      existing.parentNode.removeChild(existing);
    }
    if (!msg) return;

    var wrap = document.querySelector('.wrap');
    if (!wrap) return;

    var notice = document.createElement('div');
    notice.id = 'rajtechbd-cpt-ajax-notice';
    notice.className = 'notice is-dismissible rajtechbd-cpt-ajax-notice ' + (type === 'error' ? 'notice-error' : 'notice-success');

    var p = document.createElement('p');
    p.textContent = msg;
    notice.appendChild(p);

    var dismissBtn = document.createElement('button');
    dismissBtn.type = 'button';
    dismissBtn.className = 'notice-dismiss';
    dismissBtn.setAttribute('aria-label', 'Dismiss this notice.');
    dismissBtn.addEventListener('click', function () {
      if (notice.parentNode) notice.parentNode.removeChild(notice);
    });
    notice.appendChild(dismissBtn);

    var anchor = wrap.querySelector('.wp-header-end') || wrap.querySelector('h1');
    if (anchor && anchor.parentNode) {
      anchor.parentNode.insertBefore(notice, anchor.nextSibling);
    } else {
      wrap.insertBefore(notice, wrap.firstChild);
    }
  }

  function syncSelectionUI() {
    var checkboxes = getRowCheckboxes();
    var selected = getSelectedIds();
    var count = selected.length;
    var allChecked = checkboxes.length > 0 && count === checkboxes.length;

    var pill = document.getElementById('rajtechbd-cpt-selected-count');
    if (pill) {
      pill.textContent = count + ' selected';
      pill.classList.toggle('has-selection', count > 0);
    }

    var bulkBtn = document.getElementById('rajtechbd-cpt-bulk-delete-btn');
    if (bulkBtn) {
      bulkBtn.disabled = isBusy || count === 0;
    }

    var selectAllCustom = document.getElementById('rajtechbd-cpt-select-all');
    if (selectAllCustom) {
      selectAllCustom.checked = allChecked;
      selectAllCustom.indeterminate = (count > 0 && count < checkboxes.length);
      selectAllCustom.disabled = isBusy || checkboxes.length === 0;
    }

    var wpSelectAll1 = document.getElementById('cb-select-all-1');
    var wpSelectAll2 = document.getElementById('cb-select-all-2');
    if (wpSelectAll1) wpSelectAll1.checked = allChecked;
    if (wpSelectAll2) wpSelectAll2.checked = allChecked;

    var deleteAllBtn = document.getElementById('rajtechbd-cpt-delete-all-btn');
    if (deleteAllBtn) {
      var activeCount = getScopeCount();
      deleteAllBtn.disabled = isBusy || activeCount <= 0;
    }
  }

  function getScopeCount() {
    var counts = cfg.counts || {};
    if (cfg.postStatus === 'trash') return Number(counts.trash || 0);
    if (cfg.postStatus === 'publish') return Number(counts.publish || 0);
    return Number(counts.all || 0);
  }

  function updateSubsubsubCounts(counts) {
    if (!counts) return;
    cfg.counts = counts;

    var map = {
      all: counts.all,
      publish: counts.publish,
      trash: counts.trash
    };

    Object.keys(map).forEach(function (key) {
      var span = document.querySelector('.subsubsub li.' + key + ' .count');
      if (span && map[key] !== undefined) {
        span.textContent = '(' + Number(map[key]) + ')';
      }
    });

    var currentTotal = getScopeCount();
    document.querySelectorAll('.displaying-num').forEach(function (el) {
      el.textContent = currentTotal + (currentTotal === 1 ? ' item' : ' items');
    });
  }

  function sendDeleteRequest(payload) {
    var body = Object.assign({
      post_type: cfg.postType,
      post_status: cfg.postStatus || 'all',
      search: cfg.search || '',
      position_filter: cfg.positionFilter || ''
    }, payload);

    return fetch(cfg.restUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': cfg.restNonce || ''
      },
      body: JSON.stringify(body)
    })
      .then(function (res) {
        if (res.status === 404) {
          throw new Error('fallback_ajax');
        }
        return res.json().then(function (data) {
          return { ok: res.ok, data: data };
        });
      })
      .catch(function () {
        var form = new URLSearchParams();
        form.append('action', 'rajtechbd_admin_records_delete');
        form.append('nonce', cfg.ajaxNonce || '');
        Object.keys(body).forEach(function (k) {
          var v = body[k];
          if (Array.isArray(v)) {
            v.forEach(function (item) {
              form.append(k + '[]', String(item));
            });
          } else if (v !== undefined && v !== null) {
            form.append(k, String(v));
          }
        });

        return fetch(cfg.ajaxUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: form.toString()
        }).then(function (res) {
          return res.json().then(function (data) {
            return { ok: res.ok, data: data };
          });
        });
      });
  }

  function refreshTableFragmentIfNeeded(deletedAllMode) {
    var remainingRows = getRowCheckboxes();
    var scopeTotal = getScopeCount();

    // If table became empty (or deleted all) while more pages/items remain, fetch updated page HTML silently.
    if (remainingRows.length === 0 && (scopeTotal > 0 || deletedAllMode)) {
      var targetUrl = new URL(window.location.href);
      var curPaged = parseInt(targetUrl.searchParams.get('paged') || '1', 10);
      if (curPaged > 1 && scopeTotal > 0) {
        var perPageInput = document.querySelector('input[name="screen_per_page"], #edit_post_per_page');
        var perPage = perPageInput ? parseInt(perPageInput.value, 10) : 20;
        var maxPages = Math.max(1, Math.ceil(scopeTotal / (perPage > 0 ? perPage : 20)));
        if (curPaged > maxPages) {
          targetUrl.searchParams.set('paged', String(maxPages));
          if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', targetUrl.toString());
          }
        }
      }

      return fetch(targetUrl.toString(), { credentials: 'same-origin' })
        .then(function (res) { return res.text(); })
        .then(function (html) {
          var doc = new DOMParser().parseFromString(html, 'text/html');
          var newBody = doc.getElementById('the-list');
          var curBody = document.getElementById('the-list');
          if (newBody && curBody) {
            curBody.innerHTML = newBody.innerHTML;
          }
          var newPagination = doc.querySelector('.tablenav.top .tablenav-pages');
          var curPagination = document.querySelector('.tablenav.top .tablenav-pages');
          if (newPagination && curPagination) {
            curPagination.innerHTML = newPagination.innerHTML;
          }
          var newBottomPagination = doc.querySelector('.tablenav.bottom .tablenav-pages');
          var curBottomPagination = document.querySelector('.tablenav.bottom .tablenav-pages');
          if (newBottomPagination && curBottomPagination) {
            curBottomPagination.innerHTML = newBottomPagination.innerHTML;
          }
          syncSelectionUI();
        })
        .catch(function () {
          syncSelectionUI();
        });
    }

    syncSelectionUI();
    return Promise.resolve();
  }

  function removeRowsFromDom(deletedIds, deletedAllMode) {
    if (deletedAllMode) {
      getRowCheckboxes().forEach(function (cb) {
        var tr = cb.closest('tr');
        if (tr && tr.parentNode) tr.parentNode.removeChild(tr);
      });
    } else if (Array.isArray(deletedIds)) {
      deletedIds.forEach(function (id) {
        var tr = document.getElementById('post-' + id);
        if (tr && tr.parentNode) tr.parentNode.removeChild(tr);
      });
    }

    if (getRowCheckboxes().length === 0) {
      var tbody = document.getElementById('the-list');
      if (tbody && getScopeCount() === 0) {
        var colCount = document.querySelectorAll('#wpbody-content table.wp-list-table thead th, #wpbody-content table.wp-list-table thead td').length || 6;
        tbody.innerHTML = '<tr class="no-items"><td class="colspanchange" colspan="' + colCount + '">No ' + cfg.plural.toLowerCase() + ' found.</td></tr>';
      }
    }
  }

  function setBusyState(busy, activeBtn, busyLabel) {
    isBusy = busy;
    var bulkBtn = document.getElementById('rajtechbd-cpt-bulk-delete-btn');
    var deleteAllBtn = document.getElementById('rajtechbd-cpt-delete-all-btn');
    if (bulkBtn) bulkBtn.disabled = busy || getSelectedIds().length === 0;
    if (deleteAllBtn) deleteAllBtn.disabled = busy || getScopeCount() <= 0;

    document.querySelectorAll('.rajtechbd-cpt-row-delete').forEach(function (btn) {
      btn.disabled = busy;
    });

    if (activeBtn) {
      if (busy) {
        activeBtn.setAttribute('data-orig-text', activeBtn.textContent);
        activeBtn.textContent = busyLabel || 'Deleting...';
      } else if (activeBtn.hasAttribute('data-orig-text')) {
        activeBtn.textContent = activeBtn.getAttribute('data-orig-text');
        activeBtn.removeAttribute('data-orig-text');
      }
    }
    syncSelectionUI();
  }

  function executeDeletion(payload, activeBtn, busyLabel) {
    if (isBusy) return;
    setBusyState(true, activeBtn, busyLabel);

    if (payload.mode === 'ids' && Array.isArray(payload.ids)) {
      payload.ids.forEach(function (id) {
        var tr = document.getElementById('post-' + id);
        if (tr) tr.classList.add('rajtechbd-cpt-row-removing');
      });
    }

    sendDeleteRequest(payload)
      .then(function (res) {
        if (!res.ok || !res.data || !res.data.success) {
          document.querySelectorAll('.rajtechbd-cpt-row-removing').forEach(function (tr) {
            tr.classList.remove('rajtechbd-cpt-row-removing');
          });
          showNotice((res.data && res.data.message) || 'Could not delete the selected records.', 'error');
          return;
        }

        if (res.data.counts) {
          updateSubsubsubCounts(res.data.counts);
        }
        var deletedIds = res.data.deleted_ids || (payload.mode === 'ids' ? payload.ids : []);
        var isAll = (payload.mode === 'all');
        removeRowsFromDom(deletedIds, isAll);
        showNotice(res.data.message || 'Records permanently deleted.', 'success');
        return refreshTableFragmentIfNeeded(isAll);
      })
      .catch(function () {
        document.querySelectorAll('.rajtechbd-cpt-row-removing').forEach(function (tr) {
          tr.classList.remove('rajtechbd-cpt-row-removing');
        });
        showNotice('Network or server error while deleting records. Please retry.', 'error');
      })
      .finally(function () {
        setBusyState(false, activeBtn);
      });
  }

  function init() {
    var selectAllCustom = document.getElementById('rajtechbd-cpt-select-all');
    var bulkDeleteBtn = document.getElementById('rajtechbd-cpt-bulk-delete-btn');
    var deleteAllBtn = document.getElementById('rajtechbd-cpt-delete-all-btn');

    // Sync checkbox toggles anywhere in the table (including WP's Select All checkboxes).
    document.addEventListener('change', function (e) {
      var target = e.target;
      if (!target) return;

      if (target.id === 'rajtechbd-cpt-select-all' || target.id === 'cb-select-all-1' || target.id === 'cb-select-all-2') {
        var checked = !!target.checked;
        getRowCheckboxes().forEach(function (cb) {
          cb.checked = checked;
        });
        syncSelectionUI();
        return;
      }

      if (target.name === 'post[]') {
        syncSelectionUI();
      }
    });

    // Individual row Delete button handler.
    document.addEventListener('click', function (e) {
      var delBtn = e.target.closest('.rajtechbd-cpt-row-delete');
      if (!delBtn) return;
      e.preventDefault();
      if (isBusy) return;

      var id = parseInt(delBtn.getAttribute('data-id'), 10);
      if (!id || isNaN(id)) return;
      var label = delBtn.getAttribute('data-label') || (cfg.singular + ' #' + id);

      if (!window.confirm('Permanently delete "' + label + '" from the database? This cannot be undone.')) {
        return;
      }

      executeDeletion({ mode: 'ids', ids: [id] }, delBtn, 'Deleting...');
    });

    // Bulk Delete Selected button handler.
    if (bulkDeleteBtn) {
      bulkDeleteBtn.addEventListener('click', function () {
        if (isBusy) return;
        var ids = getSelectedIds();
        if (ids.length === 0) return;

        var noun = (ids.length === 1) ? cfg.singular.toLowerCase() : cfg.plural.toLowerCase();
        if (!window.confirm('Permanently delete ' + ids.length + ' selected ' + noun + ' from the database? This cannot be undone.')) {
          return;
        }

        executeDeletion({ mode: 'ids', ids: ids }, bulkDeleteBtn, 'Deleting (' + ids.length + ')...');
      });
    }

    // Delete All button handler.
    if (deleteAllBtn) {
      deleteAllBtn.addEventListener('click', function () {
        if (isBusy) return;
        var total = getScopeCount();
        if (total <= 0) return;

        var scopeDesc = cfg.search
          ? 'all matching ' + cfg.plural.toLowerCase()
          : (cfg.postStatus === 'trash' ? 'all trashed ' + cfg.plural.toLowerCase() : 'ALL ' + total + ' ' + cfg.plural.toLowerCase());

        if (!window.confirm('WARNING: Permanently delete ' + scopeDesc + ' from the database? This action cannot be undone.')) {
          return;
        }

        executeDeletion({ mode: 'all' }, deleteAllBtn, 'Deleting all...');
      });
    }

    if (selectAllCustom) {
      selectAllCustom.checked = false;
    }
    syncSelectionUI();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
