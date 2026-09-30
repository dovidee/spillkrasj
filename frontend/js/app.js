/* SpillKrasj: alt av JavaScript for sidene (unntatt heroen og logoen, se hero.js og navbar-logo.js).
   HTML-en har ingen onclick. I stedet har elementene data-attributter som denne filen lytter etter:

     data-meny-knapp             knappen som åpner og lukker mobilmenyen
     data-apne-modal="id"        åpner vinduet med den id-en
     data-lukk-modal             lukker vinduet knappen ligger i
     data-toast-tittel/-tekst    viser et varsel når elementet klikkes (f.eks. GTA 6 som ikke er ute)
     data-send-ved-endring       sender skjemaet når valget endres (språkvalget på vilkar.php)

   Lastes med defer, så hele siden er ferdig lest inn før koden under kjører. */
(function () {
  'use strict';

  /* ---------- Varsel (toast) ---------- */
  const toast = document.getElementById('toast');
  let skjulTimer = null;

  function visToast(tittel, tekst, type) {
    if (!toast) return;
    toast.dataset.type = type || 'ok';
    document.getElementById('toast-tittel').textContent = tittel;   // textContent: aldri HTML, så ingen XSS
    document.getElementById('toast-tekst').textContent = tekst;
    toast.classList.add('er-synlig');
    clearTimeout(skjulTimer);
    skjulTimer = setTimeout(skjulToast, 5000);
  }

  function skjulToast() {
    if (toast) toast.classList.remove('er-synlig');
  }

  if (toast) {
    document.getElementById('toast-lukk').addEventListener('click', skjulToast);
    // PHP har lagt et varsel klart (f.eks. "Endringer lagret!" etter et skjema): vis det nå.
    if (toast.hasAttribute('data-vis')) {
      visToast(toast.querySelector('#toast-tittel').textContent, toast.querySelector('#toast-tekst').textContent, toast.dataset.type);
    }
  }

  document.querySelectorAll('[data-toast-tekst]').forEach(function (el) {
    el.addEventListener('click', function () {
      visToast(el.dataset.toastTittel || 'Varsel', el.dataset.toastTekst, el.dataset.toastType || 'feil');
    });
  });

  /* ---------- Skjema som sendes med en gang et valg endres ---------- */
  document.querySelectorAll('[data-send-ved-endring]').forEach(function (felt) {
    felt.addEventListener('change', function () { felt.form.submit(); });
  });

  /* ---------- Mobilmeny ---------- */
  const menyKnapp = document.querySelector('[data-meny-knapp]');
  const meny = document.getElementById('mobilmeny');
  if (menyKnapp && meny) {
    menyKnapp.addEventListener('click', function () {
      meny.hidden = !meny.hidden;
      menyKnapp.setAttribute('aria-expanded', String(!meny.hidden));
    });
  }

  /* ---------- Vinduer (modal) ---------- */
  function apneModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return null;
    modal.hidden = false;
    const forsteFelt = modal.querySelector('select, input, textarea');
    if (forsteFelt) forsteFelt.focus();
    return modal;
  }

  function lukkModal(modal) {
    if (modal) modal.hidden = true;
  }

  document.querySelectorAll('[data-apne-modal]').forEach(function (knapp) {
    knapp.addEventListener('click', function () { apneModal(knapp.dataset.apneModal); });
  });
  document.querySelectorAll('[data-lukk-modal]').forEach(function (knapp) {
    knapp.addEventListener('click', function () { lukkModal(knapp.closest('.modal')); });
  });
  document.querySelectorAll('.modal').forEach(function (modal) {
    // Klikk på den mørke bakgrunnen utenfor vinduet lukker det.
    modal.addEventListener('click', function (e) { if (e.target === modal) lukkModal(modal); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.modal:not([hidden])').forEach(lukkModal);
  });

  /* ---------- "Ny ticket" ----------
     Heroen (hero.js) kaller denne med id-en til spillet som vises, f.eks. 'r6s'.
     Er spillet ikke utgitt (GTA 6), får brukeren beskjed i stedet for å velge det. */
  window.openNewTicketModal = function (spillId) {
    const modal = apneModal('ny-ticket-modal');
    if (!modal || !spillId) return;
    const valg = modal.querySelector('select[name="spill"] option[value="' + CSS.escape(spillId) + '"]');
    if (!valg) return;
    if (valg.disabled) {
      visToast('Ikke utgitt ennå', valg.dataset.grunn || 'Dette spillet kan ikke velges ennå.', 'feil');
    } else {
      valg.selected = true;
    }
  };

  window.visToast = visToast;   // så hero.js og andre skript kan bruke samme varsel
})();
