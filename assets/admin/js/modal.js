/**
 * Shared styled confirm modal for Fresh Folio admin pages.
 */
(function () {
	'use strict';

	var i18n = window.freshfolioModalI18n || {
		title: 'Are you sure?',
		confirmLabel: 'Confirm',
		cancelLabel: 'Cancel',
	};

	function confirmModal(opts) {
		opts = opts || {};
		var trigger = document.activeElement;

		return new Promise(function (resolve) {
			var backdrop = document.createElement('div');
			backdrop.className = 'freshfolio-modal-backdrop';

			var dialog = document.createElement('div');
			dialog.className = 'freshfolio-modal';
			dialog.setAttribute('role', 'dialog');
			dialog.setAttribute('aria-modal', 'true');
			dialog.setAttribute('aria-labelledby', 'freshfolio-modal-title');

			var title = document.createElement('h2');
			title.id = 'freshfolio-modal-title';
			title.textContent = opts.title || i18n.title;

			var body = document.createElement('p');
			body.textContent = opts.body || '';

			var actions = document.createElement('div');
			actions.className = 'freshfolio-modal-actions';

			var cancelBtn = document.createElement('button');
			cancelBtn.type = 'button';
			cancelBtn.className = 'button';
			cancelBtn.textContent = opts.cancelLabel || i18n.cancelLabel;

			var confirmBtn = document.createElement('button');
			confirmBtn.type = 'button';
			confirmBtn.className = 'button button-primary';
			confirmBtn.textContent = opts.confirmLabel || i18n.confirmLabel;
			if (opts.danger) confirmBtn.classList.add('is-danger');

			actions.appendChild(cancelBtn);
			actions.appendChild(confirmBtn);
			dialog.appendChild(title);
			dialog.appendChild(body);
			dialog.appendChild(actions);
			backdrop.appendChild(dialog);
			document.body.appendChild(backdrop);

			void backdrop.offsetWidth;
			backdrop.classList.add('is-visible');

			function close(result) {
				document.removeEventListener('keydown', onKey, true);
				backdrop.classList.remove('is-visible');
				window.setTimeout(function () {
					if (backdrop.parentNode) backdrop.parentNode.removeChild(backdrop);
					if (trigger && typeof trigger.focus === 'function') trigger.focus();
				}, 180);
				resolve(result);
			}

			function onKey(event) {
				if (event.key === 'Escape') {
					event.preventDefault();
					close(false);
					return;
				}
				if (event.key === 'Tab') {
					var focusables = [cancelBtn, confirmBtn];
					var idx = focusables.indexOf(document.activeElement);
					if (event.shiftKey) {
						if (idx <= 0) {
							event.preventDefault();
							focusables[focusables.length - 1].focus();
						}
					} else {
						if (idx === focusables.length - 1) {
							event.preventDefault();
							focusables[0].focus();
						}
					}
				}
			}

			cancelBtn.addEventListener('click', function () { close(false); });
			confirmBtn.addEventListener('click', function () { close(true); });
			backdrop.addEventListener('click', function (event) {
				if (event.target === backdrop) close(false);
			});
			document.addEventListener('keydown', onKey, true);

			confirmBtn.focus();
		});
	}

	window.freshfolioModal = { confirm: confirmModal };
})();
