/**
 * Command-palette search.
 */
(function () {
  'use strict';

  const searchConfig = window.freshfolioSearch || {};
  const palette = document.getElementById('freshfolio-palette');
  const input = document.getElementById('freshfolio-palette-input');
  const results = document.getElementById('freshfolio-palette-results');
  const empty = palette ? palette.querySelector('[data-palette-empty]') : null;
  const dialog = palette ? palette.querySelector('[data-palette-dialog]') : null;
  const triggers = document.querySelectorAll('[data-palette-trigger]');

  if (!palette || !input || !results || !searchConfig.restUrl) return;

  let debounceTimer = null;
  let selectedIndex = -1;
  let items = [];
  let lastFocus = null;
  let lastQuery = '';
  let inflight = null;

  /**
   * Open the palette overlay, optionally seeding the input with a query.
   */
  let lockedScrollY = 0;

  function open(initialQuery) {
    lastFocus = document.activeElement;
    palette.hidden = false;
    palette.classList.add('is-open');
    lockedScrollY = window.scrollY || window.pageYOffset || 0;
    document.body.style.top = '-' + lockedScrollY + 'px';
    document.body.classList.add('freshfolio-palette-open');
    if (typeof initialQuery === 'string') {
      input.value = initialQuery;
    }
    setTimeout(function () {
      input.focus();
      input.select();
      if (input.value.length >= 2) {
        runSearch(input.value);
      }
    }, 0);
  }

  /**
   * Close the palette overlay and restore focus + body scroll.
   */
  function close() {
    palette.classList.remove('is-open');
    palette.hidden = true;
    document.body.classList.remove('freshfolio-palette-open');
    document.body.style.top = '';
    window.scrollTo(0, lockedScrollY);
    if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus();
    }
  }

  /**
   * Replace the results region with a single status message.
   */
  function renderEmpty(message) {
    items = [];
    selectedIndex = -1;
    results.replaceChildren();
    const div = document.createElement('div');
    div.className = 'search-palette-empty';
    div.textContent = message;
    results.appendChild(div);
  }

  /**
   * Render the result list returned by the REST endpoint.
   */
  function renderResults(envelope) {
    items = [];
    selectedIndex = -1;
    results.replaceChildren();

    const data = (envelope && envelope.data) || envelope || {};
    const list = data.results || [];

    if (list.length === 0) {
      renderEmpty(searchConfig.i18n && searchConfig.i18n.empty ? searchConfig.i18n.empty : 'No results.');
      return;
    }

    list.forEach(function (item, idx) {
      const link = document.createElement('a');
      link.className = 'search-palette-item';
      link.href = item.url;
      link.setAttribute('role', 'option');
      link.setAttribute('id', 'freshfolio-palette-option-' + idx);

      const body = document.createElement('div');
      body.style.flex = '1';
      body.style.minWidth = '0';

      const title = document.createElement('div');
      title.className = 'ttl';
      title.textContent = item.title;
      body.appendChild(title);

      if (item.excerpt) {
        const excerpt = document.createElement('div');
        excerpt.className = 'meta';
        excerpt.textContent = item.excerpt.length > 110 ? item.excerpt.slice(0, 110) + '...' : item.excerpt;
        body.appendChild(excerpt);
      }

      link.appendChild(body);

      if (item.date) {
        const dateEl = document.createElement('div');
        dateEl.className = 'meta';
        dateEl.style.flexShrink = '0';
        dateEl.textContent = item.date;
        link.appendChild(dateEl);
      }

      results.appendChild(link);
      items.push(link);
    });

    if (items.length > 0) {
      setSelected(0);
    }
  }

  /**
   * Update the highlighted result, scrolling it into view if needed.
   */
  function setSelected(idx) {
    items.forEach(function (el, i) {
      if (i === idx) {
        el.setAttribute('aria-selected', 'true');
        el.scrollIntoView({ block: 'nearest' });
      } else {
        el.removeAttribute('aria-selected');
      }
    });
    selectedIndex = idx;
    if (idx >= 0 && items[idx]) {
      input.setAttribute('aria-activedescendant', items[idx].id);
    } else {
      input.removeAttribute('aria-activedescendant');
    }
  }

  /**
   * Fire a debounced search against the REST endpoint.
   */
  function runSearch(query) {
    query = query.trim();
    if (query === lastQuery) return;
    lastQuery = query;

    if (query.length < 2) {
      renderEmpty(searchConfig.i18n && searchConfig.i18n.placeholder ? searchConfig.i18n.placeholder : 'Type to search...');
      return;
    }

    renderEmpty(searchConfig.i18n && searchConfig.i18n.loading ? searchConfig.i18n.loading : 'Searching...');

    if (inflight && typeof inflight.abort === 'function') {
      inflight.abort();
    }
    const controller = ('AbortController' in window) ? new AbortController() : null;
    inflight = controller;

    const url = searchConfig.restUrl + (searchConfig.restUrl.indexOf('?') === -1 ? '?' : '&') + 'q=' + encodeURIComponent(query);

    fetch(url, {
      credentials: 'same-origin',
      signal: controller ? controller.signal : undefined,
    })
      .then(function (res) { return res.ok ? res.json() : Promise.reject(res); })
      .then(function (envelope) {
        if (controller && controller.signal.aborted) return;
        renderResults(envelope);
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') return;
        renderEmpty(searchConfig.i18n && searchConfig.i18n.empty ? searchConfig.i18n.empty : 'No results.');
      });
  }

  triggers.forEach(function (trigger) {
    if (trigger.tagName === 'FORM') {
      const innerInput = trigger.querySelector('input[type="search"]');
      if (innerInput) {
        innerInput.addEventListener('mousedown', function (event) {
          event.preventDefault();
          open(innerInput.value);
        });
      }
      trigger.addEventListener('submit', function (event) {
        if (palette.classList.contains('is-open')) {
          event.preventDefault();
        }
      });
    } else {
      trigger.addEventListener('click', function (event) {
        event.preventDefault();
        open('');
      });
    }
  });

  document.addEventListener('keydown', function (event) {
    const isOpen = palette.classList.contains('is-open');

    if (event.key === 'Escape' && isOpen) {
      event.preventDefault();
      close();
      return;
    }

    if (isOpen) {
      if (event.key === 'ArrowDown') {
        event.preventDefault();
        if (items.length > 0) setSelected((selectedIndex + 1) % items.length);
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (items.length > 0) setSelected((selectedIndex - 1 + items.length) % items.length);
      } else if (event.key === 'Enter') {
        if (selectedIndex >= 0 && items[selectedIndex]) {
          event.preventDefault();
          window.location.href = items[selectedIndex].href;
        }
      }
      return;
    }

    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      open('');
      return;
    }

    if (event.key === '/' && !isTypingTarget(event.target)) {
      event.preventDefault();
      open('');
    }
  });

  input.addEventListener('input', function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function () {
      runSearch(input.value);
    }, 200);
  });

  palette.addEventListener('click', function (event) {
    if (!dialog) return;
    if (!dialog.contains(event.target)) close();
  });

  /**
   * Decide whether the `/` shortcut should be ignored for an element.
   */
  function isTypingTarget(el) {
    if (!el) return false;
    const tag = el.tagName;
    return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || el.isContentEditable;
  }
})();
