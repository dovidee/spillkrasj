(function () {
  'use strict';

  const toast = document.getElementById('toast');
  let skjulTimer = null;

  function visToast(tittel, tekst, type) {
    if (!toast) return;
    toast.dataset.type = type || 'ok';
    document.getElementById('toast-tittel').textContent = tittel;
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
    if (toast.hasAttribute('data-vis')) {
      visToast(toast.querySelector('#toast-tittel').textContent, toast.querySelector('#toast-tekst').textContent, toast.dataset.type);
    }
  }

  document.querySelectorAll('[data-toast-tekst]').forEach(function (el) {
    el.addEventListener('click', function () {
      visToast(el.dataset.toastTittel || 'Varsel', el.dataset.toastTekst, el.dataset.toastType || 'feil');
    });
  });

  document.querySelectorAll('[data-send-ved-endring]').forEach(function (felt) {
    felt.addEventListener('change', function () { felt.form.submit(); });
  });

  const menyKnapp = document.querySelector('[data-meny-knapp]');
  const meny = document.getElementById('mobilmeny');
  if (menyKnapp && meny) {
    menyKnapp.addEventListener('click', function () {
      meny.hidden = !meny.hidden;
      menyKnapp.setAttribute('aria-expanded', String(!meny.hidden));
    });
  }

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
    modal.addEventListener('click', function (e) { if (e.target === modal) lukkModal(modal); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.modal:not([hidden])').forEach(lukkModal);
  });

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

  window.visToast = visToast;
})();
