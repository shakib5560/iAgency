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
        return res.json().then(function (data) {
          if (!res.ok && res.status === 404 && cfg.ajaxUrl && ajaxOp) {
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
          if (combined[k] !== undefined && combined[k] !== null) {
            form.append(k, String(combined[k]));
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

  function mutateStatus(bookingId, newStatus, notifyVisitor, fromModal) {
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
        else window.alert(err);
        return null;
      }
      if (fromModal && res.data.booking) {
        openBookingModal(res.data.booking);
        showModalAlert('Status updated to ' + newStatus + '.', 'success');
      }
      if (typeof modalState.onMutated === 'function') modalState.onMutated();
      return res.data.booking;
    });
  }

  function deleteBooking(bookingId, fromModal) {
    if (!window.confirm('Permanently delete this meeting booking? This cannot be undone.')) {
      return;
    }
    apiRequest('/' + bookingId, 'DELETE', null, 'delete', { id: bookingId })
      .then(function (res) {
        if (res.data && res.data.counts) updateCountsUI(res.data.counts);
        if (!res.ok || !res.data || !res.data.success) {
          var err = (res.data && res.data.message) || 'Could not delete booking.';
          if (fromModal) showModalAlert(err, 'error');
          else window.alert(err);
          return;
        }
        if (fromModal) closeBookingModal();
        if (typeof modalState.onMutated === 'function') modalState.onMutated();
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
        if (targetStatus === 'cancelled' && !window.confirm('Cancel this meeting? Its time slot will immediately become available again.')) {
          return;
        }
        var notify = (targetStatus === 'cancelled' || targetStatus === 'confirmed');
        mutateStatus(modalState.booking.id, targetStatus, notify, true);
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
        deleteBooking(modalState.booking.id, true);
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

    var calState = {
      view: 'upcoming',
      anchorDate: cfg.todayDate || '',
      status: 'active',
      data: cfg.initialCalendar || null
    };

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
        }
      });
    }

    function createActionButton(label, handler, cls) {
      var b = el('button', 'button button-small ' + (cls || ''), label);
      b.type = 'button';
      b.addEventListener('click', function (e) {
        e.stopPropagation();
        handler();
      });
      return b;
    }

    function buildMeetingRowCard(booking) {
      var card = el('div', 'rajtechbd-meeting-row-card status-' + booking.status);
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
        actions.appendChild(createActionButton('Confirm', function () { mutateStatus(booking.id, 'confirmed', true, false); }, 'button-primary'));
      }
      if (booking.status !== 'completed' && booking.status !== 'cancelled') {
        actions.appendChild(createActionButton('Complete', function () { mutateStatus(booking.id, 'completed', false, false); }));
      }
      if (booking.status !== 'cancelled') {
        actions.appendChild(createActionButton('Cancel', function () {
          if (window.confirm('Cancel this meeting and release its time slot?')) {
            mutateStatus(booking.id, 'cancelled', true, false);
          }
        }, 'rajtechbd-btn-warn'));
      }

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
            dayActWrap.appendChild(createActionButton('Confirm', function () { mutateStatus(slot.booking.id, 'confirmed', true, false); }, 'button-primary'));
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
        fetchCalendar();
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

    var listState = {
      status: '',
      search: '',
      email: '',
      date: '',
      page: 1,
      per_page: 20,
      data: cfg.initialList || null
    };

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
          listState.data = res.data.data;
          renderBookingsList();
        }
      });
    }

    function renderBookingsList() {
      var d = listState.data;
      if (!listRoot || !d) return;

      updateCountsUI(d.counts);
      clearEl(listRoot);

      var items = d.items || [];
      if (items.length === 0) {
        listRoot.appendChild(el('div', 'rajtechbd-empty-state', 'No bookings found matching your filters.'));
        return;
      }

      var wrap = el('div', 'rajtechbd-table-wrap');
      var table = el('table', 'rajtechbd-table');
      var thead = el('thead', '');
      var headRow = el('tr', '');
      ['Reference', 'Date & Time', 'Visitor Contact', 'Meeting Subject', 'Status', 'Actions'].forEach(function (h) {
        headRow.appendChild(el('th', '', h));
      });
      thead.appendChild(headRow);
      table.appendChild(thead);

      var tbody = el('tbody', '');
      items.forEach(function (b) {
        var tr = el('tr', '');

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
          confBtn.addEventListener('click', function () { mutateStatus(b.id, 'confirmed', true, false); });
          actWrap.appendChild(confBtn);
        }

        if (b.status !== 'completed' && b.status !== 'cancelled') {
          var compBtn = el('button', 'button button-small', 'Complete');
          compBtn.type = 'button';
          compBtn.addEventListener('click', function () { mutateStatus(b.id, 'completed', false, false); });
          actWrap.appendChild(compBtn);
        }

        if (b.status !== 'cancelled') {
          var cancBtn = el('button', 'button button-small rajtechbd-btn-warn', 'Cancel');
          cancBtn.type = 'button';
          cancBtn.addEventListener('click', function () {
            if (window.confirm('Cancel this booking and free up its time slot?')) {
              mutateStatus(b.id, 'cancelled', true, false);
            }
          });
          actWrap.appendChild(cancBtn);
        }

        var delBtn = el('button', 'button button-small rajtechbd-btn-danger', 'Delete');
        delBtn.type = 'button';
        delBtn.addEventListener('click', function () { deleteBooking(b.id, false); });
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
    }

    document.querySelectorAll('[data-list-status]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        listState.status = tab.getAttribute('data-list-status') || '';
        listState.page = 1;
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
