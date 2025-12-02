<?php
$page_title = 'Accueil';
$page_desc  = 'Trouvez des artisans qualifiés près de chez vous — plombiers, électriciens, maçons et plus.';
include __DIR__ . '/../includes/header.php';
$categories   = category_find_active();
$top_artisans = artisan_find_top(6);
?>


     <!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Texte gauche -->
      <div class="col-lg-6">
        <span class="section-label" style="color:var(--gold)">La plateforme #1 au Cameroun</span>
        <h1 class="hero-title fade-up">
          Trouvez l'artisan<br>
          qu'il vous <span class="accent">faut</span>,<br>
          près de chez vous
        </h1>
        <p class="hero-subtitle mt-3 mb-4 fade-up fade-up-1">
          Plombiers, électriciens, maçons, menuisiers — des centaines
          d'artisans vérifiés à votre service dans tout le Cameroun.
        </p>

        <!-- Barre de recherche -->
        <form class="hero-search-box fade-up fade-up-2"
              action="<?= APP_URL ?>/index.php" method="GET">
          <input type="hidden" name="page" value="artisans">
          <i class="bi bi-search text-muted"></i>
          <input type="text" name="q"
                 placeholder="Ex : plombier, électricien, Douala…"
                 value="<?= e($_GET['q'] ?? '') ?>">
          <button type="submit" class="btn-search">Rechercher</button>
        </form>

        <!-- Stats -->
        <div class="hero-stats fade-up fade-up-3">
          <div class="hero-stat">
            <strong><?= user_count('artisan') ?>+</strong>
            <span>Artisans</span>
          </div>
          <div class="hero-stat">
            <strong><?= (int)db_scalar("SELECT COUNT(*) FROM annonces WHERE statut='active'") ?>+</strong>
            <span>Annonces</span>
          </div>
          <div class="hero-stat">
            <strong><?= user_count('client') ?>+</strong>
            <span>Clients satisfaits</span>
          </div>
        </div>
      </div>

      <!-- Illustration droite -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-center fade-up fade-up-2">
        <div style="width:420px;height:380px;background:rgba(255,255,255,.06);border-radius:24px;
                    border:1px solid rgba(255,255,255,.1);display:flex;flex-wrap:wrap;gap:12px;
                    padding:20px;align-content:flex-start">
          <?php
          $icons = ['bi-wrench','bi-lightning-charge','bi-bricks','bi-hammer',
                    'bi-house-gear','bi-tree','bi-thermometer-half','bi-key'];
          $labels = ['Plomberie','Électricité','Maçonnerie','Menuiserie',
                     'Rénovation','Jardinage','Climatisation','Serrurerie'];
          foreach ($icons as $i => $icon): ?>
          <div style="flex:0 0 calc(25% - 9px);background:rgba(255,255,255,.08);
                      border-radius:12px;padding:16px 8px;text-align:center;
                      border:1px solid rgba(255,255,255,.1)">
            <i class="bi <?= $icon ?>" style="font-size:1.5rem;color:var(--gold)"></i>
            <div style="color:rgba(255,255,255,.7);font-size:.72rem;margin-top:6px">
              <?= $labels[$i] ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!--CATÉGORIES  -->
<section class="py-5 bg-cream">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Nos services</span>
      <h2 class="section-title">Trouvez par catégorie</h2>
      <div class="divider-gold mx-auto"></div>
    </div>

    <div class="row g-3">
      <?php foreach ($categories as $i => $cat): ?>
      <div class="col-6 col-md-4 col-lg-3 fade-up" style="animation-delay:<?= $i * .05 ?>s">
        <a href="<?= APP_URL ?>/index.php?page=artisans&category=<?= $cat['id'] ?>"
           class="text-decoration-none">
          <div class="category-card">
            <span class="category-icon"><?= $cat['icone'] ? '<i class="bi ' . e($cat['icone']) . '"></i>' : '🔧' ?></span>
            <h6><?= e($cat['nom']) ?></h6>
            <small><?= $cat['nb_artisans'] ?> artisan<?= $cat['nb_artisans'] > 1 ? 's' : '' ?></small>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================================================
     ARTISANS VEDETTES
============================================================ -->
<section class="py-5" style="background:var(--white)">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-5">
      <div>
        <span class="section-label">Les meilleurs</span>
        <h2 class="section-title mb-0">Artisans recommandés</h2>
        <div class="divider-gold mt-2"></div>
      </div>
      <a href="<?= APP_URL ?>/index.php?page=artisans" class="btn-outline-gold d-none d-md-inline-block">
        Voir tous <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>

    <div class="row g-4">
      <?php foreach ($top_artisans as $i => $a): ?>
      <div class="col-6 col-md-6 col-lg-4 fade-up" style="animation-delay:<?= $i * .08 ?>s">
        <a href="<?= APP_URL ?>/index.php?page=artisan-profil&id=<?= $a['id'] ?>"
           class="text-decoration-none">
          <div class="artisan-card">
            <div class="artisan-card-body">
              <div class="d-flex align-items-center gap-3 mb-3">
                <img src="<?= UPLOADS_URL ?>/<?= e($a['photo']) ?>"
                     class="artisan-card-img"
                     alt="<?= e($a['nom']) ?>"
                     onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'">
                <div>
                  <div class="artisan-card-name"><?= e($a['prenom']) ?> <?= e($a['nom']) ?></div>
                  <div class="artisan-card-category"><?= e($a['categorie']) ?></div>
                </div>
              </div>

              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="stars"><?= render_stars($a['note_moyenne']) ?></span>
                <span class="fw-600" style="font-size:.9rem;color:var(--navy)"><?= number_format($a['note_moyenne'], 1) ?></span>
                <span class="text-muted" style="font-size:.82rem">(<?= $a['nb_avis'] ?> avis)</span>
              </div>

              <div class="artisan-card-ville">
                <i class="bi bi-geo-alt me-1" style="color:var(--gold-dark)"></i>
                <?= e($a['ville']) ?>
              </div>
            </div>

            <div style="padding:.9rem 1.4rem;border-top:1px solid var(--cream-dark);
                        background:var(--cream);display:flex;justify-content:space-between;align-items:center">
              <span class="badge-categorie"><?= e($a['categorie']) ?></span>
              <span style="color:var(--gold-dark);font-size:.85rem;font-weight:600">
                Voir le profil <i class="bi bi-arrow-right"></i>
              </span>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4 d-md-none">
      <a href="<?= APP_URL ?>/index.php?page=artisans" class="btn-navy">
        Voir tous les artisans
      </a>
    </div>
  </div>
</section>

<!-- ============================================================
     CTA DOUBLE
============================================================ -->
<section class="py-5 bg-cream">
  <div class="container">
    <div class="row g-4">

      <!-- CTA Client -->
      <div class="col-md-6">
        <div style="background:var(--navy);border-radius:20px;padding:2.5rem;
                    position:relative;overflow:hidden;min-height:220px">
          <div style="position:absolute;right:-20px;bottom:-20px;
                      width:140px;height:140px;background:rgba(230,168,23,.1);
                      border-radius:50%"></div>
          <span class="section-label">Vous cherchez un artisan ?</span>
          <h3 style="color:var(--white);font-size:1.6rem;margin-bottom:1rem">
            Décrivez votre besoin,<br>obtenez des devis
          </h3>
          <a href="<?= APP_URL ?>/index.php?page=artisans" class="btn-gold">
            Trouver un artisan <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      </div>

      <!-- CTA Artisan -->
      <div class="col-md-6">
        <div style="background:var(--gold);border-radius:20px;padding:2.5rem;
                    position:relative;overflow:hidden;min-height:220px">
          <div style="position:absolute;right:-20px;bottom:-20px;
                      width:140px;height:140px;background:rgba(11,29,58,.08);
                      border-radius:50%"></div>
          <span class="section-label" style="color:var(--navy)">Vous êtes artisan ?</span>
          <h3 style="color:var(--navy);font-size:1.6rem;margin-bottom:1rem">
            Développez votre<br>clientèle en ligne
          </h3>
          <a href="<?= APP_URL ?>/index.php?page=register" class="btn-navy">
            Créer mon profil <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
