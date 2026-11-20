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
    const forsteFelt = [...modal.querySelectorAll('select, input:not([type="hidden"]), textarea')]
      .find(function (felt) { return felt.offsetParent !== null; });
    if (forsteFelt) forsteFelt.focus();
    return modal;
  }

  function lukkModal(modal) {
    if (modal) modal.hidden = true;
  }

  document.querySelectorAll('[data-apne-modal]').forEach(function (knapp) {
    knapp.addEventListener('click', function () {
      const modal = apneModal(knapp.dataset.apneModal);
      if (modal) laasSpill(modal, null);
    });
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

  document.querySelectorAll('.opplasting').forEach(function (boks) {
    const fil = boks.querySelector('input[type="file"]');
    fil.addEventListener('change', function () {
      boks.querySelector('[data-filnavn]').textContent = fil.files.length ? fil.files[0].name : '';
      boks.classList.toggle('har-fil', fil.files.length > 0);

      const spillFelt = boks.closest('form').querySelector('[data-bare-skjermbilde]');
      if (spillFelt) {
        const erBilde = fil.files.length > 0 && /\.(png|jpe?g)$/i.test(fil.files[0].name);
        spillFelt.hidden = !erBilde;
        spillFelt.querySelector('select').required = erBilde;
      }
    });
  });

  document.querySelectorAll('[data-send-ved-valg]').forEach(function (fil) {
    fil.addEventListener('change', function () {
      if (fil.files.length) fil.form.requestSubmit();
    });
  });

  document.addEventListener('submit', function (e) {
    const knapp = e.submitter || e.target.querySelector('[type="submit"]');
    if (knapp && knapp.matches('.knapp-hoved, .knapp-sekundar')) knapp.classList.add('er-opptatt');

    const laster = document.getElementById('laster');
    if (laster && e.target.dataset.laster) {
      document.getElementById('laster-tekst').textContent = e.target.dataset.laster;
      document.querySelectorAll('.modal').forEach(lukkModal);
      laster.hidden = false;
    }
  });
  addEventListener('pageshow', function () {
    document.querySelectorAll('.er-opptatt').forEach(function (knapp) { knapp.classList.remove('er-opptatt'); });
    const laster = document.getElementById('laster');
    if (laster) laster.hidden = true;
  });

  function laasSpill(modal, spillId) {
    const velger = modal.querySelector('select[data-spillvelger]');
    if (!velger) return;
    const skjult = modal.querySelector('input[data-laast-spill]');
    const valg = spillId ? velger.querySelector('option[value="' + CSS.escape(spillId) + '"]') : null;
    if (valg) valg.selected = true;
    const laast = valg !== null;
    velger.disabled = laast;
    velger.classList.toggle('opacity-50', laast);
    velger.classList.toggle('cursor-not-allowed', laast);
    skjult.disabled = !laast;
    skjult.value = velger.value;
  }

  window.openNewTicketModal = function (spillId) {
    const modal = apneModal('ny-ticket-modal');
    if (modal) laasSpill(modal, spillId);
  };
})();
