<?php

$page_title = e($artisan['prenom']) . ' ' . e($artisan['nom']) . ' — Artisan';
include __DIR__ . '/../../includes/header.php';
?>

<!-- Hero profil -->
<div class="profile-hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-auto">
        <img src="<?= UPLOADS_URL ?>/<?= e($artisan['photo']) ?>"
             class="profile-avatar"
             alt="<?= e($artisan['nom']) ?>"
             onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'">
      </div>
      <div class="col">
        <div class="badge-categorie mb-2 d-inline-block"
             style="background:rgba(230,168,23,.2);color:var(--gold)">
          <?= e($artisan['categorie']) ?>
        </div>
        <h1 class="profile-name">
          <?= e($artisan['prenom']) ?> <?= e($artisan['nom']) ?>
        </h1>
        <p class="profile-meta">
          <i class="bi bi-geo-alt me-1"></i><?= e($artisan['ville']) ?>
          <?php if ($artisan['telephone']): ?>
            &nbsp;·&nbsp;
            <i class="bi bi-telephone me-1"></i><?= e($artisan['telephone']) ?>
          <?php endif; ?>
        </p>
        <div class="d-flex align-items-center gap-3 mt-2">
          <span class="stars fs-5"><?= render_stars($artisan['note_moyenne']) ?></span>
          <strong style="color:var(--gold);font-size:1.2rem">
            <?= number_format($artisan['note_moyenne'], 1) ?>
          </strong>
          <span style="color:rgba(255,255,255,.6);font-size:.9rem">
            (<?= $artisan['nb_avis'] ?> avis)
          </span>
        </div>
      </div>
      <div class="col-auto d-none d-md-block">
        <a href="#contact" class="btn-gold">
          <i class="bi bi-envelope me-2"></i>Contacter
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Contenu principal -->
<section class="py-5 bg-cream">
  <div class="container">
    <div class="row g-4">

      <!-- ===== COLONNE GAUCHE ===== -->
      <div class="col-lg-8">

        <!-- Bio -->
        <div class="form-card mb-4">
          <h4 class="mb-3"><i class="bi bi-person-lines-fill me-2" style="color:var(--gold-dark)"></i>À propos</h4>
          <p style="color:var(--muted);line-height:1.9">
            <?= nl2br(e($artisan['bio'] ?: 'Aucune description fournie.')) ?>
          </p>
        </div>

        <!-- Annonces -->
        <?php if (!empty($annonces)): ?>
        <div class="form-card mb-4">
          <h4 class="mb-4">
            <i class="bi bi-grid me-2" style="color:var(--gold-dark)"></i>
            Annonces (<?= count($annonces) ?>)
          </h4>
          <div class="row g-3">
            <?php foreach ($annonces as $ann): ?>
            <div class="col-md-6">
              <a href="<?= APP_URL ?>/index.php?page=annonce-detail&id=<?= $ann['id'] ?>"
                 class="text-decoration-none">
                <div style="background:var(--cream);border-radius:12px;padding:1.2rem;
                            border:1px solid var(--cream-dark);transition:var(--transition)"
                     onmouseover="this.style.borderColor='var(--gold)'"
                     onmouseout="this.style.borderColor='var(--cream-dark)'">
                  <span class="badge-categorie mb-2 d-inline-block"><?= e($ann['categorie']) ?></span>
                  <h6 style="color:var(--navy);font-family:'DM Sans',sans-serif;font-weight:600">
                    <?= e($ann['titre']) ?>
                  </h6>
                  <p class="text-muted mb-2" style="font-size:.85rem">
                    <?= e(mb_substr($ann['description'], 0, 80)) ?>…
                  </p>
                  <?php if ($ann['tarif_min']): ?>
                  <span style="color:var(--gold-dark);font-weight:600;font-size:.9rem">
                    <?= number_format($ann['tarif_min'], 0, ',', ' ') ?> FCFA
                    <?php if ($ann['tarif_max']): ?>
                      — <?= number_format($ann['tarif_max'], 0, ',', ' ') ?> FCFA
                    <?php endif; ?>
                  </span>
                  <?php endif; ?>
                </div>
              </a>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Avis clients -->
        <div class="form-card mb-4">
          <h4 class="mb-4">
            <i class="bi bi-star me-2" style="color:var(--gold-dark)"></i>
            Avis clients (<?= count($reviews) ?>)
          </h4>

          <?php if (empty($reviews)): ?>
            <p class="text-muted">Aucun avis pour le moment.</p>
          <?php else: ?>
            <div class="d-flex flex-column gap-3">
              <?php foreach ($reviews as $rev): ?>
              <div style="background:var(--cream);border-radius:12px;padding:1.2rem">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div>
                    <strong style="color:var(--navy)">
                      <?= e($rev['prenom'] ?? 'Client') ?> <?= e(mb_substr($rev['nom'] ?? '', 0, 1)) ?>.
                    </strong>
                    <div class="stars" style="font-size:.88rem"><?= render_stars($rev['note']) ?></div>
                  </div>
                  <small class="text-muted"><?= format_date($rev['created_at']) ?></small>
                </div>
                <p class="mb-0 text-muted" style="font-size:.92rem">
                  <?= e($rev['commentaire']) ?>
                </p>
              </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <!-- Formulaire avis (client connecté, pas encore noté) -->
          <?php if (session_is_logged() && $_SESSION['user_role'] === 'client' && !$deja_note): ?>
          <hr class="my-4">
          <h5 class="mb-3">Laisser un avis</h5>
          <form method="POST" action="<?= APP_URL ?>/index.php?page=review-submit">
            <?= csrf_field() ?>
            <input type="hidden" name="artisan_id" value="<?= $artisan['id'] ?>">

            <div class="mb-3">
              <label class="form-label">Votre note</label>
              <div class="d-flex gap-2" id="star-rating">
                <?php for ($s = 1; $s <= 5; $s++): ?>
                <label style="cursor:pointer;font-size:1.8rem;color:#D9D9D9;transition:.15s"
                       class="star-label">
                  <input type="radio" name="note" value="<?= $s ?>"
                         style="display:none" required>
                  ★
                </label>
                <?php endfor; ?>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Commentaire</label>
              <textarea name="commentaire" class="form-control" rows="4"
                        placeholder="Décrivez votre expérience…" required
                        minlength="10"></textarea>
            </div>
            <button type="submit" class="btn-gold">
              <i class="bi bi-send me-2"></i>Publier l'avis
            </button>
          </form>
          <?php elseif ($deja_note): ?>
          <div class="flash-info mt-3">
            <i class="bi bi-info-circle me-2"></i>Vous avez déjà laissé un avis pour cet artisan.
          </div>
          <?php elseif (!session_is_logged()): ?>
          <div class="flash-info mt-3">
            <i class="bi bi-info-circle me-2"></i>
            <a href="<?= APP_URL ?>/index.php?page=login">Connectez-vous</a>
            pour laisser un avis.
          </div>
          <?php endif; ?>
        </div>

      </div><!-- /col-8 -->

      <!-- ===== COLONNE DROITE ===== -->
      <div class="col-lg-4">

        <!-- Carte contact -->
        <div class="form-card mb-4" id="contact">
          <h5 class="mb-3">
            <i class="bi bi-envelope me-2" style="color:var(--gold-dark)"></i>
            Contacter l'artisan
          </h5>

          <?php if (session_is_logged()): ?>
          <form method="POST" action="<?= APP_URL ?>/index.php?page=message-send">
            <?= csrf_field() ?>
            <input type="hidden" name="artisan_id" value="<?= $artisan['id'] ?>">
            <div class="mb-3">
              <label class="form-label">Votre message</label>
              <textarea name="contenu" class="form-control" rows="5"
                        placeholder="Bonjour, j'ai besoin de…" required
                        minlength="5"></textarea>
            </div>
            <button type="submit" class="btn-gold w-100">
              <i class="bi bi-send me-2"></i>Envoyer
            </button>
          </form>
          <?php else: ?>
          <p class="text-muted mb-3" style="font-size:.9rem">
            Connectez-vous pour envoyer un message à cet artisan.
          </p>
          <a href="<?= APP_URL ?>/index.php?page=login" class="btn-navy w-100">
            Se connecter
          </a>
          <a href="<?= APP_URL ?>/index.php?page=register"
             class="btn btn-light w-100 mt-2" style="border-radius:50px;font-size:.88rem">
            Créer un compte gratuit
          </a>
          <?php endif; ?>
        </div>

        <!-- Infos rapides -->
        <div class="form-card">
          <h5 class="mb-3">Informations</h5>
          <ul class="list-unstyled d-flex flex-column gap-3" style="font-size:.92rem">
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-tools" style="color:var(--gold-dark);width:20px"></i>
              <span><?= e($artisan['categorie']) ?></span>
            </li>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-geo-alt" style="color:var(--gold-dark);width:20px"></i>
              <span><?= e($artisan['ville']) ?></span>
            </li>
            <?php if ($artisan['telephone']): ?>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-telephone" style="color:var(--gold-dark);width:20px"></i>
              <span><?= e($artisan['telephone']) ?></span>
            </li>
            <?php endif; ?>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-calendar3" style="color:var(--gold-dark);width:20px"></i>
              <span>Membre depuis <?= format_date($artisan['created_at'], 'M Y') ?></span>
            </li>
            <li class="d-flex align-items-center gap-2">
              <i class="bi bi-grid" style="color:var(--gold-dark);width:20px"></i>
              <span><?= count($annonces) ?> annonce<?= count($annonces) > 1 ? 's' : '' ?></span>
            </li>
          </ul>
        </div>

      </div><!-- /col-4 -->
    </div><!-- /row -->
  </div>
</section>

<script>
// Étoiles interactives
document.querySelectorAll('.star-label').forEach((label, idx) => {
  label.addEventListener('mouseover', () => {
    document.querySelectorAll('.star-label').forEach((l, i) => {
      l.style.color = i <= idx ? 'var(--gold)' : '#D9D9D9';
    });
  });
  label.addEventListener('click', () => {
    label.querySelector('input').checked = true;
  });
});
document.getElementById('star-rating')?.addEventListener('mouseleave', () => {
  const checked = document.querySelector('#star-rating input:checked');
  document.querySelectorAll('.star-label').forEach((l, i) => {
    const val = checked ? parseInt(checked.value) : 0;
    l.style.color = i < val ? 'var(--gold)' : '#D9D9D9';
  });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
