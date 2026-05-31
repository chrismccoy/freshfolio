/**
 * Mobile navigation toggle + same-page smooth scroll.
 */
(function () {
  'use strict';

  const toggle = document.querySelector('[data-menu-toggle]');
  const panel = document.getElementById('primary-menu-panel');

  if (!toggle || !panel) return;

  let lastFocus = null;

  function open() {
    lastFocus = document.activeElement;
    panel.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    const firstLink = panel.querySelector('a, button');
    if (firstLink) firstLink.focus();
  }

  function close() {
    panel.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus();
    }
  }

  toggle.addEventListener('click', function () {
    if (panel.classList.contains('is-open')) {
      close();
    } else {
      open();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && panel.classList.contains('is-open')) {
      event.preventDefault();
      close();
    }
  });

  document.addEventListener('click', function (event) {
    if (!panel.classList.contains('is-open')) return;
    if (panel.contains(event.target) || toggle.contains(event.target)) return;
    close();
  });

  document.addEventListener('click', function (event) {
    var link = event.target.closest('a[href*="#"]');
    if (!link) return;

    var href = link.getAttribute('href');
    if (!href) return;

    var hashIndex = href.indexOf('#');
    if (hashIndex === -1) return;

    var targetId = href.slice(hashIndex + 1);
    if (!targetId) return;

    var linkPath = href.slice(0, hashIndex);
    var here = location.pathname;
    var samePage = linkPath === '' ||
      linkPath === here ||
      linkPath === location.origin + here ||
      (linkPath === '/' && here === '/') ||
      (linkPath === location.origin + '/' && here === '/');

    if (!samePage) return;

    var target = document.getElementById(targetId);
    if (!target) return;

    event.preventDefault();

    if (panel.classList.contains('is-open')) {
      close();
    }

    target.scrollIntoView({ behavior: 'smooth', block: 'start' });

    if (history.replaceState) {
      history.replaceState(null, '', here + location.search);
    }
  });
})();
