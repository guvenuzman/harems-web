/* Harem's: menü, başlık, ışıltı, kaydırma, belge, video, form. */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var header = document.getElementById('site-header');
  var btn = document.querySelector('.menu-btn');
  var nav = document.getElementById('main-nav');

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

  var reveals = document.querySelectorAll('.reveal');
  if (reduce || !('IntersectionObserver' in window)) {
    reveals.forEach(function (el) { el.classList.add('is-in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    reveals.forEach(function (el) { io.observe(el); });
  }

  var stage = document.querySelector('[data-parallax]');
  if (stage && !reduce) {
    window.addEventListener('scroll', function () {
      var y = Math.min(window.scrollY, 480);
      stage.style.transform = 'translateY(' + (y * 0.06) + 'px)';
    }, { passive: true });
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

  var slider = document.querySelector('[data-hero-slider]');
  if (slider) {
    var slides = Array.prototype.slice.call(slider.querySelectorAll('.hero-slide'));
    var dots = Array.prototype.slice.call(slider.querySelectorAll('.hero-dot'));
    var caption = slider.querySelector('[data-hero-caption]');
    var index = 0;
    var timer = null;
    var startX = 0;
    function show(next) {
      index = (next + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        var on = i === index;
        slide.classList.toggle('is-active', on);
        slide.setAttribute('aria-hidden', on ? 'false' : 'true');
        slide.tabIndex = on ? 0 : -1;
      });
      dots.forEach(function (dot, i) {
        dot.classList.toggle('is-active', i === index);
        dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
      });
      if (caption) caption.textContent = slides[index].getAttribute('data-caption') || '';
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function play() {
      stop();
      if (reduce || slides.length < 2) return;
      timer = setInterval(function () { show(index + 1); }, 6000);
    }
    var prev = slider.querySelector('.hero-prev');
    var next = slider.querySelector('.hero-next');
    if (prev) prev.addEventListener('click', function () { show(index - 1); play(); });
    if (next) next.addEventListener('click', function () { show(index + 1); play(); });
    dots.forEach(function (dot, i) { dot.addEventListener('click', function () { show(i); play(); }); });
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', play);
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', function (e) { if (!slider.contains(e.relatedTarget)) play(); });
    slider.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); show(index + (document.documentElement.dir === 'rtl' ? -1 : 1)); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); show(index + (document.documentElement.dir === 'rtl' ? 1 : -1)); }
    });
    slider.addEventListener('touchstart', function (e) { startX = e.changedTouches[0].clientX; stop(); }, { passive: true });
    slider.addEventListener('touchend', function (e) {
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 40) show(index + (dx < 0 ? 1 : -1));
      play();
    }, { passive: true });
    play();
  }
})();
