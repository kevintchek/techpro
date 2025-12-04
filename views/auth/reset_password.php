<?php
$page_title = 'Nouveau mot de passe';
include __DIR__ . '/../../includes/header.php';
?>

<section class="py-5 bg-cream" style="min-height:80vh;display:flex;align-items:center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8 col-xl-6">

        <!-- Logo centré -->
        <div class="text-center mb-4">
          <a href="<?= APP_URL ?>/index.php?page=home"
             style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--navy);text-decoration:none">
            Tech<span style="color:var(--gold-dark)">Pro</span>
          </a>
          <p class="text-muted mt-1" style="font-size:.92rem">
            Choisissez un nouveau mot de passe
          </p>
        </div>

        <div class="form-card">
          <h3 class="mb-1">Nouveau mot de passe</h3>
          <p class="text-muted mb-4" style="font-size:.9rem">
            Choisissez un mot de passe sécurisé d'au moins 8 caractères.
          </p>

          <?php if (!empty($errors)): ?>
          <div class="flash-error mb-4">
            <i class="bi bi-x-circle me-2"></i>
            <?php foreach ($errors as $err): ?>
              <?= e($err) ?><br>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <form method="POST"
                action="<?= APP_URL ?>/index.php?page=reset-password&token=<?= urlencode($token) ?>"
                novalidate>
            <?= csrf_field() ?>

            <!-- Nouveau mot de passe -->
            <div class="mb-3">
              <label class="form-label" for="password">
                <i class="bi bi-lock me-1" style="color:var(--gold-dark)"></i>Nouveau mot de passe
              </label>
              <div class="input-group">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       placeholder="Min. 8 caractères"
                       autocomplete="new-password"
                       required
                       minlength="8">
                <button type="button"
                        class="input-group-text"
                        style="background:var(--cream);border-color:#E0DED8;cursor:pointer"
                        onclick="togglePwd('password', this)">
                  <i class="bi bi-eye" id="icon-password"></i>
                </button>
              </div>
              <?php if (isset($errors['password'])): ?>
              <div class="invalid-feedback d-block"><?= e($errors['password']) ?></div>
              <?php endif; ?>
            </div>

            <!-- Confirmation -->
            <div class="mb-4">
              <label class="form-label" for="confirm">
                <i class="bi bi-lock-fill me-1" style="color:var(--gold-dark)"></i>Confirmer le mot de passe
              </label>
              <div class="input-group">
                <input type="password"
                       id="confirm"
                       name="confirm"
                       class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                       placeholder="Répéter le mot de passe"
                       autocomplete="new-password"
                       required>
                <button type="button"
                        class="input-group-text"
                        style="background:var(--cream);border-color:#E0DED8;cursor:pointer"
                        onclick="togglePwd('confirm', this)">
                  <i class="bi bi-eye" id="icon-confirm"></i>
                </button>
              </div>
              <?php if (isset($errors['confirm'])): ?>
              <div class="invalid-feedback d-block"><?= e($errors['confirm']) ?></div>
              <?php endif; ?>
            </div>

            <!-- Indicateur de force du mot de passe -->
            <div class="mb-4" id="strength-wrap" style="display:none">
              <div style="font-size:.8rem;color:var(--muted);margin-bottom:4px">
                Force du mot de passe : <span id="strength-label">—</span>
              </div>
              <div style="height:4px;background:var(--cream-dark);border-radius:4px;overflow:hidden">
                <div id="strength-bar"
                     style="height:100%;width:0;border-radius:4px;transition:width .3s,background .3s"></div>
              </div>
            </div>

            <button type="submit" class="btn-gold w-100 py-3" style="font-size:1rem">
              <i class="bi bi-check-circle me-2"></i>Enregistrer le nouveau mot de passe
            </button>
          </form>

          <div class="text-center mt-4">
            <a href="<?= APP_URL ?>/index.php?page=login"
               style="font-size:.88rem;color:var(--muted)">
              <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
            </a>
          </div>

        </div><!-- /form-card -->

      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var pwdInput    = document.getElementById('password');
  var confirmInput = document.getElementById('confirm');
  var wrap        = document.getElementById('strength-wrap');
  var bar         = document.getElementById('strength-bar');
  var label       = document.getElementById('strength-label');

  var levels = [
    { min: 0,  max: 25,  color: '#EF4444', text: 'Très faible' },
    { min: 26, max: 50,  color: '#F97316', text: 'Faible'      },
    { min: 51, max: 75,  color: '#EAB308', text: 'Moyen'       },
    { min: 76, max: 100, color: '#22C55E', text: 'Fort'        },
  ];

  function score(val) {
    var s = 0;
    if (val.length >= 8)                      s += 25;
    if (val.length >= 12)                     s += 15;
    if (/[A-Z]/.test(val))                    s += 20;
    if (/[0-9]/.test(val))                    s += 20;
    if (/[^A-Za-z0-9]/.test(val))            s += 20;
    return Math.min(s, 100);
  }

  pwdInput.addEventListener('input', function () {
    var val = pwdInput.value;
    if (!val) { wrap.style.display = 'none'; return; }
    wrap.style.display = 'block';
    var pct = score(val);
    bar.style.width = pct + '%';
    var lvl = levels.find(function (l) { return pct >= l.min && pct <= l.max; });
    if (lvl) { bar.style.background = lvl.color; label.textContent = lvl.text; }
  });

  // Validation côté client : confirmer la correspondance
  confirmInput.addEventListener('input', function () {
    if (confirmInput.value && confirmInput.value !== pwdInput.value) {
      confirmInput.setCustomValidity('Les mots de passe ne correspondent pas.');
    } else {
      confirmInput.setCustomValidity('');
    }
  });
})();
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
