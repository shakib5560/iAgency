/**
 * RajTech BD — WordPress Admin Meeting Scheduler Controller
 */
(function () {
  'use strict';

  var cfg = window.rajtechbdAdminMeetings || {};
  var screen = cfg.screen || '';

  function clearEl(el) {
    while (el && el.firstChild) {
      el.removeChild(el.firstChild);
    }
  }

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (typeof text === 'string') node.textContent = text;
    return node;
  }

  function formatStatusBadge(status) {
    var label = status ? (status.charAt(0).toUpperCase() + status.slice(1)) : 'Confirmed';
    return el('span', 'rajtechbd-badge badge-' + (status || 'confirmed'), label);
  }

  var actionBusy = false;

  function showAdminToast(msg, type) {
    var box = document.getElementById('rajtechbd-admin-toast');
    if (!box) return;
    if (!msg) {
      box.hidden = true;
      box.className = 'rajtechbd-admin-toast';
      clearEl(box);
      return;
    }
    clearEl(box);
    box.hidden = false;
    box.className = 'rajtechbd-admin-toast is-' + (type || 'success');
    box.appendChild(el('span', '', msg));
    var closeBtn = el('button', 'button button-small', 'Dismiss');
    closeBtn.type = 'button';
    closeBtn.addEventListener('click', function () { showAdminToast(''); });
    box.appendChild(closeBtn);
  }

  function apiRequest(path, method, payload, ajaxOp, ajaxParams) {
    var restUrl = cfg.restBase + path;
    var headers = {
      'X-WP-Nonce': cfg.restNonce || ''
    };
    var fetchOpts = {
      method: method || 'GET',
      credentials: 'same-origin',
      headers: headers
    };

    if (payload && method !== 'GET') {
      headers['Content-Type'] = 'application/json';
      fetchOpts.body = JSON.stringify(payload);
    }

    return fetch(restUrl, fetchOpts)
      .then(function (res) {
        return res.text().then(function (txt) {
          var data = null;
          try {
            data = txt ? JSON.parse(txt) : null;
          } catch (e) {
            data = null;
          }
          if (!res.ok && (res.status === 404 || res.status === 405 || !data) && cfg.ajaxUrl && ajaxOp) {
            throw new Error('fallback_ajax');
          }
          return { ok: res.ok, status: res.status, data: data };
        });
      })
      .catch(function () {
        if (!cfg.ajaxUrl || !ajaxOp) {
          throw new Error('Request failed');
        }
        var form = new URLSearchParams();
        form.append('action', 'rajtechbd_admin_meeting_dispatch');
        form.append('admin_nonce', cfg.adminNonce || '');
        form.append('op', ajaxOp);
        var combined = Object.assign({}, ajaxParams || {}, payload || {});
        Object.keys(combined).forEach(function (k) {
          var val = combined[k];
          if (Array.isArray(val)) {
            val.forEach(function (item) {
              form.append(k + '[]', String(item));
            });
          } else if (val !== undefined && val !== null) {
            form.append(k, String(val));
          }
        });
        return fetch(cfg.ajaxUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: form.toString()
        }).then(function (r) {
          return r.json().then(function (d) {
            return { ok: r.ok, status: r.status, data: d };
          });
        });
      });
  }

  function updateCountsUI(counts) {
    if (!counts) return;
    document.querySelectorAll('[data-kpi]').forEach(function (node) {
      var key = node.getAttribute('data-kpi');
      if (counts[key] !== undefined) {
        node.textContent = String(counts[key]);
      }
    });
    document.querySelectorAll('[data-count-key]').forEach(function (node) {
      var key = node.getAttribute('data-count-key');
      if (counts[key] !== undefined) {
        node.textContent = String(counts[key]);
      }
    });
    ['rajtechbd-cal-cancel-all-upcoming', 'rajtechbd-list-cancel-all-upcoming'].forEach(function (btnId) {
      var btn = document.getElementById(btnId);
      if (btn && counts.upcoming !== undefined) {
        btn.disabled = actionBusy || Number(counts.upcoming) <= 0;
        btn.setAttribute('data-upcoming-count', String(counts.upcoming));
      }
    });
  }

  // ================= MODAL CONTROLLER =================
  var modal = document.getElementById('rajtechbd-admin-modal');
  var modalState = {
    booking: null,
    reschedTime: '',
    onMutated: null
  };

  function showModalAlert(msg, type) {
    var box = document.getElementById('rajtechbd-admin-modal-alert');
    if (!box) return;
    if (!msg) {
      box.hidden = true;
      box.className = 'rajtechbd-admin-alert';
      box.textContent = '';
      return;
    }
    box.hidden = false;
    box.className = 'rajtechbd-admin-alert is-' + (type || 'error');
    box.textContent = msg;
  }

  function openBookingModal(booking) {
    if (!modal || !booking) return;
    modalState.booking = booking;
    modalState.reschedTime = '';
    showModalAlert('');

    var refEl = document.getElementById('rajtechbd-modal-ref');
    var statusEl = document.getElementById('rajtechbd-detail-status');
    var emailEl = document.getElementById('rajtechbd-detail-email');
    var phoneEl = document.getElementById('rajtechbd-detail-phone');
    var dateEl = document.getElementById('rajtechbd-detail-date');
    var timeEl = document.getElementById('rajtechbd-detail-time');
    var subjEl = document.getElementById('rajtechbd-detail-subject');
    var notesEl = document.getElementById('rajtechbd-detail-notes');
    var createdEl = document.getElementById('rajtechbd-detail-created');
    var reschedPanel = document.getElementById('rajtechbd-reschedule-panel');

    if (refEl) refEl.textContent = booking.booking_ref || '';
    if (statusEl) {
      clearEl(statusEl);
      statusEl.appendChild(formatStatusBadge(booking.status));
    }
    if (emailEl) {
      clearEl(emailEl);
      var mailLink = el('a', '', booking.visitor_email || '');
      mailLink.href = 'mailto:' + (booking.visitor_email || '');
      emailEl.appendChild(mailLink);
    }
    if (phoneEl) {
      clearEl(phoneEl);
      if (booking.visitor_phone) {
        var phoneLink = el('a', '', booking.visitor_phone);
        phoneLink.href = 'tel:' + String(booking.visitor_phone).replace(/[^0-9+]/g, '');
        phoneEl.appendChild(phoneLink);
      } else {
        phoneEl.appendChild(el('span', 'rajtechbd-meta-muted', 'Not provided'));
      }
    }
    if (dateEl) dateEl.textContent = booking.date_full_label || booking.meeting_date || '';
    if (timeEl) {
      timeEl.textContent = (booking.time_range_label || booking.start_time || '') +
        ' (' + booking.duration_minutes + ' min • ' + (booking.timezone_label || booking.timezone || '') + ')';
    }
    if (subjEl) subjEl.textContent = booking.meeting_subject || '';
    if (notesEl) notesEl.value = booking.admin_notes || '';
    if (createdEl) createdEl.textContent = 'Created: ' + (booking.created_at_label || booking.created_at || '');
    if (reschedPanel) reschedPanel.hidden = true;

    // Enforce valid status transitions in modal footer buttons.
    var st = booking.status || 'confirmed';
    var confModalBtn = modal.querySelector('[data-modal-status="confirmed"]');
    var compModalBtn = modal.querySelector('[data-modal-status="completed"]');
    var cancModalBtn = modal.querySelector('[data-modal-status="cancelled"]');
    if (confModalBtn) confModalBtn.hidden = !(st === 'pending' || st === 'cancelled');
    if (compModalBtn) compModalBtn.hidden = !(st === 'pending' || st === 'confirmed');
    if (cancModalBtn) cancModalBtn.hidden = !(st === 'pending' || st === 'confirmed');

    modal.hidden = false;
  }

  function closeBookingModal() {
    if (!modal) return;
    modal.hidden = true;
    modalState.booking = null;
  }

  function loadRescheduleSlots(dateYmd) {
    var wrap = document.getElementById('rajtechbd-resched-slots-wrap');
    if (!wrap || !modalState.booking || !dateYmd) return;
    clearEl(wrap);
    wrap.appendChild(el('span', 'rajtechbd-meta-muted', 'Loading slots...'));

    var query = '?date=' + encodeURIComponent(dateYmd) + '&exclude_id=' + encodeURIComponent(modalState.booking.id);
    apiRequest('/slots' + query, 'GET', null, 'slots', { date: dateYmd, exclude_id: modalState.booking.id })
      .then(function (res) {
        clearEl(wrap);
        if (!res.ok || !res.data || !res.data.timeline) {
          wrap.appendChild(el('span', 'rajtechbd-meta-muted', 'Could not load slots.'));
          return;
        }
        var tl = res.data.timeline;
        if (!tl.enabled) {
          wrap.appendChild(el('span', 'rajtechbd-meta-muted', 'This weekday is marked closed in Settings. Enable custom time override to schedule anyway.'));
          return;
        }
        if (!tl.slots || tl.slots.length === 0) {
          wrap.appendChild(el('span', 'rajtechbd-meta-muted', 'No schedule slots found for this date.'));
          return;
        }

        var firstAvailable = '';
        tl.slots.forEach(function (slot) {
          var btn = el('button', 'rajtechbd-resched-slot-btn', slot.label);
          btn.type = 'button';
          btn.disabled = (slot.state === 'booked');
          if (slot.state === 'booked' && slot.booking) {
            btn.title = 'Booked: ' + slot.booking.visitor_email;
          } else if (!firstAvailable) {
            firstAvailable = slot.time;
          }
          if (modalState.reschedTime === slot.time) {
            btn.classList.add('is-selected');
          }
          btn.addEventListener('click', function () {
            modalState.reschedTime = slot.time;
            wrap.querySelectorAll('.rajtechbd-resched-slot-btn').forEach(function (b) {
              b.classList.remove('is-selected');
            });
            btn.classList.add('is-selected');
          });
          wrap.appendChild(btn);
        });

        if (!modalState.reschedTime && firstAvailable) {
          modalState.reschedTime = firstAvailable;
          var firstBtn = Array.from(wrap.querySelectorAll('.rajtechbd-resched-slot-btn')).find(function (b) { return !b.disabled; });
          if (firstBtn) firstBtn.classList.add('is-selected');
        }
      })
      .catch(function () {
        clearEl(wrap);
        wrap.appendChild(el('span', 'rajtechbd-meta-muted', 'Failed to fetch slots.'));
      });
  }

  function mutateStatus(bookingId, newStatus, notifyVisitor, fromModal, triggerBtn) {
    if (actionBusy) return Promise.resolve(null);
    actionBusy = true;
    var origText = triggerBtn ? triggerBtn.textContent : '';
    if (triggerBtn) {
      triggerBtn.disabled = true;
      triggerBtn.textContent = (newStatus === 'cancelled') ? 'Cancelling...' : 'Updating...';
    }

    return apiRequest(
      '/' + bookingId + '/status',
      'POST',
      { status: newStatus, notify_visitor: !!notifyVisitor },
      'status',
      { id: bookingId }
    ).then(function (res) {
      if (res.data && res.data.counts) updateCountsUI(res.data.counts);
      if (!res.ok || !res.data || !res.data.success) {
        var err = (res.data && res.data.message) || 'Could not update booking status.';
        if (fromModal) showModalAlert(err, 'error');
        else showAdminToast(err, 'error');
        return null;
      }
      var okMsg = res.data.message || ('Status updated to ' + newStatus + '.');
      if (fromModal && res.data.booking) {
        openBookingModal(res.data.booking);
        showModalAlert(okMsg, 'success');
      } else {
        showAdminToast(okMsg, 'success');
      }
      if (typeof modalState.onMutated === 'function') modalState.onMutated();
      return res.data.booking;
    }).catch(function () {
      var netErr = 'Network or server error while updating booking status.';
      if (fromModal) showModalAlert(netErr, 'error');
      else showAdminToast(netErr, 'error');
      return null;
    }).finally(function () {
      actionBusy = false;
      if (triggerBtn) {
        triggerBtn.disabled = false;
        triggerBtn.textContent = origText;
      }
    });
  }

  function deleteBooking(bookingId, fromModal, triggerBtn) {
    if (actionBusy) return Promise.resolve(false);
    if (!window.confirm('Permanently delete this meeting record? This cannot be undone.')) {
      return Promise.resolve(false);
    }
    actionBusy = true;
    var origText = triggerBtn ? triggerBtn.textContent : '';
    if (triggerBtn) {
      triggerBtn.disabled = true;
      triggerBtn.textContent = 'Deleting...';
    }

    return apiRequest('/' + bookingId, 'DELETE', null, 'delete', { id: bookingId })
      .then(function (res) {
        if (res.data && res.data.counts) updateCountsUI(res.data.counts);
        if (!res.ok || !res.data || !res.data.success) {
          var err = (res.data && res.data.message) || 'Could not delete booking.';
          if (fromModal) showModalAlert(err, 'error');
          else showAdminToast(err, 'error');
          return false;
        }
        if (fromModal) closeBookingModal();
        showAdminToast(res.data.message || 'Meeting record permanently deleted.', 'success');
        if (typeof modalState.onMutated === 'function') modalState.onMutated();
        return true;
      })
      .catch(function () {
        var netErr = 'Network or server error while deleting booking.';
        if (fromModal) showModalAlert(netErr, 'error');
        else showAdminToast(netErr, 'error');
        return false;
      })
      .finally(function () {
        actionBusy = false;
        if (triggerBtn) {
          triggerBtn.disabled = false;
          triggerBtn.textContent = origText;
        }
      });
  }

  function runBulkCancel(ids, scope, notifyVisitor, triggerBtn) {
    if (actionBusy) return Promise.resolve(false);
    actionBusy = true;
    var origText = triggerBtn ? triggerBtn.textContent : '';
    if (triggerBtn) {
      triggerBtn.disabled = true;
      triggerBtn.textContent = 'Cancelling...';
    }

    return apiRequest(
      '/bulk-cancel',
      'POST',
      { ids: ids || [], scope: scope || 'ids', notify_visitor: !!notifyVisitor },
      'bulk_cancel',
      {}
    )
      .then(function (res) {
        if (res.data && res.data.counts) updateCountsUI(res.data.counts);
        if (!res.ok || !res.data || !res.data.success) {
          showAdminToast((res.data && res.data.message) || 'Bulk cancellation failed.', 'error');
          return false;
        }
        showAdminToast(res.data.message || 'Selected meetings cancelled.', 'success');
        return true;
      })
      .catch(function () {
        showAdminToast('Network or server error during bulk cancellation.', 'error');
        return false;
      })
      .finally(function () {
        actionBusy = false;
        if (triggerBtn) {
          triggerBtn.disabled = false;
          triggerBtn.textContent = origText;
        }
      });
  }

  function runBulkDelete(ids, triggerBtn) {
    if (actionBusy) return Promise.resolve(false);
    actionBusy = true;
    var origText = triggerBtn ? triggerBtn.textContent : '';
    if (triggerBtn) {
      triggerBtn.disabled = true;
      triggerBtn.textContent = 'Deleting...';
    }

    return apiRequest(
      '/bulk-delete',
      'POST',
      { ids: ids || [] },
      'bulk_delete',
      {}
    )
      .then(function (res) {
        if (res.data && res.data.counts) updateCountsUI(res.data.counts);
        if (!res.ok || !res.data || !res.data.success) {
          showAdminToast((res.data && res.data.message) || 'Bulk deletion failed.', 'error');
          return false;
        }
        showAdminToast(res.data.message || 'Selected meetings permanently deleted.', 'success');
        return true;
      })
      .catch(function () {
        showAdminToast('Network or server error during bulk deletion.', 'error');
        return false;
      })
      .finally(function () {
        actionBusy = false;
        if (triggerBtn) {
          triggerBtn.disabled = false;
          triggerBtn.textContent = origText;
        }
      });
  }

  if (modal) {
    modal.querySelectorAll('[data-admin-modal-close]').forEach(function (btn) {
      btn.addEventListener('click', closeBookingModal);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) {
        closeBookingModal();
      }
    });

    modal.querySelectorAll('[data-modal-status]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!modalState.booking) return;
        var targetStatus = btn.getAttribute('data-modal-status');
        if (targetStatus === 'cancelled') {
          if (modalState.booking.status === 'completed' || modalState.booking.status === 'cancelled') {
            showModalAlert('Completed or already-cancelled meetings cannot be cancelled.', 'error');
            return;
          }
          if (!window.confirm('Cancel this meeting? Its time slot will immediately become available again.')) {
            return;
          }
        }
        var notify = (targetStatus === 'cancelled' || targetStatus === 'confirmed');
        mutateStatus(modalState.booking.id, targetStatus, notify, true, btn);
      });
    });

    var saveNotesBtn = document.getElementById('rajtechbd-save-notes-btn');
    if (saveNotesBtn) {
      saveNotesBtn.addEventListener('click', function () {
        if (!modalState.booking) return;
        var notesEl = document.getElementById('rajtechbd-detail-notes');
        apiRequest('/' + modalState.booking.id + '/notes', 'POST', { admin_notes: notesEl ? notesEl.value : '' }, 'notes', { id: modalState.booking.id })
          .then(function (res) {
            if (res.ok && res.data && res.data.success) {
              if (res.data.booking) modalState.booking = res.data.booking;
              showModalAlert('Admin notes saved.', 'success');
              if (typeof modalState.onMutated === 'function') modalState.onMutated();
            } else {
              showModalAlert((res.data && res.data.message) || 'Failed to save notes.', 'error');
            }
          });
      });
    }

    var openReschedBtn = document.getElementById('rajtechbd-open-reschedule-btn');
    var reschedPanel = document.getElementById('rajtechbd-reschedule-panel');
    var reschedDateInput = document.getElementById('rajtechbd-resched-date');
    var reschedCustomToggle = document.getElementById('rajtechbd-resched-custom-toggle');
    var reschedCustomWrap = document.getElementById('rajtechbd-resched-custom-wrap');
    var reschedCustomTime = document.getElementById('rajtechbd-resched-custom-time');
    var reschedConfirmBtn = document.getElementById('rajtechbd-resched-confirm-btn');
    var reschedCancelBtn = document.getElementById('rajtechbd-resched-cancel-btn');

    if (openReschedBtn && reschedPanel && reschedDateInput) {
      openReschedBtn.addEventListener('click', function () {
        if (!modalState.booking) return;
        reschedPanel.hidden = false;
        reschedDateInput.value = modalState.booking.meeting_date || cfg.todayDate || '';
        modalState.reschedTime = '';
        if (reschedCustomToggle) reschedCustomToggle.checked = false;
        if (reschedCustomWrap) reschedCustomWrap.hidden = true;
        if (reschedCustomTime) reschedCustomTime.value = modalState.booking.start_time || '';
        loadRescheduleSlots(reschedDateInput.value);
      });

      reschedDateInput.addEventListener('change', function () {
        modalState.reschedTime = '';
        loadRescheduleSlots(reschedDateInput.value);
      });
    }

    if (reschedCustomToggle && reschedCustomWrap) {
      reschedCustomToggle.addEventListener('change', function () {
        reschedCustomWrap.hidden = !reschedCustomToggle.checked;
      });
    }

    if (reschedCancelBtn && reschedPanel) {
      reschedCancelBtn.addEventListener('click', function () {
        reschedPanel.hidden = true;
      });
    }

    if (reschedConfirmBtn) {
      reschedConfirmBtn.addEventListener('click', function () {
        if (!modalState.booking) return;
        var allowCustom = reschedCustomToggle && reschedCustomToggle.checked;
        var targetDate = reschedDateInput ? reschedDateInput.value : '';
        var targetTime = allowCustom && reschedCustomTime ? reschedCustomTime.value : modalState.reschedTime;
        var notify = document.getElementById('rajtechbd-resched-notify');

        if (!targetDate || !targetTime) {
          showModalAlert('Please choose a valid new date and time.', 'error');
          return;
        }

        apiRequest(
          '/' + modalState.booking.id + '/reschedule',
          'POST',
          {
            meeting_date: targetDate,
            start_time: targetTime,
            allow_custom_time: !!allowCustom,
            notify_visitor: notify ? !!notify.checked : false
          },
          'reschedule',
          { id: modalState.booking.id }
        ).then(function (res) {
          if (res.data && res.data.counts) updateCountsUI(res.data.counts);
          if (!res.ok || !res.data || !res.data.success) {
            showModalAlert((res.data && res.data.message) || 'Could not reschedule meeting.', 'error');
            loadRescheduleSlots(targetDate);
            return;
          }
          if (res.data.booking) {
            openBookingModal(res.data.booking);
            showModalAlert('Meeting rescheduled successfully.', 'success');
          }
          if (typeof modalState.onMutated === 'function') modalState.onMutated();
        });
      });
    }

    var deleteBtn = document.getElementById('rajtechbd-delete-booking-btn');
    if (deleteBtn) {
      deleteBtn.addEventListener('click', function () {
        if (!modalState.booking) return;
        deleteBooking(modalState.booking.id, true, deleteBtn);
      });
    }
  }

  // ================= CALENDAR SCREEN =================
  if (screen === 'calendar') {
    var calRoot = document.getElementById('rajtechbd-admin-calendar-root');
    var periodEl = document.getElementById('rajtechbd-cal-period-label');
    var dateJump = document.getElementById('rajtechbd-cal-date-jump');
    var statusFilter = document.getElementById('rajtechbd-cal-status-filter');
    var prevBtn = document.getElementById('rajtechbd-cal-prev');
    var todayBtn = document.getElementById('rajtechbd-cal-today');
    var nextBtn = document.getElementById('rajtechbd-cal-next');

    var calBulkBar = document.getElementById('rajtechbd-cal-bulk-bar');
    var calSelectAll = document.getElementById('rajtechbd-cal-select-all');
    var calSelectedCount = document.getElementById('rajtechbd-cal-selected-count');
    var calBulkCancelBtn = document.getElementById('rajtechbd-cal-bulk-cancel');
    var calBulkDeleteBtn = document.getElementById('rajtechbd-cal-bulk-delete');
    var calBulkNotify = document.getElementById('rajtechbd-cal-bulk-notify');
    var calCancelAllBtn = document.getElementById('rajtechbd-cal-cancel-all-upcoming');

    var calState = {
      view: 'upcoming',
      anchorDate: cfg.todayDate || '',
      status: 'active',
      data: cfg.initialCalendar || null,
      selectedIds: new Set(),
      visibleMeta: new Map()
    };

    function syncCalSelectionUI() {
      var visibleIds = Array.from(calState.visibleMeta.keys());
      // Drop selections that are no longer visible in current view/filter.
      Array.from(calState.selectedIds).forEach(function (id) {
        if (!calState.visibleMeta.has(id)) {
          calState.selectedIds.delete(id);
        }
      });

      var selectedArr = Array.from(calState.selectedIds);
      var cancellableCount = selectedArr.filter(function (id) {
        var st = calState.visibleMeta.get(id);
        return st === 'pending' || st === 'confirmed';
      }).length;

      var isListCapable = (calState.view === 'upcoming' || calState.view === 'day');
      if (calBulkBar) {
        calBulkBar.hidden = !isListCapable;
      }

      if (calSelectedCount) {
        calSelectedCount.textContent = selectedArr.length + ' selected';
        calSelectedCount.classList.toggle('has-selection', selectedArr.length > 0);
      }

      if (calSelectAll) {
        calSelectAll.disabled = visibleIds.length === 0;
        calSelectAll.checked = visibleIds.length > 0 && selectedArr.length === visibleIds.length;
        calSelectAll.indeterminate = selectedArr.length > 0 && selectedArr.length < visibleIds.length;
      }

      if (calBulkCancelBtn) calBulkCancelBtn.disabled = actionBusy || cancellableCount === 0;
      if (calBulkDeleteBtn) calBulkDeleteBtn.disabled = actionBusy || selectedArr.length === 0;
    }

    function createRowCheckbox(booking, containerEl) {
      calState.visibleMeta.set(booking.id, booking.status);
      var wrap = el('label', 'rajtechbd-row-checkbox-wrap');
      wrap.addEventListener('click', function (e) { e.stopPropagation(); });
      var cb = document.createElement('input');
      cb.type = 'checkbox';
      cb.className = 'rajtechbd-row-checkbox';
      cb.value = String(booking.id);
      cb.checked = calState.selectedIds.has(booking.id);
      if (cb.checked && containerEl) {
        containerEl.classList.add('is-selected');
      }
      cb.addEventListener('click', function (e) { e.stopPropagation(); });
      cb.addEventListener('change', function () {
        if (cb.checked) calState.selectedIds.add(booking.id);
        else calState.selectedIds.delete(booking.id);
        if (containerEl) containerEl.classList.toggle('is-selected', cb.checked);
        syncCalSelectionUI();
      });
      wrap.appendChild(cb);
      return wrap;
    }

    function fetchCalendar() {
      var qs = '?view=' + encodeURIComponent(calState.view) +
        '&date=' + encodeURIComponent(calState.anchorDate) +
        '&status=' + encodeURIComponent(calState.status);
      apiRequest('/calendar' + qs, 'GET', null, 'calendar', {
        view: calState.view,
        date: calState.anchorDate,
        status: calState.status
      }).then(function (res) {
        if (res.ok && res.data && res.data.calendar) {
          calState.data = res.data.calendar;
          renderCalendar();
        } else {
          showAdminToast((res.data && res.data.message) || 'Failed to refresh schedule.', 'error');
        }
      }).catch(function () {
        showAdminToast('Network error while refreshing schedule.', 'error');
      });
    }

    function createActionButton(label, handler, cls) {
      var b = el('button', 'button button-small ' + (cls || ''), label);
      b.type = 'button';
      b.addEventListener('click', function (e) {
        e.stopPropagation();
        handler(b);
      });
      return b;
    }

    function buildMeetingRowCard(booking) {
      var card = el('div', 'rajtechbd-meeting-row-card status-' + booking.status);
      card.appendChild(createRowCheckbox(booking, card));

      var main = el('div', 'rajtechbd-row-main');

      var top = el('div', 'rajtechbd-row-top');
      top.appendChild(formatStatusBadge(booking.status));
      top.appendChild(el('span', 'rajtechbd-row-time', booking.date_label + ' • ' + booking.time_range_label));
      top.appendChild(el('span', 'rajtechbd-row-ref', booking.booking_ref));

      main.appendChild(top);
      main.appendChild(el('div', 'rajtechbd-row-subject', booking.meeting_subject));
      var emailWrap = el('div', 'rajtechbd-row-email');
      var emailLink = el('a', '', booking.visitor_email);
      emailLink.href = 'mailto:' + booking.visitor_email;
      emailLink.addEventListener('click', function (e) { e.stopPropagation(); });
      emailWrap.appendChild(emailLink);
      if (booking.visitor_phone) {
        emailWrap.appendChild(document.createTextNode(' • '));
        var phoneLink = el('a', '', booking.visitor_phone);
        phoneLink.href = 'tel:' + String(booking.visitor_phone).replace(/[^0-9+]/g, '');
        phoneLink.addEventListener('click', function (e) { e.stopPropagation(); });
        emailWrap.appendChild(phoneLink);
      }
      main.appendChild(emailWrap);

      var actions = el('div', 'rajtechbd-row-actions');
      actions.appendChild(createActionButton('Details', function () { openBookingModal(booking); }));
      if (booking.status === 'pending') {
        actions.appendChild(createActionButton('Confirm', function (btn) { mutateStatus(booking.id, 'confirmed', true, false, btn); }, 'button-primary'));
      }
      if (booking.status === 'pending' || booking.status === 'confirmed') {
        actions.appendChild(createActionButton('Complete', function (btn) { mutateStatus(booking.id, 'completed', false, false, btn); }));
        actions.appendChild(createActionButton('Cancel', function (btn) {
          if (window.confirm('Cancel this meeting and release its time slot?')) {
            mutateStatus(booking.id, 'cancelled', true, false, btn);
          }
        }, 'rajtechbd-btn-warn'));
      }
      actions.appendChild(createActionButton('Delete', function (btn) { deleteBooking(booking.id, false, btn); }, 'rajtechbd-btn-danger'));

      card.appendChild(main);
      card.appendChild(actions);
      card.addEventListener('click', function () { openBookingModal(booking); });
      return card;
    }

    function buildChip(booking) {
      var chip = el('button', 'rajtechbd-cal-chip status-' + booking.status);
      chip.type = 'button';
      chip.appendChild(el('span', 'rajtechbd-chip-time', booking.time_label));
      chip.appendChild(el('span', 'rajtechbd-chip-meta', booking.visitor_email));
      chip.appendChild(el('span', 'rajtechbd-chip-meta', booking.meeting_subject));
      chip.addEventListener('click', function (e) {
        e.stopPropagation();
        openBookingModal(booking);
      });
      return chip;
    }

    function renderUpcomingView(data) {
      var groups = data.groups || [];
      var nonEmpty = groups.filter(function (g) { return g.items && g.items.length > 0; });
      if (nonEmpty.length === 0) {
        calRoot.appendChild(el('div', 'rajtechbd-empty-state', 'No upcoming meetings match the current filter.'));
        return;
      }
      var wrap = el('div', 'rajtechbd-upcoming-groups');
      nonEmpty.forEach(function (group) {
        var section = el('div', '');
        section.appendChild(el('h3', 'rajtechbd-group-title', group.label + ' (' + group.items.length + ')'));
        var list = el('div', 'rajtechbd-upcoming-list');
        group.items.forEach(function (b) {
          list.appendChild(buildMeetingRowCard(b));
        });
        section.appendChild(list);
        wrap.appendChild(section);
      });
      calRoot.appendChild(wrap);
    }

    function renderDayView(data) {
      var tl = data.day_timeline || {};
      var banner = el('div', 'rajtechbd-day-banner');
      var statusText = tl.enabled
        ? ('Working Hours: ' + tl.work_start + ' – ' + tl.work_end + ' • Duration: ' + data.duration_minutes + ' min (Buffer: ' + data.buffer_minutes + ' min)')
        : 'This day is marked as closed / off day in Scheduling Settings.';
      banner.appendChild(el('strong', '', tl.full_label || data.period_label));
      banner.appendChild(el('span', '', statusText));
      calRoot.appendChild(banner);

      var list = el('div', 'rajtechbd-day-slots-list');
      var slots = tl.slots || [];

      if (slots.length === 0 && (!tl.all_day_bookings || tl.all_day_bookings.length === 0)) {
        calRoot.appendChild(el('div', 'rajtechbd-empty-state', 'No slots or bookings on this date.'));
        return;
      }

      slots.forEach(function (slot) {
        if (slot.state === 'booked' && slot.booking && (data.status_filter === 'active' || data.status_filter === 'all' || slot.booking.status === data.status_filter)) {
          var bookedRow = el('div', 'rajtechbd-timeline-slot is-booked status-' + slot.booking.status);
          bookedRow.appendChild(createRowCheckbox(slot.booking, bookedRow));
          bookedRow.appendChild(el('div', 'rajtechbd-timeline-time', slot.label + ' – ' + slot.end_label));
          var content = el('div', 'rajtechbd-timeline-content');
          var info = el('div', '');
          info.appendChild(formatStatusBadge(slot.booking.status));
          info.appendChild(document.createTextNode(' '));
          info.appendChild(el('strong', '', slot.booking.meeting_subject));
          info.appendChild(document.createTextNode(' — ' + slot.booking.visitor_email + (slot.booking.visitor_phone ? ' • ' + slot.booking.visitor_phone : '') + ' (' + slot.booking.booking_ref + ')'));
          content.appendChild(info);
          var dayActWrap = el('div', 'rajtechbd-row-actions');
          if (slot.booking.status === 'pending') {
            dayActWrap.appendChild(createActionButton('Confirm', function (btn) { mutateStatus(slot.booking.id, 'confirmed', true, false, btn); }, 'button-primary'));
          }
          if (slot.booking.status === 'pending' || slot.booking.status === 'confirmed') {
            dayActWrap.appendChild(createActionButton('Cancel', function (btn) {
              if (window.confirm('Cancel this meeting and release its time slot?')) {
                mutateStatus(slot.booking.id, 'cancelled', true, false, btn);
              }
            }, 'rajtechbd-btn-warn'));
          }
          dayActWrap.appendChild(createActionButton('Manage', function () { openBookingModal(slot.booking); }));
          content.appendChild(dayActWrap);
          bookedRow.appendChild(content);
          bookedRow.addEventListener('click', function () { openBookingModal(slot.booking); });
          list.appendChild(bookedRow);
        } else {
          var openRow = el('div', 'rajtechbd-timeline-slot is-available');
          openRow.appendChild(el('div', 'rajtechbd-timeline-time', slot.label + ' – ' + slot.end_label));
          var openContent = el('div', 'rajtechbd-timeline-content');
          openContent.appendChild(el('span', 'rajtechbd-open-tag', 'Available Slot'));
          openRow.appendChild(openContent);
          list.appendChild(openRow);
        }
      });

      // Off-grid or cancelled bookings when viewing all/cancelled.
      if (tl.off_grid && tl.off_grid.length > 0 && data.status_filter !== 'cancelled') {
        tl.off_grid.forEach(function (b) {
          list.appendChild(buildMeetingRowCard(b));
        });
      }

      if (data.status_filter === 'cancelled' || data.status_filter === 'all') {
        (tl.all_day_bookings || []).filter(function (b) { return b.status === 'cancelled'; }).forEach(function (b) {
          list.appendChild(buildMeetingRowCard(b));
        });
      }

      calRoot.appendChild(list);
    }

    function renderWeekView(data) {
      var grid = el('div', 'rajtechbd-week-grid');
      (data.days || []).forEach(function (day) {
        var col = el('div', 'rajtechbd-week-col' + (day.is_today ? ' is-today' : '') + (!day.enabled ? ' is-off' : ''));
        var head = el('div', 'rajtechbd-week-col-head');
        head.appendChild(el('span', 'rajtechbd-week-day-title', day.weekday_short + ' ' + day.month_short + ' ' + day.day_num));
        if (!day.enabled) {
          head.appendChild(el('span', 'rajtechbd-off-pill', 'Off'));
        } else {
          head.appendChild(el('span', 'rajtechbd-open-pill', day.open_slots_count + ' open'));
        }
        head.addEventListener('click', function () {
          switchCalendarView('day', day.date);
        });

        var body = el('div', 'rajtechbd-week-col-body');
        if (day.bookings && day.bookings.length > 0) {
          day.bookings.forEach(function (b) {
            body.appendChild(buildChip(b));
          });
        } else {
          body.appendChild(el('span', 'rajtechbd-meta-muted', day.enabled ? 'No bookings' : 'Closed'));
        }

        col.appendChild(head);
        col.appendChild(body);
        grid.appendChild(col);
      });
      calRoot.appendChild(grid);
    }

    function renderMonthView(data) {
      var wkHead = el('div', 'rajtechbd-month-grid-head');
      ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(function (w) {
        wkHead.appendChild(el('div', 'rajtechbd-month-wk-label', w));
      });
      calRoot.appendChild(wkHead);

      var grid = el('div', 'rajtechbd-month-grid');
      (data.days || []).forEach(function (day) {
        var cell = el('div', 'rajtechbd-month-cell' +
          (!day.in_month ? ' is-outside' : '') +
          (day.is_today ? ' is-today' : '') +
          (!day.enabled ? ' is-off' : ''));

        var top = el('div', 'rajtechbd-month-cell-top');
        var dayBtn = el('button', 'rajtechbd-month-day-btn', String(day.day_num));
        dayBtn.type = 'button';
        dayBtn.title = 'Open day view for ' + day.date;
        dayBtn.addEventListener('click', function () {
          switchCalendarView('day', day.date);
        });
        top.appendChild(dayBtn);

        if (!day.enabled) {
          top.appendChild(el('span', 'rajtechbd-off-pill', 'Off'));
        } else if (day.open_slots_count > 0) {
          top.appendChild(el('span', 'rajtechbd-open-pill', day.open_slots_count + ' open'));
        } else {
          top.appendChild(el('span', 'rajtechbd-off-pill', 'Full'));
        }

        cell.appendChild(top);

        var list = day.bookings || [];
        list.slice(0, 3).forEach(function (b) {
          cell.appendChild(buildChip(b));
        });

        if (list.length > 3) {
          var moreBtn = el('button', 'rajtechbd-month-day-btn', '+' + (list.length - 3) + ' more');
          moreBtn.type = 'button';
          moreBtn.addEventListener('click', function () {
            switchCalendarView('day', day.date);
          });
          cell.appendChild(moreBtn);
        }

        grid.appendChild(cell);
      });
      calRoot.appendChild(grid);
    }

    function renderCalendar() {
      var data = calState.data;
      if (!calRoot || !data) return;

      calState.visibleMeta.clear();
      updateCountsUI(data.counts);
      if (periodEl) periodEl.textContent = data.period_label || '';
      if (dateJump) dateJump.value = data.anchor_date || '';

      var isUpcoming = (data.view === 'upcoming');
      if (prevBtn) prevBtn.disabled = isUpcoming;
      if (nextBtn) nextBtn.disabled = isUpcoming;

      clearEl(calRoot);

      if (data.view === 'upcoming') renderUpcomingView(data);
      else if (data.view === 'day') renderDayView(data);
      else if (data.view === 'week') renderWeekView(data);
      else if (data.view === 'month') renderMonthView(data);

      syncCalSelectionUI();
    }

    function switchCalendarView(view, anchorDate) {
      calState.view = view;
      if (anchorDate) calState.anchorDate = anchorDate;
      document.querySelectorAll('[data-cal-view]').forEach(function (tab) {
        tab.classList.toggle('is-active', tab.getAttribute('data-cal-view') === view);
      });
      fetchCalendar();
    }

    document.querySelectorAll('[data-cal-view]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        switchCalendarView(tab.getAttribute('data-cal-view'));
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        if (calState.data && calState.data.prev_date) {
          calState.anchorDate = calState.data.prev_date;
          fetchCalendar();
        }
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        if (calState.data && calState.data.next_date) {
          calState.anchorDate = calState.data.next_date;
          fetchCalendar();
        }
      });
    }

    if (todayBtn) {
      todayBtn.addEventListener('click', function () {
        calState.anchorDate = cfg.todayDate || '';
        fetchCalendar();
      });
    }

    if (dateJump) {
      dateJump.addEventListener('change', function () {
        if (!dateJump.value) return;
        calState.anchorDate = dateJump.value;
        if (calState.view === 'upcoming') {
          switchCalendarView('day', dateJump.value);
        } else {
          fetchCalendar();
        }
      });
    }

    if (statusFilter) {
      statusFilter.addEventListener('change', function () {
        calState.status = statusFilter.value;
        calState.selectedIds.clear();
        fetchCalendar();
      });
    }

    if (calSelectAll) {
      calSelectAll.addEventListener('change', function () {
        var check = !!calSelectAll.checked;
        calState.selectedIds.clear();
        if (check) {
          calState.visibleMeta.forEach(function (_, id) {
            calState.selectedIds.add(id);
          });
        }
        calRoot.querySelectorAll('.rajtechbd-row-checkbox').forEach(function (cb) {
          cb.checked = check;
          var container = cb.closest('.rajtechbd-meeting-row-card, .rajtechbd-timeline-slot');
          if (container) container.classList.toggle('is-selected', check);
        });
        syncCalSelectionUI();
      });
    }

    if (calBulkCancelBtn) {
      calBulkCancelBtn.addEventListener('click', function () {
        var ids = Array.from(calState.selectedIds);
        var cancellable = ids.filter(function (id) {
          var st = calState.visibleMeta.get(id);
          return st === 'pending' || st === 'confirmed';
        });
        if (cancellable.length === 0) return;

        var msg = 'Cancel ' + cancellable.length + ' selected meeting(s)? Their time slots will immediately become free, and cancelled records will remain accessible under the Cancelled filter.';
        if (!window.confirm(msg)) return;

        var notify = calBulkNotify ? !!calBulkNotify.checked : false;
        runBulkCancel(ids, 'ids', notify, calBulkCancelBtn).then(function (ok) {
          if (ok) {
            calState.selectedIds.clear();
            fetchCalendar();
          }
        });
      });
    }

    if (calBulkDeleteBtn) {
      calBulkDeleteBtn.addEventListener('click', function () {
        var ids = Array.from(calState.selectedIds);
        if (ids.length === 0) return;

        if (!window.confirm('PERMANENTLY DELETE ' + ids.length + ' selected meeting record(s) from the database? This cannot be undone.')) return;

        runBulkDelete(ids, calBulkDeleteBtn).then(function (ok) {
          if (ok) {
            calState.selectedIds.clear();
            fetchCalendar();
          }
        });
      });
    }

    if (calCancelAllBtn) {
      calCancelAllBtn.addEventListener('click', function () {
        var upcomingCount = Number(calCancelAllBtn.getAttribute('data-upcoming-count') || (calState.data && calState.data.counts ? calState.data.counts.upcoming : 0) || 0);
        if (upcomingCount <= 0) return;

        if (!window.confirm('Cancel ALL ' + upcomingCount + ' active upcoming meeting(s)? Completed meetings will not be affected, and cancelled records will remain preserved in Cancelled history.')) return;

        var notify = calBulkNotify ? !!calBulkNotify.checked : false;
        runBulkCancel([], 'upcoming_active', notify, calCancelAllBtn).then(function (ok) {
          if (ok) {
            calState.selectedIds.clear();
            fetchCalendar();
          }
        });
      });
    }

    modalState.onMutated = fetchCalendar;
    renderCalendar();
  }

  // ================= ALL BOOKINGS LIST SCREEN =================
  if (screen === 'list') {
    var listRoot = document.getElementById('rajtechbd-admin-bookings-root');
    var filterForm = document.getElementById('rajtechbd-list-filter-form');
    var searchIn = document.getElementById('rajtechbd-filter-search');
    var emailIn = document.getElementById('rajtechbd-filter-email');
    var dateIn = document.getElementById('rajtechbd-filter-date');
    var resetBtn = document.getElementById('rajtechbd-filter-reset');

    var listSelectAll = document.getElementById('rajtechbd-list-select-all');
    var listSelectedCount = document.getElementById('rajtechbd-list-selected-count');
    var listBulkCancelBtn = document.getElementById('rajtechbd-list-bulk-cancel');
    var listBulkDeleteBtn = document.getElementById('rajtechbd-list-bulk-delete');
    var listBulkNotify = document.getElementById('rajtechbd-list-bulk-notify');
    var listCancelAllBtn = document.getElementById('rajtechbd-list-cancel-all-upcoming');

    var listState = {
      status: '',
      search: '',
      email: '',
      date: '',
      page: 1,
      per_page: 20,
      data: cfg.initialList || null,
      selectedIds: new Set(),
      visibleMeta: new Map()
    };

    function syncListSelectionUI() {
      var visibleIds = Array.from(listState.visibleMeta.keys());
      Array.from(listState.selectedIds).forEach(function (id) {
        if (!listState.visibleMeta.has(id)) {
          listState.selectedIds.delete(id);
        }
      });

      var selectedArr = Array.from(listState.selectedIds);
      var cancellableCount = selectedArr.filter(function (id) {
        var st = listState.visibleMeta.get(id);
        return st === 'pending' || st === 'confirmed';
      }).length;

      if (listSelectedCount) {
        listSelectedCount.textContent = selectedArr.length + ' selected';
        listSelectedCount.classList.toggle('has-selection', selectedArr.length > 0);
      }

      var allChecked = visibleIds.length > 0 && selectedArr.length === visibleIds.length;
      if (listSelectAll) {
        listSelectAll.disabled = visibleIds.length === 0;
        listSelectAll.checked = allChecked;
        listSelectAll.indeterminate = selectedArr.length > 0 && selectedArr.length < visibleIds.length;
      }

      var tableHeadCb = document.getElementById('rajtechbd-list-table-select-all');
      if (tableHeadCb) {
        tableHeadCb.checked = allChecked;
        tableHeadCb.indeterminate = selectedArr.length > 0 && selectedArr.length < visibleIds.length;
      }

      if (listBulkCancelBtn) listBulkCancelBtn.disabled = actionBusy || cancellableCount === 0;
      if (listBulkDeleteBtn) listBulkDeleteBtn.disabled = actionBusy || selectedArr.length === 0;
    }

    function fetchBookingsList() {
      var params = {
        status: listState.status,
        search: listState.search,
        email: listState.email,
        date: listState.date,
        page: listState.page,
        per_page: listState.per_page
      };
      var qs = '?' + new URLSearchParams(params).toString();
      apiRequest(qs, 'GET', null, 'list', params).then(function (res) {
        if (res.ok && res.data && res.data.data) {
          var fetched = res.data.data;
          if (fetched.page > fetched.total_pages && fetched.total_pages >= 1) {
            listState.page = fetched.total_pages;
            fetchBookingsList();
            return;
          }
          listState.data = fetched;
          renderBookingsList();
        } else {
          showAdminToast((res.data && res.data.message) || 'Failed to load bookings.', 'error');
        }
      }).catch(function () {
        showAdminToast('Network error while loading bookings.', 'error');
      });
    }

    function renderBookingsList() {
      var d = listState.data;
      if (!listRoot || !d) return;

      listState.visibleMeta.clear();
      updateCountsUI(d.counts);
      clearEl(listRoot);

      var items = d.items || [];
      if (items.length === 0) {
        listRoot.appendChild(el('div', 'rajtechbd-empty-state', 'No bookings found matching your filters.'));
        syncListSelectionUI();
        return;
      }

      var wrap = el('div', 'rajtechbd-table-wrap');
      var table = el('table', 'rajtechbd-table');
      var thead = el('thead', '');
      var headRow = el('tr', '');

      var thCb = el('th', 'rajtechbd-col-cb');
      var headCb = document.createElement('input');
      headCb.type = 'checkbox';
      headCb.id = 'rajtechbd-list-table-select-all';
      headCb.className = 'rajtechbd-row-checkbox';
      headCb.setAttribute('aria-label', 'Select all bookings on this page');
      headCb.addEventListener('change', function () {
        var check = !!headCb.checked;
        listState.selectedIds.clear();
        if (check) {
          listState.visibleMeta.forEach(function (_, id) {
            listState.selectedIds.add(id);
          });
        }
        listRoot.querySelectorAll('.rajtechbd-list-row-cb').forEach(function (cb) {
          cb.checked = check;
        });
        syncListSelectionUI();
      });
      thCb.appendChild(headCb);
      headRow.appendChild(thCb);

      ['Reference', 'Date & Time', 'Visitor Contact', 'Meeting Subject', 'Status', 'Actions'].forEach(function (h) {
        headRow.appendChild(el('th', '', h));
      });
      thead.appendChild(headRow);
      table.appendChild(thead);

      var tbody = el('tbody', '');
      items.forEach(function (b) {
        listState.visibleMeta.set(b.id, b.status);
        var tr = el('tr', '');

        var tdCb = el('td', 'rajtechbd-col-cb');
        var rowCb = document.createElement('input');
        rowCb.type = 'checkbox';
        rowCb.className = 'rajtechbd-row-checkbox rajtechbd-list-row-cb';
        rowCb.value = String(b.id);
        rowCb.checked = listState.selectedIds.has(b.id);
        rowCb.addEventListener('change', function () {
          if (rowCb.checked) listState.selectedIds.add(b.id);
          else listState.selectedIds.delete(b.id);
          syncListSelectionUI();
        });
        tdCb.appendChild(rowCb);
        tr.appendChild(tdCb);

        var tdRef = el('td', '');
        tdRef.appendChild(el('strong', '', b.booking_ref));
        tdRef.appendChild(el('div', 'rajtechbd-meta-muted', b.created_at_label || ''));
        tr.appendChild(tdRef);

        var tdDate = el('td', '');
        tdDate.appendChild(el('strong', '', b.date_label));
        tdDate.appendChild(el('div', 'rajtechbd-meta-muted', b.time_range_label));
        tr.appendChild(tdDate);

        var tdEmail = el('td', '');
        var mailA = el('a', '', b.visitor_email);
        mailA.href = 'mailto:' + b.visitor_email;
        tdEmail.appendChild(mailA);
        if (b.visitor_phone) {
          var phoneLine = el('div', 'rajtechbd-meta-muted');
          var phoneA = el('a', '', b.visitor_phone);
          phoneA.href = 'tel:' + String(b.visitor_phone).replace(/[^0-9+]/g, '');
          phoneLine.appendChild(phoneA);
          tdEmail.appendChild(phoneLine);
        }
        tr.appendChild(tdEmail);

        var tdSubj = el('td', '', b.meeting_subject);
        tr.appendChild(tdSubj);

        var tdStatus = el('td', '');
        tdStatus.appendChild(formatStatusBadge(b.status));
        tr.appendChild(tdStatus);

        var tdAct = el('td', '');
        var actWrap = el('div', 'rajtechbd-row-actions');
        var detBtn = el('button', 'button button-small', 'Details');
        detBtn.type = 'button';
        detBtn.addEventListener('click', function () { openBookingModal(b); });
        actWrap.appendChild(detBtn);

        if (b.status === 'pending') {
          var confBtn = el('button', 'button button-small', 'Confirm');
          confBtn.type = 'button';
          confBtn.addEventListener('click', function () { mutateStatus(b.id, 'confirmed', true, false, confBtn); });
          actWrap.appendChild(confBtn);
        }

        if (b.status === 'pending' || b.status === 'confirmed') {
          var compBtn = el('button', 'button button-small', 'Complete');
          compBtn.type = 'button';
          compBtn.addEventListener('click', function () { mutateStatus(b.id, 'completed', false, false, compBtn); });
          actWrap.appendChild(compBtn);

          var cancBtn = el('button', 'button button-small rajtechbd-btn-warn', 'Cancel');
          cancBtn.type = 'button';
          cancBtn.addEventListener('click', function () {
            if (window.confirm('Cancel this booking and free up its time slot?')) {
              mutateStatus(b.id, 'cancelled', true, false, cancBtn);
            }
          });
          actWrap.appendChild(cancBtn);
        }

        var delBtn = el('button', 'button button-small rajtechbd-btn-danger', 'Delete');
        delBtn.type = 'button';
        delBtn.addEventListener('click', function () { deleteBooking(b.id, false, delBtn); });
        actWrap.appendChild(delBtn);

        tdAct.appendChild(actWrap);
        tr.appendChild(tdAct);
        tbody.appendChild(tr);
      });

      table.appendChild(tbody);
      wrap.appendChild(table);
      listRoot.appendChild(wrap);

      // Pagination bar.
      var pag = el('div', 'rajtechbd-pagination');
      pag.appendChild(el('span', '', 'Showing page ' + d.page + ' of ' + d.total_pages + ' (' + d.total + ' bookings)'));

      var pagBtns = el('div', 'rajtechbd-row-actions');
      var pPrev = el('button', 'button', 'Prev');
      pPrev.type = 'button';
      pPrev.disabled = (d.page <= 1);
      pPrev.addEventListener('click', function () {
        listState.page = Math.max(1, listState.page - 1);
        fetchBookingsList();
      });

      var pNext = el('button', 'button', 'Next');
      pNext.type = 'button';
      pNext.disabled = (d.page >= d.total_pages);
      pNext.addEventListener('click', function () {
        listState.page = Math.min(d.total_pages, listState.page + 1);
        fetchBookingsList();
      });

      pagBtns.appendChild(pPrev);
      pagBtns.appendChild(pNext);
      pag.appendChild(pagBtns);
      listRoot.appendChild(pag);

      syncListSelectionUI();
    }

    if (listSelectAll) {
      listSelectAll.addEventListener('change', function () {
        var check = !!listSelectAll.checked;
        listState.selectedIds.clear();
        if (check) {
          listState.visibleMeta.forEach(function (_, id) {
            listState.selectedIds.add(id);
          });
        }
        listRoot.querySelectorAll('.rajtechbd-list-row-cb').forEach(function (cb) {
          cb.checked = check;
        });
        syncListSelectionUI();
      });
    }

    if (listBulkCancelBtn) {
      listBulkCancelBtn.addEventListener('click', function () {
        var ids = Array.from(listState.selectedIds);
        var cancellable = ids.filter(function (id) {
          var st = listState.visibleMeta.get(id);
          return st === 'pending' || st === 'confirmed';
        });
        if (cancellable.length === 0) return;

        if (!window.confirm('Cancel ' + cancellable.length + ' selected meeting(s)? Their time slots will immediately become free, and cancelled records will remain in the Cancelled tab.')) return;

        var notify = listBulkNotify ? !!listBulkNotify.checked : false;
        runBulkCancel(ids, 'ids', notify, listBulkCancelBtn).then(function (ok) {
          if (ok) {
            listState.selectedIds.clear();
            fetchBookingsList();
          }
        });
      });
    }

    if (listBulkDeleteBtn) {
      listBulkDeleteBtn.addEventListener('click', function () {
        var ids = Array.from(listState.selectedIds);
        if (ids.length === 0) return;

        if (!window.confirm('PERMANENTLY DELETE ' + ids.length + ' selected meeting record(s) from the database? This cannot be undone.')) return;

        runBulkDelete(ids, listBulkDeleteBtn).then(function (ok) {
          if (ok) {
            listState.selectedIds.clear();
            fetchBookingsList();
          }
        });
      });
    }

    if (listCancelAllBtn) {
      listCancelAllBtn.addEventListener('click', function () {
        var upcomingCount = Number(listCancelAllBtn.getAttribute('data-upcoming-count') || (listState.data && listState.data.counts ? listState.data.counts.upcoming : 0) || 0);
        if (upcomingCount <= 0) return;

        if (!window.confirm('Cancel ALL ' + upcomingCount + ' active upcoming meeting(s)? Completed meetings will not be affected, and cancelled records will remain preserved in Cancelled history.')) return;

        var notify = listBulkNotify ? !!listBulkNotify.checked : false;
        runBulkCancel([], 'upcoming_active', notify, listCancelAllBtn).then(function (ok) {
          if (ok) {
            listState.selectedIds.clear();
            fetchBookingsList();
          }
        });
      });
    }

    document.querySelectorAll('[data-list-status]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        listState.status = tab.getAttribute('data-list-status') || '';
        listState.page = 1;
        listState.selectedIds.clear();
        document.querySelectorAll('[data-list-status]').forEach(function (t) {
          t.classList.toggle('is-active', t === tab);
        });
        fetchBookingsList();
      });
    });

    if (filterForm) {
      filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        listState.search = searchIn ? searchIn.value.trim() : '';
        listState.email = emailIn ? emailIn.value.trim() : '';
        listState.date = dateIn ? dateIn.value : '';
        listState.page = 1;
        fetchBookingsList();
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (searchIn) searchIn.value = '';
        if (emailIn) emailIn.value = '';
        if (dateIn) dateIn.value = '';
        listState.search = '';
        listState.email = '';
        listState.date = '';
        listState.page = 1;
        fetchBookingsList();
      });
    }

    modalState.onMutated = fetchBookingsList;
    renderBookingsList();
  }

  // ================= SETTINGS SCREEN =================
  if (screen === 'settings') {
    var applyBulkBtn = document.getElementById('rajtechbd-apply-default-hours');
    if (applyBulkBtn) {
      applyBulkBtn.addEventListener('click', function () {
        var startEl = document.getElementById('mtg_work_start');
        var endEl = document.getElementById('mtg_work_end');
        if (!startEl || !endEl) return;
        document.querySelectorAll('.rajtechbd-day-start').forEach(function (input) {
          input.value = startEl.value;
        });
        document.querySelectorAll('.rajtechbd-day-end').forEach(function (input) {
          input.value = endEl.value;
        });
      });
    }
  }

  // Open deep-linked booking from notification email (?booking_id=...).
  if (cfg.initialBooking) {
    openBookingModal(cfg.initialBooking);
  }
})();
