<?php

$page_title = 'Connexion';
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
            Connectez-vous à votre espace
          </p>
        </div>

        <div class="form-card">
          <h3 class="mb-1">Connexion</h3>
          <p class="text-muted mb-4" style="font-size:.9rem">
            Pas encore de compte ?
            <a href="<?= APP_URL ?>/index.php?page=register" style="color:var(--gold-dark);font-weight:600">
              S'inscrire gratuitement
            </a>
          </p>

          <?php if (!empty($errors['global'])): ?>
          <div class="flash-error mb-4">
            <i class="bi bi-x-circle me-2"></i><?= e($errors['global']) ?>
          </div>
          <?php endif; ?>

          <form method="POST" action="<?= APP_URL ?>/index.php?page=login" novalidate>
            <?= csrf_field() ?>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label" for="email">
                <i class="bi bi-envelope me-1" style="color:var(--gold-dark)"></i>Adresse email
              </label>
              <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                     placeholder="vous@example.com"
                     value="<?= e($old['email'] ?? '') ?>"
                     autocomplete="email" required>
              <?php if (isset($errors['email'])): ?>
              <div class="invalid-feedback"><?= e($errors['email']) ?></div>
              <?php endif; ?>
            </div>

            <!-- Mot de passe -->
            <div class="mb-4">
              <div class="d-flex justify-content-between">
                <label class="form-label" for="password">
                  <i class="bi bi-lock me-1" style="color:var(--gold-dark)"></i>Mot de passe
                </label>
                <a href="<?= APP_URL ?>/index.php?page=forgot-password"
                   style="font-size:.85rem;color:var(--muted)">Oublié ?</a>
              </div>
              <div class="input-group">
                <input type="password" id="password" name="password"
                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       placeholder="••••••••"
                       autocomplete="current-password" required>
                <button type="button" class="input-group-text"
                        style="background:var(--cream);border-color:#E0DED8;cursor:pointer"
                        onclick="togglePwd('password', this)">
                  <i class="bi bi-eye" id="icon-password"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn-gold w-100 py-3" style="font-size:1rem">
              <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>
          </form>

          <!-- Séparateur -->
          <div class="d-flex align-items-center gap-3 my-4">
            <hr class="flex-grow-1" style="border-color:var(--cream-dark)">
            <span class="text-muted" style="font-size:.82rem;white-space:nowrap">Vous êtes technicien ?</span>
            <hr class="flex-grow-1" style="border-color:var(--cream-dark)">
          </div>
          <a href="<?= APP_URL ?>/index.php?page=register"
             class="btn-outline-gold d-block text-center" style="border-radius:12px;padding:.85rem">
            Créer un profil technicien
          </a>
        </div>

      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
