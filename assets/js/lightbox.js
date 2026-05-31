/**
 * Single post screenshot lightbox.
 */
(function () {
  'use strict';

  const gallery = document.getElementById('freshfolio-gallery');

  const lightbox = document.getElementById('lightbox');
  if (!gallery || !lightbox) return;

  const thumbEls = Array.from(gallery.querySelectorAll('.gallery-thumb'));
  if (!thumbEls.length) return;

  const images = thumbEls.map(function (el) {
    const inner = el.querySelector('img');
    return {
      src: el.dataset.src || (inner ? inner.src : ''),
      caption: el.dataset.caption || '',
      preview: inner ? inner.src : '',
    };
  });

  const lightboxImage = document.getElementById('lightbox-img');
  const lightboxCounter = document.getElementById('lb-counter');
  const lightboxTitle = document.getElementById('lb-title-text');
  const lightboxCaption = document.getElementById('lightbox-caption');
  const lightboxStrip = document.getElementById('lightbox-strip');
  const lightboxCloseBtn = document.getElementById('lb-close');
  const lightboxPrevBtn = document.getElementById('lb-prev');
  const lightboxNextBtn = document.getElementById('lb-next');
  const lightboxDownloadBtn = document.getElementById('lb-download');

  function filenameFromUrl(url) {
    try {
      const path = new URL(url, window.location.href).pathname;
      const last = path.split('/').pop();
      return last || 'screenshot';
    } catch (e) {
      return 'screenshot';
    }
  }

  let current = 0;

  let lastFocus = null;

  let lockedScrollY = 0;

  images.forEach(function (img, i) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'strip-thumb';
    button.setAttribute('aria-label', (window.freshfolioLightbox && window.freshfolioLightbox.imageLabel ? window.freshfolioLightbox.imageLabel : 'Image') + ' ' + (i + 1));
    const previewImage = document.createElement('img');
    previewImage.src = img.preview;
    previewImage.alt = '';
    button.appendChild(previewImage);
    button.addEventListener('click', function () { goTo(i); });
    lightboxStrip.appendChild(button);
  });

  function openLightbox(index) {
    lastFocus = document.activeElement;
    current = index;
    lightbox.hidden = false;
    lightbox.classList.add('open');
    lockedScrollY = window.scrollY || window.pageYOffset || 0;
    document.body.style.top = '-' + lockedScrollY + 'px';
    document.body.classList.add('freshfolio-lightbox-open');
    render();
    if (lightboxCloseBtn) lightboxCloseBtn.focus();
  }

  function closeLightbox() {
    lightbox.classList.remove('open');
    lightbox.hidden = true;
    document.body.classList.remove('freshfolio-lightbox-open');
    document.body.style.top = '';
    window.scrollTo(0, lockedScrollY);
    if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus();
    }
  }

  function goTo(index) {
    const target = (index + images.length) % images.length;

    if (current === target) {
      return;
    }

    lightboxImage.classList.add('switching');

    let resolved = false;
    const swap = function () {
      if (resolved) return;
      resolved = true;
      lightboxImage.removeEventListener('transitionend', swap);
      current = target;
      render();
      lightboxImage.classList.remove('switching');
    };

    lightboxImage.addEventListener('transitionend', swap, { once: true });
    window.setTimeout(swap, 250);
  }

  function render() {
    const img = images[current];
    lightboxImage.src = img.src;
    lightboxImage.alt = (window.freshfolioLightbox && window.freshfolioLightbox.screenshotLabel ? window.freshfolioLightbox.screenshotLabel : 'Screenshot') + ' ' + (current + 1);
    lightboxCounter.textContent = (current + 1) + ' / ' + images.length;
    lightboxTitle.textContent = (window.freshfolioLightbox && window.freshfolioLightbox.screenshotLabel ? window.freshfolioLightbox.screenshotLabel : 'Screenshot') + ' ' + (current + 1);
    lightboxCaption.textContent = img.caption;
    lightboxCaption.style.display = img.caption ? '' : 'none';
    if (lightboxDownloadBtn) {
      lightboxDownloadBtn.href = img.src;
      lightboxDownloadBtn.setAttribute('download', filenameFromUrl(img.src));
    }

    Array.from(lightboxStrip.children).forEach(function (el, i) {
      el.classList.toggle('active', i === current);
    });
    const activeStrip = lightboxStrip.children[current];
    if (activeStrip && typeof activeStrip.scrollIntoView === 'function') {
      activeStrip.scrollIntoView({ inline: 'center', behavior: 'smooth', block: 'nearest' });
    }

    thumbEls.forEach(function (el, i) {
      el.classList.toggle('active', i === current);
    });
  }

  thumbEls.forEach(function (el) {
    el.addEventListener('click', function () {
      const idx = parseInt(el.dataset.index, 10) || 0;
      openLightbox(idx);
    });
  });

  if (lightboxCloseBtn) lightboxCloseBtn.addEventListener('click', closeLightbox);
  if (lightboxPrevBtn) lightboxPrevBtn.addEventListener('click', function () { goTo(current - 1); });
  if (lightboxNextBtn) lightboxNextBtn.addEventListener('click', function () { goTo(current + 1); });

  lightbox.addEventListener('click', function (e) {
    if (e.target === lightbox) closeLightbox();
  });

  let touchStartX = 0;
  let touchStartY = 0;
  let touchActive = false;

  lightbox.addEventListener('touchstart', function (e) {
    if (!e.touches || e.touches.length !== 1) return;
    touchActive = true;
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
  }, { passive: true });

  lightbox.addEventListener('touchend', function (e) {
    if (!touchActive || !e.changedTouches || !e.changedTouches.length) return;
    touchActive = false;
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = e.changedTouches[0].clientY - touchStartY;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
      if (dx < 0) goTo(current + 1);
      else goTo(current - 1);
    }
  }, { passive: true });

  function getFocusable() {
    return Array.from(
      lightbox.querySelectorAll(
        'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )
    ).filter(function (el) {
      return el.offsetParent !== null;
    });
  }

  document.addEventListener('keydown', function (e) {
    if (!lightbox.classList.contains('open')) return;
    if (e.key === 'ArrowLeft') goTo(current - 1);
    else if (e.key === 'ArrowRight') goTo(current + 1);
    else if (e.key === 'Escape') closeLightbox();
    else if (e.key === 'Tab') {
      const focusable = getFocusable();
      if (!focusable.length) {
        e.preventDefault();
        return;
      }
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      const active = document.activeElement;
      if (e.shiftKey && active === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && active === last) {
        e.preventDefault();
        first.focus();
      } else if (!lightbox.contains(active)) {
        e.preventDefault();
        first.focus();
      }
    }
  });
})();
