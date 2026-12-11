/* Harot Kozmetik: menü, belge büyütme, video duraklatma, form odaklama. */
(function () {
  var btn = document.querySelector('.menu-btn'), nav = document.getElementById('main-nav');
  if (btn && nav) btn.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });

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
    function label() { b.textContent = v.paused ? b.dataset.play : b.dataset.pause; }
    if (reduce) { v.removeAttribute('autoplay'); v.pause(); }
    v.addEventListener('play', label); v.addEventListener('pause', label); label();
    b.addEventListener('click', function () { v.paused ? v.play() : v.pause(); });
  });

  var f = document.querySelector('[data-focus]');
  if (f) f.focus();
})();
