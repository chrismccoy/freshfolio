/**
 * Demo Content admin page script
 */
(function () {
	'use strict';

	var demoConfig = window.freshfolioDemo || null;
	if (!demoConfig) return;

	var toastStack = null;

	/**
	 * Return the toast container, creating it on first call.
	 */
	function ensureToastStack() {
		if (toastStack && toastStack.parentNode) return toastStack;
		toastStack = document.createElement('div');
		toastStack.className = 'freshfolio-toast-stack';
		toastStack.setAttribute('aria-live', 'polite');
		toastStack.setAttribute('aria-atomic', 'false');
		document.body.appendChild(toastStack);
		return toastStack;
	}

	/**
	 * Push a new toast onto the stack.
	 */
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
		dismiss.setAttribute('aria-label', demoConfig.i18n.dismiss);
		dismiss.textContent = 'x';
		dismiss.addEventListener('click', function () { removeToast(toast); });
		toast.appendChild(dismiss);

		stack.appendChild(toast);
		void toast.offsetWidth;
		toast.classList.add('is-visible');

		var ttl = kind === 'error' ? 6000 : 4000;
		var timer = window.setTimeout(function () { removeToast(toast); }, ttl);
		toast.addEventListener('mouseenter', function () { window.clearTimeout(timer); });
	}

	/**
	 * Remove a toast with a short fade-out.
	 */
	function removeToast(toast) {
		if (!toast || !toast.parentNode) return;
		toast.classList.remove('is-visible');
		window.setTimeout(function () {
			if (toast.parentNode) toast.parentNode.removeChild(toast);
		}, 180);
	}

	/**
	 * Send a JSON POST request and manage the button's busy state.
	 */
	function postJSON(url, body, btn, workingLabel) {
		var origLabel = btn ? btn.textContent : '';
		if (btn) {
			btn.disabled = true;
			btn.textContent = workingLabel;
		}
		return window.fetch(url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-WP-Nonce': demoConfig.nonce,
			},
			body: JSON.stringify(body),
		})
			.then(function (response) {
				return response.json().then(function (b) {
					return { ok: response.ok, body: b };
				});
			})
			.finally(function () {
				if (btn) {
					btn.disabled = false;
					btn.textContent = origLabel;
				}
			});
	}

	document.querySelectorAll('.freshfolio-demo-apply').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var preset = btn.dataset.preset;
			if (!preset) return;

			window.freshfolioModal.confirm({
				title: demoConfig.i18n.applyTitle,
				body: demoConfig.i18n.applyBody,
				confirmLabel: demoConfig.i18n.applyConfirm,
				cancelLabel: demoConfig.i18n.cancel,
			}).then(function (confirmed) {
				if (!confirmed) return;

				postJSON(demoConfig.restApplyUrl, { preset: preset }, btn, demoConfig.i18n.working)
					.then(function (result) {
						var body = (result && result.body) || {};
						var data = body.data || {};
						if (result.ok && body.success) {
							showToast(data.message || demoConfig.i18n.applied, 'success');
						} else {
							var msg =
								(body.error && body.error.message) ||
								data.message ||
								demoConfig.i18n.failed;
							showToast(msg, 'error');
						}
					})
					.catch(function () {
						showToast(demoConfig.i18n.networkError, 'error');
					});
			});
		});
	});

	document.querySelectorAll('.freshfolio-demo-import').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var preset = btn.dataset.preset;
			if (!preset) return;

			window.freshfolioModal.confirm({
				title: demoConfig.i18n.importTitle,
				body: demoConfig.i18n.importBody,
				confirmLabel: demoConfig.i18n.importConfirm,
				cancelLabel: demoConfig.i18n.cancel,
			}).then(function (confirmed) {
				if (!confirmed) return;

				postJSON(demoConfig.restImportUrl, { preset: preset }, btn, demoConfig.i18n.working)
					.then(function (result) {
						var body = (result && result.body) || {};
						var data = body.data || {};
						if (result.ok && body.success) {
							showToast(data.message || demoConfig.i18n.imported, 'success');
						} else {
							var msg =
								(body.error && body.error.message) ||
								data.message ||
								demoConfig.i18n.failed;
							showToast(msg, 'error');
						}
					})
					.catch(function () {
						showToast(demoConfig.i18n.networkError, 'error');
					});
			});
		});
	});
})();
