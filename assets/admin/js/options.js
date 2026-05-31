/**
 * Theme Options admin page
 */
(function () {
	'use strict';

	var optionsConfig = window.freshfolioOptions || null;
	if (!optionsConfig) return;

	var STORAGE_KEY = 'freshfolioActiveTab';
	var PANEL_PREFIX = 'freshfolio-panel-';
	var DIRTY = Object.create(null);

	var btns = document.querySelectorAll('.freshfolio-tab-btn');
	var panels = document.querySelectorAll('.freshfolio-tab-panel');
	var forms = document.querySelectorAll('.freshfolio-tab-form');
	var hasTabs = btns.length && panels.length;

	function panelIdFromBtn(btn) {
		return btn && btn.dataset ? btn.dataset.target : '';
	}

	function slugFromPanelId(panelId) {
		if (!panelId || panelId.indexOf(PANEL_PREFIX) !== 0) return '';
		return panelId.slice(PANEL_PREFIX.length);
	}

	function activateByPanelId(panelId) {
		var matched = false;
		btns.forEach(function (b) {
			var isMatch = panelIdFromBtn(b) === panelId;
			b.classList.toggle('is-active', isMatch);
			b.setAttribute('aria-selected', isMatch ? 'true' : 'false');
			if (isMatch) matched = true;
		});
		panels.forEach(function (p) {
			var isMatch = p.id === panelId;
			p.classList.toggle('is-active', isMatch);
			if (isMatch) p.removeAttribute('hidden');
			else p.setAttribute('hidden', '');
		});
		return matched;
	}

	function rememberSlug(slug) {
		try { if (slug) window.sessionStorage.setItem(STORAGE_KEY, slug); }
		catch (e) { /* ignore */ }
	}

	function recallSlug() {
		try { return window.sessionStorage.getItem(STORAGE_KEY) || ''; }
		catch (e) { return ''; }
	}

	function currentSlug() {
		var active = document.querySelector('.freshfolio-tab-btn.is-active');
		return active ? slugFromPanelId(panelIdFromBtn(active)) : '';
	}

	function markDirty(slug, isDirty) {
		DIRTY[slug] = !!isDirty;
		var btn = document.getElementById('freshfolio-tab-' + slug);
		if (!btn) return;
		var dot = btn.querySelector('.freshfolio-tab-dirty');
		if (!dot) return;
		if (isDirty) dot.removeAttribute('hidden');
		else dot.setAttribute('hidden', '');
	}

	function anyDirty() {
		return Object.keys(DIRTY).some(function (k) { return DIRTY[k]; });
	}

	function serializeForm(form) {
		var out = {};
		var fields = form.querySelectorAll('[data-field-key]');
		fields.forEach(function (el) {
			var key = el.dataset.fieldKey;
			var type = el.dataset.fieldType;
			if (!key) return;

			if (type === 'checkbox') {
				out[key] = el.checked ? '1' : '0';
			} else if (type === 'number') {
				out[key] = el.value === '' ? '' : parseInt(el.value, 10);
			} else {
				out[key] = el.value;
			}
		});
		return out;
	}

	var toastStack = null;

	function ensureToastStack() {
		if (toastStack && toastStack.parentNode) return toastStack;
		toastStack = document.createElement('div');
		toastStack.className = 'freshfolio-toast-stack';
		toastStack.setAttribute('aria-live', 'polite');
		toastStack.setAttribute('aria-atomic', 'false');
		document.body.appendChild(toastStack);
		return toastStack;
	}

	function showToast(message, kind) {
		var stack = ensureToastStack();
		var toast = document.createElement('div');
		toast.className = 'freshfolio-toast is-' + (kind || 'success');
		toast.setAttribute('role', kind === 'error' ? 'alert' : 'status');

		var text = document.createElement('span');
		text.className = 'freshfolio-toast-text';
		text.textContent = message;
		toast.appendChild(text);

		var dismiss = document.createElement('button');
		dismiss.type = 'button';
		dismiss.className = 'freshfolio-toast-close';
		dismiss.setAttribute('aria-label', optionsConfig.i18n.dismiss);
		dismiss.textContent = 'x';
		dismiss.addEventListener('click', function () { removeToast(toast); });
		toast.appendChild(dismiss);

		stack.appendChild(toast);
		void toast.offsetWidth;
		toast.classList.add('is-visible');

		var ttl = kind === 'error' ? 6000 : 2500;
		var timer = window.setTimeout(function () { removeToast(toast); }, ttl);
		toast.addEventListener('mouseenter', function () { window.clearTimeout(timer); });
	}

	function removeToast(toast) {
		if (!toast || !toast.parentNode) return;
		toast.classList.remove('is-visible');
		window.setTimeout(function () {
			if (toast.parentNode) toast.parentNode.removeChild(toast);
		}, 180);
	}

	function saveTab(form) {
		var slug = form.dataset.tab;
		if (!slug) return Promise.resolve();

		var btn = form.querySelector('.freshfolio-tab-save');
		var origLabel = btn ? btn.textContent : '';
		if (btn) {
			btn.disabled = true;
			btn.textContent = optionsConfig.i18n.saving;
		}

		var payload = {
			tab: slug,
			fields: serializeForm(form),
		};

		return window.fetch(optionsConfig.restUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-WP-Nonce': optionsConfig.nonce,
			},
			body: JSON.stringify(payload),
		})
			.then(function (response) {
				return response.json().then(function (body) {
					return { ok: response.ok, body: body };
				});
			})
			.then(function (result) {
				if (btn) {
					btn.disabled = false;
					btn.textContent = origLabel || optionsConfig.i18n.save;
				}

				var body = (result && result.body) || {};
				var data = body.data || {};
				if (result.ok && body.success) {
					markDirty(slug, false);
					showToast(data.message || optionsConfig.i18n.saved, 'success');
				} else {
					var msg =
						(body.error && body.error.message) ||
						data.message ||
						optionsConfig.i18n.saveFailed;
					showToast(msg, 'error');
				}
			})
			.catch(function () {
				if (btn) {
					btn.disabled = false;
					btn.textContent = origLabel || optionsConfig.i18n.save;
				}
				showToast(optionsConfig.i18n.networkError, 'error');
			});
	}

	function applyValuesToForm(form, values) {
		Object.keys(values).forEach(function (key) {
			var el = form.querySelector('[data-field-key="' + key + '"]');
			if (!el) return;
			var type = el.dataset.fieldType;
			var val = values[key];

			if (type === 'checkbox') {
				el.checked = (String(val) === '1');
			} else {
				el.value = (val === null || val === undefined) ? '' : String(val);
			}
		});
	}

	function resetTab(form) {
		var slug = form.dataset.tab;
		if (!slug) return Promise.resolve();

		var btn = form.querySelector('.freshfolio-tab-reset');
		var origLabel = btn ? btn.textContent : '';
		if (btn) {
			btn.disabled = true;
			btn.textContent = optionsConfig.i18n.resetting;
		}

		return window.fetch(optionsConfig.restResetUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-WP-Nonce': optionsConfig.nonce,
			},
			body: JSON.stringify({ tab: slug }),
		})
			.then(function (response) {
				return response.json().then(function (body) {
					return { ok: response.ok, body: body };
				});
			})
			.then(function (result) {
				if (btn) {
					btn.disabled = false;
					btn.textContent = origLabel || optionsConfig.i18n.reset;
				}

				var body = (result && result.body) || {};
				var data = body.data || {};
				if (result.ok && body.success) {
					applyValuesToForm(form, data.values || {});
					markDirty(slug, false);
					showToast(data.message || optionsConfig.i18n.resetDone, 'success');
				} else {
					var msg =
						(body.error && body.error.message) ||
						data.message ||
						optionsConfig.i18n.resetFailed;
					showToast(msg, 'error');
				}
			})
			.catch(function () {
				if (btn) {
					btn.disabled = false;
					btn.textContent = origLabel || optionsConfig.i18n.reset;
				}
				showToast(optionsConfig.i18n.networkError, 'error');
			});
	}

	forms.forEach(function (form) {
		var slug = form.dataset.tab;
		markDirty(slug, false);

		var settling = true;
		window.setTimeout(function () { settling = false; }, 0);

		form.addEventListener('input', function () {
			if (!settling) markDirty(slug, true);
		});
		form.addEventListener('change', function () {
			if (!settling) markDirty(slug, true);
		});

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			saveTab(form);
		});

		var resetBtn = form.querySelector('.freshfolio-tab-reset');
		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				showConfirmModal({
					title: optionsConfig.i18n.resetTitle,
					body: optionsConfig.i18n.resetBody,
					confirmLabel: optionsConfig.i18n.resetConfirm,
					cancelLabel: optionsConfig.i18n.modalCancel,
					danger: true,
				}).then(function (confirmed) {
					if (confirmed) resetTab(form);
				});
			});
		}
	});

	function showConfirmModal(opts) {
		opts = opts || {};
		var merged = {
			title: opts.title || optionsConfig.i18n.modalTitle,
			body: opts.body || '',
			confirmLabel: opts.confirmLabel || optionsConfig.i18n.modalConfirm,
			cancelLabel: opts.cancelLabel || optionsConfig.i18n.modalCancel,
			danger: !!opts.danger,
		};
		if (window.freshfolioModal && typeof window.freshfolioModal.confirm === 'function') {
			return window.freshfolioModal.confirm(merged);
		}
		return Promise.resolve(window.confirm(merged.body || merged.title));
	}

	function performSwitch(panelId) {
		var slug = slugFromPanelId(panelId);
		if (!activateByPanelId(panelId)) return false;
		rememberSlug(slug);
		if (window.history && typeof window.history.replaceState === 'function') {
			window.history.replaceState(null, '', '#' + panelId);
		}
		return true;
	}

	function switchToPanel(panelId) {
		var slug = slugFromPanelId(panelId);
		var currentSlugVal = currentSlug();

		if (currentSlugVal && currentSlugVal !== slug && DIRTY[currentSlugVal]) {
			showConfirmModal({ body: optionsConfig.i18n.unsavedTab }).then(function (confirmed) {
				if (!confirmed) return;
				markDirty(currentSlugVal, false);
				performSwitch(panelId);
			});
			return false;
		}

		return performSwitch(panelId);
	}

	if (hasTabs) {
		var initialPanelId = '';

		if (window.location.hash && window.location.hash.indexOf('#' + PANEL_PREFIX) === 0) {
			initialPanelId = window.location.hash.slice(1);
		}

		if (!initialPanelId) {
			var recalled = recallSlug();
			if (recalled) initialPanelId = PANEL_PREFIX + recalled;
		}

		if (!initialPanelId || !activateByPanelId(initialPanelId)) {
			initialPanelId = panelIdFromBtn(btns[0]);
			activateByPanelId(initialPanelId);
		}

		rememberSlug(slugFromPanelId(initialPanelId));

		btns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				switchToPanel(panelIdFromBtn(btn));
			});
		});
	}

	window.addEventListener('beforeunload', function (event) {
		if (!anyDirty()) return;
		event.preventDefault();
		event.returnValue = '';
	});
})();
