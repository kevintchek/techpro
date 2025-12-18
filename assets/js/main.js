// assets/js/main.js
// ============================================================
//  ArtisanApp — JavaScript global
// ============================================================

'use strict';

// ------------------------------------------------------------
//  Toggle visibilité mot de passe
// ------------------------------------------------------------
function togglePwd(fieldId, btn) {
  const input = document.getElementById(fieldId);
  const icon  = btn.querySelector('i');
  if (!input) return;
  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
}

// ------------------------------------------------------------
//  Recherche AJAX artisans (sur la page liste)
// ------------------------------------------------------------
const artisansGrid = document.getElementById('artisans-grid');
const formFilter   = document.getElementById('form-filter');

if (formFilter && artisansGrid) {
  let searchTimer;

  // Déclenche la recherche AJAX en tapant dans le champ "q"
  const inputQ = formFilter.querySelector('input[name="q"]');
  if (inputQ) {
    inputQ.addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => ajaxSearch(), 400);
    });
  }

  // Déclenche aussi au changement de catégorie ou ville
  ['select[name="category"]', 'input[name="ville"]'].forEach(sel => {
    const el = formFilter.querySelector(sel);
    if (el) el.addEventListener('change', () => ajaxSearch());
  });

  function ajaxSearch() {
    const params = new URLSearchParams(new FormData(formFilter));
    params.set('ajax', '1');

    fetch('/index.php?page=artisans&' + params.toString(), {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
      if (data.html !== undefined) {
        artisansGrid.innerHTML = data.html;
      }
    })
    .catch(() => {/* silencieux en cas d'erreur réseau */});
  }
}

// ------------------------------------------------------------
//  Confirmation suppression avec bouton danger
// ------------------------------------------------------------
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    const msg = el.dataset.confirm || 'Confirmer cette action ?';
    if (!confirm(msg)) e.preventDefault();
  });
});

// ------------------------------------------------------------
//  Auto-fermeture des alertes flash après 5 secondes
// ------------------------------------------------------------
document.querySelectorAll('.flash-success, .flash-error, .flash-info').forEach(alert => {
  setTimeout(() => {
    alert.style.transition = 'opacity .5s';
    alert.style.opacity    = '0';
    setTimeout(() => alert.remove(), 500);
  }, 5000);
});

// ------------------------------------------------------------
//  Compteur de caractères pour les textareas
// ------------------------------------------------------------
document.querySelectorAll('textarea[minlength]').forEach(ta => {
  const min    = parseInt(ta.getAttribute('minlength'));
  const counter = document.createElement('small');
  counter.style.cssText = 'color:var(--muted);float:right;font-size:.78rem';
  ta.parentNode.insertBefore(counter, ta.nextSibling);

  function update() {
    const len = ta.value.length;
    counter.textContent = len + ' / min ' + min;
    counter.style.color = len >= min ? '#10B981' : 'var(--muted)';
  }
  ta.addEventListener('input', update);
  update();
});

// ------------------------------------------------------------
//  Animations au scroll (Intersection Observer)
// ------------------------------------------------------------
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity    = '1';
      entry.target.style.transform  = 'translateY(0)';
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-up').forEach(el => {
  el.style.opacity   = '0';
  el.style.transform = 'translateY(24px)';
  el.style.transition = 'opacity .5s ease, transform .5s ease';
  observer.observe(el);
});

// ------------------------------------------------------------
//  Prévisualisation photo avant upload
// ------------------------------------------------------------
const photoInput = document.querySelector('input[name="photo"]');
if (photoInput) {
  photoInput.addEventListener('change', function () {
    const file    = this.files[0];
    const preview = document.getElementById('photo-preview');
    if (!file || !preview) return;

    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
      alert('Format accepté : JPG, PNG ou WEBP.');
      this.value = '';
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      alert('La photo ne doit pas dépasser 2 Mo.');
      this.value = '';
      return;
    }

    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; };
    reader.readAsDataURL(file);
  });
}
