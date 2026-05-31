/**
 * Contact form script.
 */
(function () {
  'use strict';

  const contactConfig = window.freshfolioContact || null;

  const form = document.querySelector('#contact-form form');
  if (!form) return;

  const submitBtn = form.querySelector('button[type="submit"]');
  const required = form.querySelectorAll('[aria-required="true"]');

  required.forEach(function (field) {
    field.addEventListener('blur', function () {
      const empty = field.value.trim() === '' || (field.type === 'checkbox' && !field.checked);
      if (empty) {
        field.setAttribute('aria-invalid', 'true');
      } else {
        field.removeAttribute('aria-invalid');
      }
    });
  });

  if (!contactConfig || !contactConfig.restUrl) {
    form.addEventListener('submit', function () {
      if (submitBtn) submitBtn.disabled = true;
    });
    return;
  }

  function ensureBanner(card) {
    let banner = card.querySelector('[data-contact-notice]');
    if (banner) return banner;
    banner = document.createElement('p');
    banner.setAttribute('data-contact-notice', '');
    banner.setAttribute('role', 'status');
    const heading = card.querySelector('h2');
    if (heading && heading.nextSibling) {
      card.insertBefore(banner, heading.nextSibling);
    } else {
      card.insertBefore(banner, card.firstChild);
    }
    return banner;
  }

  function showBanner(card, success, message) {
    const banner = ensureBanner(card);
    banner.textContent = message;
    banner.className = 'pill contact-notice ' + (success ? 'pill-green' : 'pill-red');
  }

  function setBusy(busy) {
    if (!submitBtn) return;
    submitBtn.disabled = busy;
    if (busy) {
      submitBtn.dataset.originalText = submitBtn.textContent.trim();
      submitBtn.textContent = (contactConfig.i18n && contactConfig.i18n.sending) || 'Sending...';
    } else if (submitBtn.dataset.originalText) {
      submitBtn.textContent = submitBtn.dataset.originalText;
    }
  }

  const card = form.closest('.card') || form.parentElement;

  form.addEventListener('submit', function (event) {
    event.preventDefault();

    const fd = new FormData(form);
    const payload = {};
    fd.forEach(function (value, key) {
      if (key === 'freshfolio_contact_nonce' || key === 'action') return;
      payload[key] = value;
    });
    const consent = form.querySelector('[name="consent"]');
    payload.consent = consent && consent.checked ? '1' : '';

    setBusy(true);

    fetch(contactConfig.restUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-WP-Nonce': contactConfig.nonce || '',
      },
      body: JSON.stringify(payload),
    })
      .then(function (res) {
        return res.json().then(function (body) { return { ok: res.ok, body: body }; });
      })
      .then(function (result) {
        const body = result.body || {};
        const success = !!(result.ok && body.success);
        const message =
          (body.data && body.data.message) ||
          (body.error && body.error.message) ||
          ((contactConfig.i18n && contactConfig.i18n.network) || 'Network error. Try again.');
        showBanner(card, success, message);
        if (success) {
          form.reset();
          required.forEach(function (f) { f.removeAttribute('aria-invalid'); });
        }
      })
      .catch(function () {
        showBanner(card, false, (contactConfig.i18n && contactConfig.i18n.network) || 'Network error. Try again.');
      })
      .finally(function () {
        setBusy(false);
      });
  });
})();
