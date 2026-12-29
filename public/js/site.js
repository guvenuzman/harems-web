/* Harem's: menü, yapışkan başlık, belge büyütme, video, form odaklama. */
(function () {
  var header = document.getElementById('site-header');
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('main-nav');
  var label = btn && btn.querySelector('.menu-btn-label');

  function setMenu(open) {
    if (!btn || !nav) return;
    nav.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? (btn.dataset.menuClose || 'Menüyü kapat') : (btn.dataset.menuOpen || 'Menü'));
    document.body.style.overflow = open && window.matchMedia('(max-width: 960px)').matches ? 'hidden' : '';
  }

  if (btn && nav) {
    btn.addEventListener('click', function () {
      setMenu(!nav.classList.contains('open'));
    });
    nav.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { setMenu(false); });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setMenu(false);
    });
  }

  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  var box = document.getElementById('lightbox');
  if (box && box.showModal) {
    var img = box.querySelector('img');
    document.addEventListener('click', function (e) {
      var a = e.target.closest('[data-lightbox]');
      if (!a) return;
      e.preventDefault();
      img.src = a.getAttribute('href');
      img.alt = (a.querySelector('img') || {}).alt || '';
      box.showModal();
    });
    box.addEventListener('click', function (e) { if (e.target === box || e.target.closest('.close')) box.close(); });
  }

  document.querySelectorAll('[data-video-toggle]').forEach(function (b) {
    var v = document.getElementById(b.getAttribute('data-video-toggle'));
    if (!v) return;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function labelVideo() { b.textContent = v.paused ? b.dataset.play : b.dataset.pause; }
    var save = navigator.connection && navigator.connection.saveData;
    if (v.hasAttribute('data-autoplay') && !reduce && !save && window.matchMedia('(min-width: 961px)').matches) {
      v.preload = 'auto'; var p = v.play(); if (p && p.catch) p.catch(function () {});
    }
    v.addEventListener('play', labelVideo); v.addEventListener('pause', labelVideo); labelVideo();
    b.addEventListener('click', function () { v.paused ? v.play() : v.pause(); });
  });

  var f = document.querySelector('[data-focus]');
  if (f) f.focus();
})();
