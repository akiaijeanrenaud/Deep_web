/* METFPA-DEEP : comportements communs aux pages internes (menu, flash info, retour en haut, recherche) */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Menu mobile et sous-menus */
  var burger = document.getElementById('burger');
  var nav = document.getElementById('nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      var i = burger.querySelector('i'); if (i) i.className = open ? 'fa fa-xmark' : 'fa fa-bars';
    });
    nav.querySelectorAll('a[data-sub]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        if (window.innerWidth < 992) a.parentElement.classList.toggle('open');
      });
    });
    document.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && !burger.contains(e.target)) {
        nav.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
        var i = burger.querySelector('i'); if (i) i.className = 'fa fa-bars';
      }
    });
  }

  /* Flash info */
  var flash = document.getElementById('flashInfo');
  var closeFlash = function () { if (flash) { flash.remove(); flash = null; } };
  var fc = document.getElementById('flashClose');
  if (fc) fc.addEventListener('click', closeFlash);
  if (flash) setTimeout(closeFlash, 15000);

  /* En-tête et retour en haut */
  var header = document.getElementById('header');
  var toTop = document.getElementById('toTop');
  var onScroll = function () {
    if (header) header.classList.toggle('scrolled', window.scrollY > 20);
    if (toTop) toTop.classList.toggle('visible', window.scrollY > 500);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });

  /* Fenêtres (dialog) : ouverture par [data-dialog], fermeture par [data-close] ou clic sur le fond */
  document.querySelectorAll('[data-dialog]').forEach(function (t) {
    t.addEventListener('click', function (e) {
      var d = document.getElementById(t.getAttribute('data-dialog'));
      if (!d) return;
      e.preventDefault();
      if (typeof d.showModal === 'function') d.showModal(); else d.setAttribute('open', '');
      document.documentElement.classList.add('modal-open');
    });
  });
  document.querySelectorAll('dialog.modal').forEach(function (d) {
    d.addEventListener('click', function (e) { if (e.target === d || e.target.closest('[data-close]')) { if (d.close) d.close(); else d.removeAttribute('open'); } });
    d.addEventListener('close', function () { if (!document.querySelector('dialog.modal[open]')) document.documentElement.classList.remove('modal-open'); });
  });

  /* Filtres automatiques : un <select data-autosubmit> envoie son formulaire au changement */
  document.querySelectorAll('select[data-autosubmit]').forEach(function (s) {
    s.addEventListener('change', function () { if (s.form) s.form.submit(); });
  });
})();
