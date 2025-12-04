<?php
// views/auth/register.php
$page_title = 'Inscription';
include __DIR__ . '/../../includes/header.php';
?>

<section class="py-5 bg-cream" style="min-height:80vh;display:flex;align-items:center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8">

        <div class="text-center mb-4">
          <a href="<?= APP_URL ?>/index.php?page=home"
             style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--navy);text-decoration:none">
            Tech<span style="color:var(--gold-dark)">Pro</span>
          </a>
          <p class="text-muted mt-1" style="font-size:.92rem">Créez votre compte gratuitement</p>
        </div>

        <div class="form-card">
          <h3 class="mb-1">Créer un compte</h3>
          <p class="text-muted mb-4" style="font-size:.9rem">
            Déjà inscrit ?
            <a href="<?= APP_URL ?>/index.php?page=login" style="color:var(--gold-dark);font-weight:600">
              Se connecter
            </a>
          </p>

          <!-- Sélecteur de rôle -->
          <div class="row g-3 mb-4">
            <div class="col-6">
              <label class="d-block" style="cursor:pointer">
                <input type="radio" name="role_select" value="client" class="d-none role-radio" checked>
                <div class="role-card text-center p-3 rounded-3"
                     style="border:2px solid var(--gold);background:#FFFBF0;transition:.2s"
                     id="card-client">
                  <i class="bi bi-person-circle" style="font-size:2rem;color:var(--gold-dark)"></i>
                  <div class="fw-600 mt-2" style="color:var(--navy)">Je cherche un technicien</div>
                  <small class="text-muted">Compte client</small>
                </div>
              </label>
            </div>
            <div class="col-6">
              <label class="d-block" style="cursor:pointer">
                <input type="radio" name="role_select" value="artisan" class="d-none role-radio">
                <div class="role-card text-center p-3 rounded-3"
                     style="border:2px solid var(--cream-dark);transition:.2s"
                     id="card-artisan">
                  <i class="bi bi-tools" style="font-size:2rem;color:var(--muted)"></i>
                  <div class="fw-600 mt-2" style="color:var(--navy)">Je suis technicien</div>
                  <small class="text-muted">Compte professionnel</small>
                </div>
              </label>
            </div>
          </div>

          <form method="POST" action="<?= APP_URL ?>/index.php?page=register" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="role" id="role-hidden" value="<?= e(old('role', 'client')) ?>">

            <div class="row g-3">

              <!-- Nom -->
              <div class="col-md-6">
                <label class="form-label" for="nom">
                  <i class="bi bi-person me-1" style="color:var(--gold-dark)"></i>Nom
                </label>
                <input type="text" id="nom" name="nom"
                       class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                       placeholder="KAMGA"
                       value="<?= old('nom') ?>" required>
                <?php if (isset($errors['nom'])): ?>
                <div class="invalid-feedback"><?= e($errors['nom']) ?></div>
                <?php endif; ?>
              </div>

              <!-- Prénom -->
              <div class="col-md-6">
                <label class="form-label" for="prenom">
                  <i class="bi bi-person me-1" style="color:var(--gold-dark)"></i>Prénom
                </label>
                <input type="text" id="prenom" name="prenom"
                       class="form-control <?= isset($errors['prenom']) ? 'is-invalid' : '' ?>"
                       placeholder="Paul"
                       value="<?= old('prenom') ?>" required>
                <?php if (isset($errors['prenom'])): ?>
                <div class="invalid-feedback"><?= e($errors['prenom']) ?></div>
                <?php endif; ?>
              </div>

              <!-- Email -->
              <div class="col-12">
                <label class="form-label" for="email">
                  <i class="bi bi-envelope me-1" style="color:var(--gold-dark)"></i>Adresse email
                </label>
                <input type="email" id="email" name="email"
                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       placeholder="vous@example.com"
                       value="<?= old('email') ?>"
                       autocomplete="email" required>
                <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                <?php endif; ?>
              </div>

              <!-- Mot de passe -->
              <div class="col-md-6">
                <label class="form-label" for="password">
                  <i class="bi bi-lock me-1" style="color:var(--gold-dark)"></i>Mot de passe
                </label>
                <div class="input-group">
                  <input type="password" id="password" name="password"
                         class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                         placeholder="Min. 8 caractères"
                         autocomplete="new-password" required minlength="8">
                  <button type="button" class="input-group-text"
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
              <div class="col-md-6">
                <label class="form-label" for="confirm">
                  <i class="bi bi-lock-fill me-1" style="color:var(--gold-dark)"></i>Confirmer
                </label>
                <div class="input-group">
                  <input type="password" id="confirm" name="confirm"
                         class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                         placeholder="Répéter le mot de passe"
                         autocomplete="new-password" required>
                  <button type="button" class="input-group-text"
                          style="background:var(--cream);border-color:#E0DED8;cursor:pointer"
                          onclick="togglePwd('confirm', this)">
                    <i class="bi bi-eye" id="icon-confirm"></i>
                  </button>
                </div>
                <?php if (isset($errors['confirm'])): ?>
                <div class="invalid-feedback d-block"><?= e($errors['confirm']) ?></div>
                <?php endif; ?>
              </div>

              <!-- Conditions -->
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="cgu" required>
                  <label class="form-check-label" for="cgu" style="font-size:.88rem">
                    J'accepte les <a href="#" style="color:var(--gold-dark)">conditions d'utilisation</a>
                  </label>
                </div>
              </div>

            </div><!-- /row inputs -->

            <button type="submit" class="btn-gold w-100 mt-4 py-3" style="font-size:1rem">
              <i class="bi bi-person-plus me-2"></i>Créer mon compte
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<script>
// Sélecteur de rôle visuel
document.querySelectorAll('.role-radio').forEach(radio => {
  radio.addEventListener('change', () => {
    document.getElementById('role-hidden').value = radio.value;
    document.getElementById('card-client').style.borderColor  = radio.value === 'client'  ? 'var(--gold)' : 'var(--cream-dark)';
    document.getElementById('card-client').style.background   = radio.value === 'client'  ? '#FFFBF0'     : 'var(--white)';
    document.getElementById('card-artisan').style.borderColor = radio.value === 'artisan' ? 'var(--gold)' : 'var(--cream-dark)';
    document.getElementById('card-artisan').style.background  = radio.value === 'artisan' ? '#FFFBF0'     : 'var(--white)';
    document.getElementById('card-client').querySelector('i').style.color  = radio.value === 'client'  ? 'var(--gold-dark)' : 'var(--muted)';
    document.getElementById('card-artisan').querySelector('i').style.color = radio.value === 'artisan' ? 'var(--gold-dark)' : 'var(--muted)';
  });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
