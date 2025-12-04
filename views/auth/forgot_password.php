<?php
$page_title = 'Mot de passe oublié';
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
            Réinitialisation du mot de passe
          </p>
        </div>

        <div class="form-card">

          <?php if ($success): ?>

            <!-- ── État : email envoyé ── -->
            <div class="text-center py-3">
              <div style="width:64px;height:64px;background:#D1FAE5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem">
                <i class="bi bi-envelope-check" style="font-size:1.75rem;color:#065F46"></i>
              </div>
              <h3 class="mb-2">Vérifiez votre boîte mail</h3>
              <p class="text-muted" style="font-size:.93rem;max-width:360px;margin:0 auto 1.5rem">
                Si un compte est associé à cette adresse, vous recevrez un lien
                valable <strong>1 heure</strong> pour réinitialiser votre mot de passe.
              </p>
              <a href="<?= APP_URL ?>/index.php?page=login"
                 class="btn-outline-gold d-inline-block px-4 py-2" style="border-radius:10px">
                <i class="bi bi-arrow-left me-2"></i>Retour à la connexion
              </a>
            </div>

          <?php else: ?>

            <!-- ── Formulaire ── -->
            <h3 class="mb-1">Mot de passe oublié ?</h3>
            <p class="text-muted mb-4" style="font-size:.9rem">
              Saisissez votre adresse email et nous vous enverrons un lien pour
              choisir un nouveau mot de passe.
            </p>

            <?php if (!empty($errors['email'])): ?>
            <div class="flash-error mb-4">
              <i class="bi bi-x-circle me-2"></i><?= e($errors['email']) ?>
            </div>
            <?php endif; ?>

            <form method="POST"
                  action="<?= APP_URL ?>/index.php?page=forgot-password"
                  novalidate>
              <?= csrf_field() ?>

              <div class="mb-4">
                <label class="form-label" for="email">
                  <i class="bi bi-envelope me-1" style="color:var(--gold-dark)"></i>Adresse email
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       placeholder="vous@example.com"
                       value="<?= e($_POST['email'] ?? '') ?>"
                       autocomplete="email"
                       required>
                <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                <?php endif; ?>
              </div>

              <button type="submit" class="btn-gold w-100 py-3" style="font-size:1rem">
                <i class="bi bi-send me-2"></i>Envoyer le lien de réinitialisation
              </button>
            </form>

            <div class="text-center mt-4">
              <a href="<?= APP_URL ?>/index.php?page=login"
                 style="font-size:.88rem;color:var(--muted)">
                <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
              </a>
            </div>

          <?php endif; ?>

        </div><!-- /form-card -->

      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
