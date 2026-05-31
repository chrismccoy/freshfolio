/**
 * Scroll-to-top floating button.
 */
(function () {
  var btn = document.querySelector('.scroll-top');
  if (!btn) return;

  var revealAt   = parseInt(btn.dataset.revealAt || '400', 10);
  var visible    = false;
  var ticking    = false;
  var prefersRM  = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function setVisible(next) {
    if (next === visible) return;
    visible = next;
    btn.classList.toggle('is-visible', visible);
    btn.setAttribute('aria-hidden', visible ? 'false' : 'true');
    btn.tabIndex = visible ? 0 : -1;
  }

  function onScroll() {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () {
      setVisible(window.pageYOffset > revealAt);
      ticking = false;
    });
  }

  function scrollToTop() {
    if (prefersRM || !('scrollTo' in window)) {
      window.scrollTo(0, 0);
      return;
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  btn.addEventListener('click', function (e) {
    e.preventDefault();
    scrollToTop();
  });

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
