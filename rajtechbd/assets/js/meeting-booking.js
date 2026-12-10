/**
 * RajTech BD — Frontend Meeting Booking Popup Controller
 * Zero-dependency vanilla ES6 with real-time REST/AJAX availability,
 * conflict auto-refresh, accessible keyboard navigation, and session control.
 */
(function () {
  'use strict';

  var cfg = window.rajtechbdMeetingConfig || {};
  var strings = cfg.strings || {};
  var SESSION_DISMISS_KEY = 'rajtechbd_meeting_popup_dismissed';

  var modal = document.getElementById('rajtechbd-booking-modal');
  if (!modal) {
    return;
  }

  var dialog = modal.querySelector('.rajtechbd-mtg-dialog');
  var cableSvg = document.getElementById('rajtechbd-mtg-cables');
  var cableGroups = [];
  if (cableSvg) {
    ['tl', 'tr', 'bl', 'br'].forEach(function (corner) {
      var grp = cableSvg.querySelector('[data-corner="' + corner + '"]');
      if (grp) {
        cableGroups.push({
          corner: corner,
          shadow: grp.querySelector('.rajtechbd-mtg-cable-shadow'),
          wire: grp.querySelector('.rajtechbd-mtg-cable-wire'),
          pin: grp.querySelector('.rajtechbd-mtg-cable-pin')
        });
      }
    });
  }
  var reducedMotionQuery = typeof window.matchMedia === 'function'
    ? window.matchMedia('(prefers-reduced-motion: reduce)')
    : null;

  var form = document.getElementById('rajtechbd-mtg-form');
  var daysWrap = document.getElementById('rajtechbd-mtg-days');
  var slotsWrap = document.getElementById('rajtechbd-mtg-slots');
  var emailInput = document.getElementById('rajtechbd-mtg-email');
  var phoneInput = document.getElementById('rajtechbd-mtg-phone');
  var subjectInput = document.getElementById('rajtechbd-mtg-subject');
  var charCountEl = document.getElementById('rajtechbd-mtg-char-count');
  var timeLabelEl = document.getElementById('rajtechbd-mtg-time-label');
  var monthSpanEl = document.getElementById('rajtechbd-mtg-month-span');
  var tzLabelEl = document.getElementById('rajtechbd-mtg-tz-label');
  var durationBadgeEl = document.getElementById('rajtechbd-mtg-duration-badge');
  var summaryEl = document.getElementById('rajtechbd-mtg-summary');
  var submitBtn = document.getElementById('rajtechbd-mtg-submit-btn');
  var alertEl = document.getElementById('rajtechbd-mtg-alert');
  var successView = document.getElementById('rajtechbd-mtg-success');
  var bookAnotherBtn = document.getElementById('rajtechbd-mtg-book-another');
  var downloadPngBtn = document.getElementById('rajtechbd-mtg-download-png');
  var downloadPdfBtn = document.getElementById('rajtechbd-mtg-download-pdf');
  var tokenInput = document.getElementById('rajtechbd-mtg-request-token');
  var hpInput = document.getElementById('rajtechbd-mtg-hp-url');

  var emailErrEl = document.getElementById('rajtechbd-mtg-email-err');
  var phoneErrEl = document.getElementById('rajtechbd-mtg-phone-err');
  var dateErrEl = document.getElementById('rajtechbd-mtg-date-err');
  var timeErrEl = document.getElementById('rajtechbd-mtg-time-err');
  var subjectErrEl = document.getElementById('rajtechbd-mtg-subject-err');

  var confRefEl = document.getElementById('rajtechbd-conf-ref');
  var confDateEl = document.getElementById('rajtechbd-conf-date');
  var confTimeEl = document.getElementById('rajtechbd-conf-time');
  var confEmailEl = document.getElementById('rajtechbd-conf-email');
  var confPhoneEl = document.getElementById('rajtechbd-conf-phone');
  var confSubjectEl = document.getElementById('rajtechbd-conf-subject');

  var state = {
    availability: null,
    selectedDate: '',
    selectedTime: '',
    isSubmitting: false,
    isLoadingAvail: false,
    lastFocusedEl: null,
    requestToken: '',
    lastBooking: null,
    cableRafId: 0,
    cableResizeScheduled: false,
    cableReach: 0,
    cableObserver: null
  };

  function generateToken() {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
      return window.crypto.randomUUID();
    }
    return 'mtg-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
  }

  function resetToken() {
    state.requestToken = generateToken();
    if (tokenInput) {
      tokenInput.value = state.requestToken;
    }
  }

  function isSessionDismissed() {
    try {
      return !!sessionStorage.getItem(SESSION_DISMISS_KEY);
    } catch (e) {
      return false;
    }
  }

  function markSessionDismissed() {
    try {
      sessionStorage.setItem(SESSION_DISMISS_KEY, '1');
    } catch (e) {
      // Ignore storage restriction errors.
    }
  }

  function isElementorContext() {
    return (
      window.location.href.indexOf('elementor-preview') !== -1 ||
      (document.body && document.body.classList.contains('elementor-editor-active'))
    );
  }

  function clearEl(el) {
    while (el && el.firstChild) {
      el.removeChild(el.firstChild);
    }
  }

  function showAlert(msg, type) {
    if (!alertEl) return;
    if (!msg) {
      alertEl.hidden = true;
      alertEl.className = 'rajtechbd-mtg-alert';
      clearEl(alertEl);
      return;
    }
    alertEl.hidden = false;
    alertEl.className = 'rajtechbd-mtg-alert is-' + (type || 'error');
    alertEl.textContent = msg;
  }

  function setFieldError(errEl, inputEl, message) {
    if (errEl) {
      if (message) {
        errEl.textContent = message;
        errEl.hidden = false;
      } else {
        errEl.textContent = '';
        errEl.hidden = true;
      }
    }
    if (inputEl) {
      if (message) {
        inputEl.classList.add('has-error');
        inputEl.setAttribute('aria-invalid', 'true');
      } else {
        inputEl.classList.remove('has-error');
        inputEl.removeAttribute('aria-invalid');
      }
    }
  }

  function isValidEmail(val) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(String(val || '').trim());
  }

  function isValidPhone(val) {
    var clean = String(val || '').trim();
    if (!clean || clean.length > 40 || !/^[0-9+\-\s()]+$/.test(clean)) {
      return false;
    }
    var digits = clean.replace(/\D+/g, '');
    return digits.length >= 7 && digits.length <= 20;
  }

  function closeMobileDrawerIfOpen() {
    var drawer = document.getElementById('mobile-menu-drawer');
    var overlay = document.getElementById('mobile-menu-overlay');
    if (drawer && !drawer.classList.contains('hidden')) {
      drawer.classList.add('hidden');
      if (overlay) overlay.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  function prefersReducedMotion() {
    return !!(reducedMotionQuery && reducedMotionQuery.matches);
  }

  function syncCableGeometry(reach) {
    if (!cableSvg || !dialog || cableGroups.length === 0) return;

    var vw = document.documentElement.clientWidth || window.innerWidth || 0;
    var vh = document.documentElement.clientHeight || window.innerHeight || 0;
    if (!vw || !vh) return;

    var rect = dialog.getBoundingClientRect();
    if (!rect.width || !rect.height) return;

    var clamped = Math.max(0, Math.min(1, typeof reach === 'number' ? reach : 1));
    var left = rect.left + 0.5;
    var right = rect.right - 0.5;
    var top = rect.top + 0.5;
    var bottom = rect.bottom - 0.5;

    for (var i = 0; i < cableGroups.length; i++) {
      var item = cableGroups[i];
      var x1, y1, x2, y2;

      if (item.corner === 'tl') {
        x1 = left; y1 = top; x2 = 0; y2 = 0;
      } else if (item.corner === 'tr') {
        x1 = right; y1 = top; x2 = vw; y2 = 0;
      } else if (item.corner === 'bl') {
        x1 = left; y1 = bottom; x2 = 0; y2 = vh;
      } else {
        x1 = right; y1 = bottom; x2 = vw; y2 = vh;
      }

      var curX2 = x1 + (x2 - x1) * clamped;
      var curY2 = y1 + (y2 - y1) * clamped;

      if (item.wire) {
        item.wire.setAttribute('x1', x1.toFixed(1));
        item.wire.setAttribute('y1', y1.toFixed(1));
        item.wire.setAttribute('x2', curX2.toFixed(1));
        item.wire.setAttribute('y2', curY2.toFixed(1));
      }
      if (item.shadow) {
        item.shadow.setAttribute('x1', x1.toFixed(1));
        item.shadow.setAttribute('y1', (y1 + 0.9).toFixed(1));
        item.shadow.setAttribute('x2', curX2.toFixed(1));
        item.shadow.setAttribute('y2', (curY2 + 0.9).toFixed(1));
      }
      if (item.pin) {
        item.pin.setAttribute('x', (x1 - 2.5).toFixed(1));
        item.pin.setAttribute('y', (y1 - 2.5).toFixed(1));
      }
    }
  }

  function scheduleCableSync() {
    if (state.cableRafId || state.cableResizeScheduled || !modal.classList.contains('is-open')) {
      return;
    }
    state.cableResizeScheduled = true;
    var raf = typeof window.requestAnimationFrame === 'function'
      ? window.requestAnimationFrame
      : function (fn) { return window.setTimeout(fn, 16); };

    raf(function () {
      state.cableResizeScheduled = false;
      if (modal.classList.contains('is-open')) {
        syncCableGeometry(state.cableReach || 1);
      }
    });
  }

  function stopCableAnim() {
    if (state.cableRafId && typeof window.cancelAnimationFrame === 'function') {
      window.cancelAnimationFrame(state.cableRafId);
      state.cableRafId = 0;
    }
  }

  function startCableTransition(mode) {
    if (!cableSvg || !dialog || cableGroups.length === 0) return;
    stopCableAnim();

    var isOpening = mode === 'open';
    if (prefersReducedMotion() || typeof window.requestAnimationFrame !== 'function') {
      state.cableReach = isOpening ? 1 : 0;
      cableSvg.style.opacity = isOpening ? '1' : '0';
      syncCableGeometry(state.cableReach);
      return;
    }

    var duration = isOpening ? 290 : 170;
    var startTime = 0;

    var step = function (now) {
      if (!startTime) startTime = now;
      var elapsed = now - startTime;
      var rawT = Math.min(1, elapsed / duration);
      var eased = 1 - Math.pow(1 - rawT, 4);

      if (isOpening) {
        // Cables tighten outward just ahead of the modal lock-in settle.
        var wireT = Math.min(1, rawT / 0.78);
        var wireEased = 1 - Math.pow(1 - wireT, 3);
        state.cableReach = 0.08 + 0.92 * wireEased;
        cableSvg.style.opacity = (0.38 + 0.62 * eased).toFixed(3);
      } else {
        state.cableReach = 1 - 0.65 * eased;
        cableSvg.style.opacity = (1 - eased).toFixed(3);
      }

      syncCableGeometry(state.cableReach);

      if (rawT < 1) {
        state.cableRafId = window.requestAnimationFrame(step);
      } else {
        state.cableRafId = 0;
        if (isOpening) {
          state.cableReach = 1;
          cableSvg.style.opacity = '1';
          syncCableGeometry(1);
        } else {
          state.cableReach = 0;
          cableSvg.style.opacity = '0';
        }
      }
    };

    state.cableRafId = window.requestAnimationFrame(step);
  }

  function initCableObserver() {
    if (!cableSvg || !dialog) return;

    window.addEventListener('resize', scheduleCableSync, { passive: true });
    if (typeof window.ResizeObserver === 'function' && !state.cableObserver) {
      state.cableObserver = new window.ResizeObserver(function () {
        scheduleCableSync();
      });
      state.cableObserver.observe(dialog);
    }
  }

  function openModal(options) {
    var opts = options || {};
    closeMobileDrawerIfOpen();

    if (!opts.preserveSuccess) {
      showFormView();
    }
    if (!opts.preserveAlert) {
      showAlert('');
    }

    state.lastFocusedEl = document.activeElement;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.documentElement.style.overflow = 'hidden';

    if (!prefersReducedMotion()) {
      syncCableGeometry(0.08);
    }
    startCableTransition('open');

    if (!state.requestToken) {
      resetToken();
    }

    if (opts.refresh !== false) {
      fetchAvailability();
    }

    window.setTimeout(function () {
      var target = (successView && !successView.hidden)
        ? document.getElementById('rajtechbd-mtg-close-btn')
        : (emailInput || document.getElementById('rajtechbd-mtg-close-btn'));
      if (target && typeof target.focus === 'function') {
        target.focus();
      }
    }, 60);
  }

  function closeModal() {
    startCableTransition('close');
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.documentElement.style.overflow = '';
    markSessionDismissed();

    if (window.location.hash === '#rajtechbd-booking-modal' && window.history && window.history.replaceState) {
      window.history.replaceState(null, '', window.location.pathname + window.location.search);
    }

    if (state.lastFocusedEl && typeof state.lastFocusedEl.focus === 'function') {
      state.lastFocusedEl.focus();
      state.lastFocusedEl = null;
    }
  }

  function showFormView() {
    if (form) form.hidden = false;
    if (successView) successView.hidden = true;
    scheduleCableSync();
  }

  function showSuccessView(booking) {
    state.lastBooking = booking || null;
    if (form) form.hidden = true;
    if (successView) successView.hidden = false;
    showAlert('');
    markSessionDismissed();

    if (confRefEl) confRefEl.textContent = booking.booking_ref || '';
    if (confDateEl) confDateEl.textContent = booking.date_full_label || booking.date_label || booking.meeting_date || '';
    if (confTimeEl) {
      confTimeEl.textContent = (booking.time_range_label || booking.time_label || booking.start_time || '') +
        (booking.timezone_label ? ' (' + booking.timezone_label + ')' : '');
    }
    if (confEmailEl) confEmailEl.textContent = booking.visitor_email || '';
    if (confPhoneEl) confPhoneEl.textContent = booking.visitor_phone || '-';
    if (confSubjectEl) confSubjectEl.textContent = booking.meeting_subject || '';
    scheduleCableSync();
  }

  function getCurrentConfirmationData() {
    var b = state.lastBooking || {};
    var timeTxt = b.time_range_label
      ? (b.time_range_label + (b.timezone_label ? ' (' + b.timezone_label + ')' : ''))
      : (confTimeEl ? confTimeEl.textContent.trim() : '');

    return {
      ref: b.booking_ref || (confRefEl ? confRefEl.textContent.trim() : 'CONFIRMED'),
      date: b.date_full_label || b.date_label || b.meeting_date || (confDateEl ? confDateEl.textContent.trim() : ''),
      time: timeTxt,
      email: b.visitor_email || (confEmailEl ? confEmailEl.textContent.trim() : ''),
      phone: b.visitor_phone || (confPhoneEl ? confPhoneEl.textContent.trim() : ''),
      subject: b.meeting_subject || (confSubjectEl ? confSubjectEl.textContent.trim() : ''),
      siteName: cfg.siteName || 'RajTech BD Limited',
      siteUrl: String(cfg.siteUrl || window.location.origin || '').replace(/\/$/, '')
    };
  }

  function drawRoundedRect(ctx, x, y, w, h, r) {
    var radius = Math.min(r, w / 2, h / 2);
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + w - radius, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + radius);
    ctx.lineTo(x + w, y + h - radius);
    ctx.quadraticCurveTo(x + w, y + h, x + w - radius, y + h);
    ctx.lineTo(x + radius, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - radius);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
    ctx.closePath();
  }

  function wrapCanvasLines(ctx, text, maxWidth, maxLines) {
    var raw = String(text || '').replace(/\s+/g, ' ').trim();
    if (!raw) return ['-'];

    var words = raw.split(' ');
    var lines = [];
    var current = '';

    for (var i = 0; i < words.length; i++) {
      var word = words[i];
      var candidate = current ? (current + ' ' + word) : word;
      if (ctx.measureText(candidate).width <= maxWidth) {
        current = candidate;
      } else {
        if (current) {
          lines.push(current);
          current = word;
        } else {
          // Break single oversized token by character width.
          var chunk = '';
          for (var c = 0; c < word.length; c++) {
            if (ctx.measureText(chunk + word[c]).width > maxWidth && chunk) {
              lines.push(chunk);
              chunk = word[c];
            } else {
              chunk += word[c];
            }
          }
          current = chunk;
        }
      }
      if (maxLines && lines.length >= maxLines) {
        break;
      }
    }

    if (current && (!maxLines || lines.length < maxLines)) {
      lines.push(current);
    }

    if (maxLines && lines.length === maxLines && i < words.length) {
      lines[maxLines - 1] = lines[maxLines - 1].replace(/\s*$/, '') + '...';
    }

    return lines;
  }

  function renderBookingReceiptCanvas(data) {
    var cardW = 1200;
    var outerPad = 48;
    var boxX = outerPad;
    var boxW = cardW - outerPad * 2;
    var fontStack = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif';

    var measureCanvas = document.createElement('canvas');
    var mCtx = measureCanvas.getContext('2d');
    mCtx.font = '700 22px ' + fontStack;
    var subjectLines = wrapCanvasLines(mCtx, data.subject, boxW - 280, 4);
    var lineHeight = 32;
    var subjectHeight = Math.max(lineHeight, subjectLines.length * lineHeight);

    var headerH = 118;
    var heroH = 172;
    var standardRowH = 66;
    var subjectRowH = 38 + subjectHeight;
    var detailsPadY = 16;
    var detailsBoxH = (standardRowH * 5) + subjectRowH + detailsPadY;
    var linkNoteH = 60;
    var footerH = 68;
    var mainW = cardW - outerPad * 2;
    var mainH = headerH + heroH + detailsBoxH + 18 + linkNoteH + 22 + footerH;
    var cardH = outerPad * 2 + mainH;

    var canvas = document.createElement('canvas');
    canvas.width = cardW;
    canvas.height = cardH;
    var ctx = canvas.getContext('2d');

    // Solid light canvas background (ensures clean white margins for JPEG/PDF export).
    ctx.fillStyle = '#F8FAFC';
    ctx.fillRect(0, 0, cardW, cardH);

    // Outer white card with subtle border.
    var mainX = outerPad;
    var mainY = outerPad;
    drawRoundedRect(ctx, mainX, mainY, mainW, mainH, 20);
    ctx.fillStyle = '#FFFFFF';
    ctx.fill();
    ctx.lineWidth = 2;
    ctx.strokeStyle = '#E2E8F0';
    ctx.stroke();

    // Dark navy top header matching modal header.
    ctx.save();
    drawRoundedRect(ctx, mainX, mainY, mainW, mainH, 20);
    ctx.clip();

    ctx.fillStyle = '#0B1528';
    ctx.fillRect(mainX, mainY, mainW, headerH);
    ctx.fillStyle = '#0284C7';
    ctx.fillRect(mainX, mainY + headerH - 6, mainW, 6);

    ctx.fillStyle = '#94A3B8';
    ctx.font = '700 18px ' + fontStack;
    ctx.textAlign = 'left';
    ctx.textBaseline = 'middle';
    ctx.fillText(String(data.siteName || 'RAJTECH BD LIMITED').toUpperCase(), mainX + 42, mainY + 40);

    ctx.fillStyle = '#FFFFFF';
    ctx.font = '700 30px ' + fontStack;
    ctx.fillText('Meeting Confirmation', mainX + 42, mainY + 80);

    // Checkmark circle.
    var centerX = cardW / 2;
    var iconCY = mainY + headerH + 54;
    ctx.beginPath();
    ctx.arc(centerX, iconCY, 32, 0, Math.PI * 2);
    ctx.fillStyle = '#DCFCE7';
    ctx.fill();

    ctx.beginPath();
    ctx.moveTo(centerX - 13, iconCY + 1);
    ctx.lineTo(centerX - 3, iconCY + 11);
    ctx.lineTo(centerX + 15, iconCY - 9);
    ctx.strokeStyle = '#15803D';
    ctx.lineWidth = 5;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.stroke();

    // Title & subtitle.
    ctx.fillStyle = '#0F172A';
    ctx.font = '800 34px ' + fontStack;
    ctx.textAlign = 'center';
    ctx.fillText('Meeting Scheduled', centerX, iconCY + 62);

    ctx.fillStyle = '#475569';
    ctx.font = '400 20px ' + fontStack;
    ctx.fillText('Official booking receipt and confirmation summary.', centerX, iconCY + 102);

    // Inner grey details card matching .rajtechbd-mtg-confirm-card.
    var innerX = mainX + 42;
    var innerY = mainY + headerH + heroH;
    var innerW = mainW - 84;
    drawRoundedRect(ctx, innerX, innerY, innerW, detailsBoxH, 16);
    ctx.fillStyle = '#F8FAFC';
    ctx.fill();
    ctx.lineWidth = 1.5;
    ctx.strokeStyle = '#E2E8F0';
    ctx.stroke();

    var rows = [
      { label: 'Reference', value: data.ref || '-' },
      { label: 'Date', value: data.date || '-' },
      { label: 'Time', value: data.time || '-' },
      { label: 'Email', value: data.email || '-' },
      { label: 'Phone', value: data.phone || '-' }
    ];

    var rowY = innerY + 8;
    for (var r = 0; r < rows.length; r++) {
      var midY = rowY + standardRowH / 2;
      ctx.fillStyle = '#64748B';
      ctx.font = '600 21px ' + fontStack;
      ctx.textAlign = 'left';
      ctx.fillText(rows[r].label, innerX + 28, midY);

      ctx.fillStyle = '#0F172A';
      ctx.font = '700 22px ' + fontStack;
      ctx.textAlign = 'right';
      ctx.fillText(String(rows[r].value), innerX + innerW - 28, midY, innerW - 250);

      ctx.strokeStyle = '#E2E8F0';
      ctx.lineWidth = 1.5;
      ctx.beginPath();
      ctx.moveTo(innerX + 24, rowY + standardRowH);
      ctx.lineTo(innerX + innerW - 24, rowY + standardRowH);
      ctx.stroke();

      rowY += standardRowH;
    }

    // Subject row (multi-line supported).
    ctx.fillStyle = '#64748B';
    ctx.font = '600 21px ' + fontStack;
    ctx.textAlign = 'left';
    ctx.fillText('Subject', innerX + 28, rowY + 34);

    ctx.fillStyle = '#0F172A';
    ctx.font = '700 22px ' + fontStack;
    ctx.textAlign = 'right';
    for (var sl = 0; sl < subjectLines.length; sl++) {
      ctx.fillText(subjectLines[sl], innerX + innerW - 28, rowY + 34 + (sl * lineHeight));
    }

    // Meeting link reminder bar below details card.
    var noteY = innerY + detailsBoxH + 18;
    var noteText = strings.meetingLinkNote || "We'll send your Google Meet or Microsoft Teams link via email 15 minutes before the meeting starts.";
    drawRoundedRect(ctx, innerX, noteY, innerW, linkNoteH, 10);
    ctx.fillStyle = '#F0F9FF';
    ctx.fill();
    ctx.lineWidth = 1.5;
    ctx.strokeStyle = '#BAE6FD';
    ctx.stroke();

    ctx.fillStyle = '#0369A1';
    ctx.font = '600 18px ' + fontStack;
    ctx.textAlign = 'center';
    ctx.fillText(noteText, centerX, noteY + linkNoteH / 2, innerW - 36);

    // Card footer strip.
    var footY = mainY + mainH - 34;
    ctx.fillStyle = '#64748B';
    ctx.font = '600 18px ' + fontStack;
    ctx.textAlign = 'left';
    ctx.fillText(data.siteName || 'RajTech BD Limited', mainX + 42, footY);

    ctx.textAlign = 'right';
    ctx.fillStyle = '#0284C7';
    ctx.fillText(data.siteUrl || '', mainX + mainW - 42, footY);

    ctx.restore();
    return canvas;
  }

  function sanitizeFilenameSlug(str) {
    return String(str || 'confirmation').replace(/[^a-zA-Z0-9_-]+/g, '-').replace(/^-+|-+$/g, '') || 'confirmation';
  }

  function triggerBlobDownload(blob, filename) {
    var url = URL.createObjectURL(blob);
    var link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    window.setTimeout(function () {
      if (link.parentNode) link.parentNode.removeChild(link);
      URL.revokeObjectURL(url);
    }, 5000);
  }

  function asciiBytes(str) {
    var arr = new Uint8Array(str.length);
    for (var i = 0; i < str.length; i++) {
      arr[i] = str.charCodeAt(i) & 0xff;
    }
    return arr;
  }

  function buildPdfFromJpeg(jpegBytes, imgWidth, imgHeight) {
    var pageW = 595;
    var pageH = 842;
    var margin = 36;
    var scale = Math.min((pageW - margin * 2) / imgWidth, (pageH - margin * 2) / imgHeight);
    var drawW = (imgWidth * scale).toFixed(2);
    var drawH = (imgHeight * scale).toFixed(2);
    var posX = ((pageW - Number(drawW)) / 2).toFixed(2);
    var posY = (pageH - 72 - Number(drawH)).toFixed(2);

    var chunks = [];
    var totalLen = 0;
    var pushBytes = function (bytes) {
      chunks.push(bytes);
      totalLen += bytes.length;
    };
    var pushAscii = function (str) {
      pushBytes(asciiBytes(str));
    };

    // PDF 1.4 binary header.
    pushBytes(new Uint8Array([0x25, 0x50, 0x44, 0x46, 0x2d, 0x31, 0x2e, 0x34, 0x0a, 0x25, 0xe2, 0xe3, 0xcf, 0xd3, 0x0a]));

    var offsets = [];
    offsets.push(totalLen);
    pushAscii('1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n');

    offsets.push(totalLen);
    pushAscii('2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n');

    offsets.push(totalLen);
    pushAscii('3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + pageW + ' ' + pageH + '] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>\nendobj\n');

    offsets.push(totalLen);
    pushAscii('4 0 obj\n<< /Type /XObject /Subtype /Image /Width ' + imgWidth + ' /Height ' + imgHeight + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + jpegBytes.length + ' >>\nstream\n');
    pushBytes(jpegBytes);
    pushAscii('\nendstream\nendobj\n');

    var contentStream = 'q\n' + drawW + ' 0 0 ' + drawH + ' ' + posX + ' ' + posY + ' cm\n/Im0 Do\nQ\n';
    var contentBytes = asciiBytes(contentStream);
    offsets.push(totalLen);
    pushAscii('5 0 obj\n<< /Length ' + contentBytes.length + ' >>\nstream\n');
    pushBytes(contentBytes);
    pushAscii('\nendstream\nendobj\n');

    var xrefOffset = totalLen;
    pushAscii('xref\n0 ' + (offsets.length + 1) + '\n0000000000 65535 f \n');
    for (var i = 0; i < offsets.length; i++) {
      var offStr = String(offsets[i]);
      while (offStr.length < 10) offStr = '0' + offStr;
      pushAscii(offStr + ' 00000 n \n');
    }

    pushAscii('trailer\n<< /Size ' + (offsets.length + 1) + ' /Root 1 0 R >>\nstartxref\n' + xrefOffset + '\n%%EOF\n');

    var out = new Uint8Array(totalLen);
    var cursor = 0;
    for (var j = 0; j < chunks.length; j++) {
      out.set(chunks[j], cursor);
      cursor += chunks[j].length;
    }
    return new Blob([out], { type: 'application/pdf' });
  }

  function handleDownloadConfirmation(format) {
    var data = getCurrentConfirmationData();
    var fileBase = 'meeting-' + sanitizeFilenameSlug(data.ref);
    var btn = format === 'pdf' ? downloadPdfBtn : downloadPngBtn;
    var defaultLabel = format === 'pdf' ? (strings.downloadPdf || 'Download PDF') : (strings.downloadPng || 'Download PNG');
    var labelSpan = btn ? btn.querySelector('span') : null;
    var asyncPending = false;
    var resetBtn = function () {
      if (btn) btn.disabled = false;
      if (labelSpan) labelSpan.textContent = defaultLabel;
    };

    if (btn) btn.disabled = true;
    if (labelSpan) labelSpan.textContent = strings.downloading || 'Preparing...';

    try {
      var canvas = renderBookingReceiptCanvas(data);

      if (format === 'png') {
        if (typeof canvas.toBlob === 'function') {
          asyncPending = true;
          canvas.toBlob(function (blob) {
            if (blob) {
              triggerBlobDownload(blob, fileBase + '.png');
            }
            resetBtn();
          }, 'image/png');
          return;
        }
        var pngUrl = canvas.toDataURL('image/png');
        var pngBin = window.atob(pngUrl.split(',')[1]);
        var pngBytes = new Uint8Array(pngBin.length);
        for (var p = 0; p < pngBin.length; p++) pngBytes[p] = pngBin.charCodeAt(p);
        triggerBlobDownload(new Blob([pngBytes], { type: 'image/png' }), fileBase + '.png');
      } else {
        var jpgUrl = canvas.toDataURL('image/jpeg', 0.95);
        var jpgBin = window.atob(jpgUrl.split(',')[1]);
        var jpgBytes = new Uint8Array(jpgBin.length);
        for (var k = 0; k < jpgBin.length; k++) jpgBytes[k] = jpgBin.charCodeAt(k);
        var pdfBlob = buildPdfFromJpeg(jpgBytes, canvas.width, canvas.height);
        triggerBlobDownload(pdfBlob, fileBase + '.pdf');
      }
    } finally {
      if (!asyncPending) {
        resetBtn();
      }
    }
  }

  function fetchWithTimeout(url, options, timeoutMs) {
    if (typeof AbortController === 'undefined') {
      return fetch(url, options);
    }
    var controller = new AbortController();
    var timer = window.setTimeout(function () {
      controller.abort();
    }, timeoutMs || 12000);

    var opts = Object.assign({}, options || {}, { signal: controller.signal });
    return fetch(url, opts).finally(function () {
      window.clearTimeout(timer);
    });
  }

  function fetchAvailability() {
    if (state.isLoadingAvail || !cfg.restBase) return;
    state.isLoadingAvail = true;

    var restUrl = cfg.restBase + '/availability?_t=' + Date.now();
    var ajaxUrl = cfg.ajaxUrl ? (cfg.ajaxUrl + '?action=rajtechbd_meeting_availability&_t=' + Date.now()) : '';

    fetchWithTimeout(restUrl, {
      method: 'GET',
      cache: 'no-store',
      credentials: 'same-origin'
    }, 10000)
      .then(function (res) {
        if (!res.ok) throw new Error('REST availability failed');
        return res.json();
      })
      .catch(function () {
        if (!ajaxUrl) throw new Error('No fallback URL');
        return fetchWithTimeout(ajaxUrl, {
          method: 'GET',
          cache: 'no-store',
          credentials: 'same-origin'
        }, 10000).then(function (r) {
          if (!r.ok) throw new Error('AJAX availability failed');
          return r.json();
        });
      })
      .then(function (data) {
        if (data && data.success && data.availability) {
          applyAvailability(data.availability);
        }
      })
      .catch(function () {
        // Keep server-rendered fallback days/slots if network fails temporarily.
      })
      .finally(function () {
        state.isLoadingAvail = false;
      });
  }

  function applyAvailability(avail) {
    state.availability = avail;
    var days = Array.isArray(avail.days) ? avail.days : [];

    if (tzLabelEl && avail.timezone_label) {
      tzLabelEl.textContent = avail.timezone_label;
    }

    if (durationBadgeEl && avail.duration_minutes) {
      durationBadgeEl.textContent = avail.duration_minutes + ' ' + (strings.sessionMinutes || 'min session');
    }

    if (monthSpanEl && days.length > 0) {
      var firstD = days[0];
      var lastD = days[days.length - 1];
      monthSpanEl.textContent = (firstD.month_short === lastD.month_short)
        ? (firstD.month_full + ' ' + firstD.year)
        : (firstD.month_short + ' – ' + lastD.month_short + ' ' + lastD.year);
    }

    // Preserve previously selected date if still available; else pick first open day.
    var matchingDay = days.find(function (d) {
      return d.date === state.selectedDate && d.available;
    });

    if (!matchingDay) {
      matchingDay = days.find(function (d) {
        return d.available;
      }) || null;
    }

    state.selectedDate = matchingDay ? matchingDay.date : '';

    renderDays(days);
    renderSlotsForSelectedDay();
  }

  function renderDays(days) {
    if (!daysWrap) return;
    clearEl(daysWrap);

    days.forEach(function (day) {
      var isSelected = (day.date === state.selectedDate && day.available);
      var label = document.createElement('label');
      label.className = 'rajtechbd-mtg-day' +
        (!day.available ? ' is-disabled' : '') +
        (isSelected ? ' is-selected' : '');
      label.title = (day.full_label || day.date) + (day.reason ? ' — ' + day.reason : '');

      var input = document.createElement('input');
      input.type = 'radio';
      input.name = 'meeting_date';
      input.value = day.date;
      input.disabled = !day.available;
      input.checked = isSelected;

      var wk = document.createElement('span');
      wk.className = 'rajtechbd-day-wk';
      wk.textContent = day.weekday_short;

      var num = document.createElement('span');
      num.className = 'rajtechbd-day-num';
      num.textContent = day.day_num;

      var mo = document.createElement('span');
      mo.className = 'rajtechbd-day-mo';
      mo.textContent = day.month_short;

      label.appendChild(input);
      label.appendChild(wk);
      label.appendChild(num);
      label.appendChild(mo);

      input.addEventListener('change', function () {
        if (!day.available) return;
        state.selectedDate = day.date;
        state.selectedTime = '';
        setFieldError(dateErrEl, null, '');
        updateDaySelectionClasses();
        renderSlotsForSelectedDay();
      });

      daysWrap.appendChild(label);
    });
  }

  function updateDaySelectionClasses() {
    if (!daysWrap) return;
    var labels = daysWrap.querySelectorAll('.rajtechbd-mtg-day');
    labels.forEach(function (lbl) {
      var radio = lbl.querySelector('input[type="radio"]');
      if (radio && radio.checked && !radio.disabled) {
        lbl.classList.add('is-selected');
      } else {
        lbl.classList.remove('is-selected');
      }
    });
  }

  function renderSlotsForSelectedDay() {
    if (!slotsWrap || !state.availability) return;
    clearEl(slotsWrap);

    var days = state.availability.days || [];
    var dayObj = days.find(function (d) {
      return d.date === state.selectedDate;
    }) || null;

    if (timeLabelEl) {
      clearEl(timeLabelEl);
      var headingText = dayObj
        ? (strings.availableFor || 'Available times for') + ' ' + dayObj.weekday_short + ', ' + dayObj.month_short + ' ' + dayObj.day_num + ' '
        : 'Available Time Slots ';
      timeLabelEl.appendChild(document.createTextNode(headingText));
      var req = document.createElement('span');
      req.className = 'rajtechbd-req';
      req.setAttribute('aria-hidden', 'true');
      req.textContent = '*';
      timeLabelEl.appendChild(req);
    }

    var slots = (dayObj && Array.isArray(dayObj.slots)) ? dayObj.slots : [];

    if (slots.length === 0) {
      state.selectedTime = '';
      var empty = document.createElement('div');
      empty.className = 'rajtechbd-mtg-empty';
      var anyOpen = days.some(function (d) { return d.available; });
      empty.textContent = anyOpen
        ? (strings.noSlotsForDay || 'No open time slots remain for this date. Please select another day.')
        : (strings.allDaysFull || 'All upcoming slots in the next 7 days are currently booked.');
      slotsWrap.appendChild(empty);
      updateSummary();
      return;
    }

    var preserved = slots.find(function (s) {
      return s.time === state.selectedTime;
    });
    if (!preserved) {
      state.selectedTime = slots[0].time;
    }

    slots.forEach(function (slot) {
      var isSelected = (slot.time === state.selectedTime);
      var lbl = document.createElement('label');
      lbl.className = 'rajtechbd-mtg-slot' + (isSelected ? ' is-selected' : '');

      var input = document.createElement('input');
      input.type = 'radio';
      input.name = 'start_time';
      input.value = slot.time;
      input.checked = isSelected;

      var span = document.createElement('span');
      span.textContent = slot.label;

      lbl.appendChild(input);
      lbl.appendChild(span);

      input.addEventListener('change', function () {
        state.selectedTime = slot.time;
        setFieldError(timeErrEl, null, '');
        updateSlotSelectionClasses();
        updateSummary();
      });

      slotsWrap.appendChild(lbl);
    });

    updateSummary();
  }

  function updateSlotSelectionClasses() {
    if (!slotsWrap) return;
    var labels = slotsWrap.querySelectorAll('.rajtechbd-mtg-slot');
    labels.forEach(function (lbl) {
      var radio = lbl.querySelector('input[type="radio"]');
      if (radio && radio.checked) {
        lbl.classList.add('is-selected');
      } else {
        lbl.classList.remove('is-selected');
      }
    });
  }

  function updateSummary() {
    if (!summaryEl) return;
    var dateVal = getSelectedDateValue();
    var timeVal = getSelectedTimeValue();

    if (!dateVal || !timeVal) {
      summaryEl.textContent = 'Select an available date & time slot';
      return;
    }

    if (state.availability && Array.isArray(state.availability.days)) {
      var dObj = state.availability.days.find(function (d) { return d.date === dateVal; });
      var sObj = dObj && Array.isArray(dObj.slots) ? dObj.slots.find(function (s) { return s.time === timeVal; }) : null;
      if (dObj && sObj) {
        summaryEl.textContent = dObj.weekday_short + ', ' + dObj.month_short + ' ' + dObj.day_num + ' at ' + sObj.label;
        return;
      }
    }

    summaryEl.textContent = dateVal + ' at ' + timeVal;
  }

  function getSelectedDateValue() {
    if (!form) return '';
    var checked = form.querySelector('input[name="meeting_date"]:checked');
    return checked ? checked.value : state.selectedDate;
  }

  function getSelectedTimeValue() {
    if (!form) return '';
    var checked = form.querySelector('input[name="start_time"]:checked');
    return checked ? checked.value : state.selectedTime;
  }

  function validateForm() {
    var valid = true;
    var email = emailInput ? emailInput.value.trim() : '';
    var phone = phoneInput ? phoneInput.value.trim() : '';
    var date = getSelectedDateValue();
    var time = getSelectedTimeValue();
    var subject = subjectInput ? subjectInput.value.trim() : '';

    if (!email) {
      setFieldError(emailErrEl, emailInput, strings.emailRequired || 'Please enter your email address.');
      valid = false;
    } else if (!isValidEmail(email)) {
      setFieldError(emailErrEl, emailInput, strings.emailInvalid || 'Please enter a valid email address.');
      valid = false;
    } else {
      setFieldError(emailErrEl, emailInput, '');
    }

    if (!phone) {
      setFieldError(phoneErrEl, phoneInput, strings.phoneRequired || 'Please enter your contact number.');
      valid = false;
    } else if (!isValidPhone(phone)) {
      setFieldError(phoneErrEl, phoneInput, strings.phoneInvalid || 'Please enter a valid contact number (at least 7 digits).');
      valid = false;
    } else {
      setFieldError(phoneErrEl, phoneInput, '');
    }

    if (!date) {
      setFieldError(dateErrEl, null, strings.dateRequired || 'Please select an available date.');
      valid = false;
    } else {
      setFieldError(dateErrEl, null, '');
    }

    if (!time) {
      setFieldError(timeErrEl, null, strings.timeRequired || 'Please select an available time slot.');
      valid = false;
    } else {
      setFieldError(timeErrEl, null, '');
    }

    if (subject.length < 3) {
      setFieldError(subjectErrEl, subjectInput, strings.subjectRequired || 'Please describe the meeting subject (min 3 characters).');
      valid = false;
    } else if (subject.length > 250) {
      setFieldError(subjectErrEl, subjectInput, strings.subjectMax || 'Meeting subject must be 250 characters or fewer.');
      valid = false;
    } else {
      setFieldError(subjectErrEl, subjectInput, '');
    }

    return valid;
  }

  function submitBookingPayload(payload) {
    var restUrl = cfg.restBase ? (cfg.restBase + '/book') : '';
    var ajaxUrl = cfg.ajaxUrl ? (cfg.ajaxUrl + '?action=rajtechbd_book_meeting') : '';

    var sendJson = function (url) {
      return fetchWithTimeout(url, {
        method: 'POST',
        cache: 'no-store',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(payload)
      }, 15000).then(function (res) {
        return res.json().then(function (data) {
          return { status: res.status, data: data };
        });
      });
    };

    if (!restUrl) {
      return sendJson(ajaxUrl);
    }

    return sendJson(restUrl).catch(function () {
      if (!ajaxUrl) throw new Error('Network error');
      return sendJson(ajaxUrl);
    });
  }

  function handleFormSubmit(e) {
    e.preventDefault();
    if (state.isSubmitting) return;

    showAlert('');
    if (!validateForm()) {
      return;
    }

    state.isSubmitting = true;
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = strings.submitting || 'Scheduling...';
    }

    var payload = {
      nonce: cfg.nonce || '',
      visitor_email: emailInput.value.trim(),
      visitor_phone: phoneInput ? phoneInput.value.trim() : '',
      meeting_date: getSelectedDateValue(),
      start_time: getSelectedTimeValue(),
      meeting_subject: subjectInput.value.trim(),
      request_token: state.requestToken || generateToken(),
      company_website: hpInput ? hpInput.value : ''
    };

    submitBookingPayload(payload)
      .then(function (result) {
        var data = result && result.data ? result.data : {};

        if (data.availability) {
          applyAvailability(data.availability);
        }

        if (data.success && data.booking) {
          resetToken();
          showSuccessView(data.booking);
          return;
        }

        // Handle slot conflicts & validation errors cleanly.
        var errMsg = data.message || 'Unable to schedule meeting. Please try again.';
        if (data.field === 'visitor_email') {
          setFieldError(emailErrEl, emailInput, errMsg);
        } else if (data.field === 'visitor_phone') {
          setFieldError(phoneErrEl, phoneInput, errMsg);
        } else if (data.field === 'meeting_subject') {
          setFieldError(subjectErrEl, subjectInput, errMsg);
        } else {
          showAlert(errMsg, 'error');
        }

        // Generate fresh request token if conflict occurred so visitor can re-submit new slot.
        if (result.status === 409 || result.status === 422) {
          resetToken();
        }
      })
      .catch(function () {
        showAlert(strings.networkError || 'Unable to reach the scheduling server. Please try again.', 'error');
      })
      .finally(function () {
        state.isSubmitting = false;
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = strings.submitLabel || 'Schedule Meeting';
        }
      });
  }

  function updateCharCounter() {
    if (!subjectInput || !charCountEl) return;
    var len = subjectInput.value.length;
    charCountEl.textContent = len + ' / 250';
  }

  function bindEvents() {
    // Bind server-rendered fallback inputs before JS refresh finishes.
    if (daysWrap) {
      daysWrap.querySelectorAll('input[name="meeting_date"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
          state.selectedDate = radio.value;
          updateDaySelectionClasses();
          updateSummary();
        });
      });
    }
    if (slotsWrap) {
      slotsWrap.querySelectorAll('input[name="start_time"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
          state.selectedTime = radio.value;
          updateSlotSelectionClasses();
          updateSummary();
        });
      });
    }

    // Topic chips.
    var chips = modal.querySelectorAll('.rajtechbd-mtg-topic-chip');
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        var topic = chip.getAttribute('data-mtg-topic') || '';
        if (!subjectInput) return;

        chips.forEach(function (c) { c.classList.remove('is-active'); });
        chip.classList.add('is-active');

        var current = subjectInput.value.trim();
        var isExistingPreset = Array.from(chips).some(function (c) {
          return (c.getAttribute('data-mtg-topic') || '').toLowerCase() === current.toLowerCase();
        });

        if (!current || isExistingPreset) {
          subjectInput.value = topic;
        } else if (current.toLowerCase().indexOf(topic.toLowerCase()) === -1) {
          var combined = topic + ': ' + current;
          subjectInput.value = combined.slice(0, 250);
        }

        updateCharCounter();
        setFieldError(subjectErrEl, subjectInput, '');
        subjectInput.focus();
      });
    });

    if (emailInput) {
      emailInput.addEventListener('blur', function () {
        var v = emailInput.value.trim();
        if (v && !isValidEmail(v)) {
          setFieldError(emailErrEl, emailInput, strings.emailInvalid || 'Please enter a valid email address.');
        } else {
          setFieldError(emailErrEl, emailInput, '');
        }
      });
      emailInput.addEventListener('input', function () {
        if (emailInput.classList.contains('has-error') && isValidEmail(emailInput.value.trim())) {
          setFieldError(emailErrEl, emailInput, '');
        }
      });
    }

    if (phoneInput) {
      phoneInput.addEventListener('blur', function () {
        var pv = phoneInput.value.trim();
        if (pv && !isValidPhone(pv)) {
          setFieldError(phoneErrEl, phoneInput, strings.phoneInvalid || 'Please enter a valid contact number (at least 7 digits).');
        } else {
          setFieldError(phoneErrEl, phoneInput, '');
        }
      });
      phoneInput.addEventListener('input', function () {
        if (phoneInput.classList.contains('has-error') && isValidPhone(phoneInput.value.trim())) {
          setFieldError(phoneErrEl, phoneInput, '');
        }
      });
    }

    if (subjectInput) {
      subjectInput.addEventListener('input', function () {
        updateCharCounter();
        if (subjectInput.classList.contains('has-error') && subjectInput.value.trim().length >= 3) {
          setFieldError(subjectErrEl, subjectInput, '');
        }
      });
    }

    if (form) {
      form.addEventListener('submit', handleFormSubmit);
    }

    // Close controls.
    modal.querySelectorAll('[data-mtg-close]').forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        closeModal();
      });
    });

    // Download confirmation buttons (PNG & PDF).
    if (downloadPngBtn) {
      downloadPngBtn.addEventListener('click', function () {
        handleDownloadConfirmation('png');
      });
    }
    if (downloadPdfBtn) {
      downloadPdfBtn.addEventListener('click', function () {
        handleDownloadConfirmation('pdf');
      });
    }

    // Book another meeting button.
    if (bookAnotherBtn) {
      bookAnotherBtn.addEventListener('click', function () {
        if (subjectInput) {
          subjectInput.value = '';
          updateCharCounter();
        }
        modal.querySelectorAll('.rajtechbd-mtg-topic-chip').forEach(function (c) {
          c.classList.remove('is-active');
        });
        resetToken();
        showFormView();
        fetchAvailability();
      });
    }

    // Keyboard: Escape to close & Tab focus trapping.
    document.addEventListener('keydown', function (e) {
      if (!modal.classList.contains('is-open')) return;

      if (e.key === 'Escape') {
        e.preventDefault();
        closeModal();
        return;
      }

      if (e.key === 'Tab') {
        var focusables = Array.from(
          modal.querySelectorAll('a[href], button:not(:disabled), input:not(:disabled):not([type="hidden"]), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])')
        ).filter(function (el) {
          return el.offsetParent !== null;
        });

        if (focusables.length === 0) return;
        var first = focusables[0];
        var last = focusables[focusables.length - 1];

        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });

    // Explicit click handlers for Navbar & Mobile Drawer "Schedule Consultation" buttons.
    ['rajtechbd-navbar-schedule-btn', 'rajtechbd-mobile-schedule-btn'].forEach(function (id) {
      var navBtn = document.getElementById(id);
      if (navBtn) {
        navBtn.addEventListener('click', function (e) {
          if (cfg.modalEnabled === false) return;
          e.preventDefault();
          e.stopPropagation();
          openModal({ refresh: true });
        });
      }
    });

    // Global reusable triggers anywhere on the site.
    document.addEventListener('click', function (e) {
      if (cfg.modalEnabled === false) return;
      var trigger = e.target.closest('[data-open-meeting-modal], [data-rajtechbd-booking-trigger], .rajtechbd-open-booking, a[href="#book-meeting"], a[href="#schedule-meeting"], a[href="#schedule-consultation"], a[href="#book-consultation"], a[href="#rajtechbd-booking-modal"]');
      if (!trigger) return;
      if (trigger.id === 'rajtechbd-navbar-schedule-btn' || trigger.id === 'rajtechbd-mobile-schedule-btn') return;
      e.preventDefault();
      openModal({ refresh: true });
    });
  }

  function scheduleAutoPopup() {
    if (isElementorContext() || cfg.modalEnabled === false) return;

    // Handle non-JS fallback POST result banner if present in URL.
    if (cfg.fallbackStatus === 'success' || cfg.fallbackStatus === 'error') {
      markSessionDismissed();
      openModal({ preserveAlert: true, refresh: true });
      return;
    }

    if (!cfg.popupEnabled || isSessionDismissed()) {
      return;
    }

    var delayMs = typeof cfg.popupDelayMs === 'number' ? cfg.popupDelayMs : 3000;

    var openWhenPreloaderClear = function () {
      if (isSessionDismissed() || modal.classList.contains('is-open')) return;
      var preloader = document.getElementById('rajtech-preloader');
      if (preloader && preloader.parentNode && !preloader.classList.contains('preloader-hidden') && preloader.style.display !== 'none') {
        window.setTimeout(openWhenPreloaderClear, 150);
        return;
      }
      openModal({ refresh: true });
    };

    var startCountdown = function () {
      window.setTimeout(openWhenPreloaderClear, delayMs);
    };

    if (document.readyState !== 'loading') {
      startCountdown();
    } else {
      document.addEventListener('DOMContentLoaded', startCountdown, { once: true });
    }
  }

  // Expose lightweight global controller for custom theme/Elementor triggers.
  window.RajTechBDMeetingBooking = {
    open: function () { openModal({ refresh: true }); },
    close: closeModal,
    refresh: fetchAvailability
  };

  resetToken();
  updateCharCounter();
  initCableObserver();
  bindEvents();
  window.addEventListener('hashchange', function () {
    if (window.location.hash === '#rajtechbd-booking-modal' && cfg.modalEnabled !== false) {
      openModal({ refresh: true });
    }
  });
  if (window.location.hash === '#rajtechbd-booking-modal' && cfg.modalEnabled !== false) {
    openModal({ refresh: true });
  }
  scheduleAutoPopup();
})();
