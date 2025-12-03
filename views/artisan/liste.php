<?php
$filtres = $filtres ?? [
    'q' => '',
    'ville' => '',
    'category_id' => 0,
    'note_min' => 0
];
?>
<?php

$page_title = 'Trouver un artisan';
include __DIR__ . '/../../includes/header.php';
?>

<!-- Breadcrumb -->
<div style="background:var(--navy);padding:1.5rem 0">
  <div class="container">
    <div class="d-flex align-items-center gap-2" style="color:rgba(255,255,255,.6);font-size:.88rem">
      <a href="<?= APP_URL ?>/index.php?page=home" style="color:rgba(255,255,255,.6)">Accueil</a>
      <i class="bi bi-chevron-right" style="font-size:.75rem"></i>
      <span style="color:var(--gold)">Artisans</span>
    </div>
    <h1 style="color:var(--white);font-size:1.8rem;margin-top:.5rem;margin-bottom:0">
      Trouver un artisan
    </h1>
  </div>
</div>

<section class="py-5 bg-cream">
  <div class="container">
    <div class="row g-4">

      <!-- ===== SIDEBAR FILTRES ===== -->
      <div class="col-lg-3">
        <div class="filter-card">
          <h6><i class="bi bi-funnel me-2" style="color:var(--gold-dark)"></i>Filtrer</h6>

          <form method="GET" action="<?= APP_URL ?>/index.php" id="form-filter">
            <input type="hidden" name="page" value="artisans">

            <!-- Recherche texte -->
            <div class="mb-3">
              <label class="form-label">Recherche</label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--cream);border-right:0;border-color:#E0DED8">
                  <i class="bi bi-search" style="color:var(--muted)"></i>
                </span>
                <input type="text" name="q" class="form-control" style="border-left:0"
                       placeholder="Nom, spécialité…"
                       value="<?= e($filtres['q']) ?>">
              </div>
            </div>

            <!-- Ville -->
            <div class="mb-3">
              <label class="form-label">Ville</label>
              <input type="text" name="ville" class="form-control"
                     placeholder="Ex: Douala, Yaoundé…"
                     value="<?= e($filtres['ville']) ?>">
            </div>

            <!-- Catégorie -->
            <div class="mb-3">
              <label class="form-label">Catégorie</label>
              <select name="category" class="form-select">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"
                  <?= (int)$filtres['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                  <?= e($cat['nom']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Note minimale -->
            <div class="mb-4">
              <label class="form-label">
                Note minimale
                <span id="note-val" style="color:var(--gold-dark);font-weight:600">
                  <?= $filtres['note_min'] ?: '0' ?>/5
                </span>
              </label>
              <input type="range" name="note_min" class="form-range"
                     min="0" max="5" step="0.5"
                     value="<?= $filtres['note_min'] ?: 0 ?>"
                     oninput="document.getElementById('note-val').textContent=this.value+'/5'">
            </div>

            <button type="submit" class="btn-gold w-100">
              <i class="bi bi-search me-2"></i>Appliquer
            </button>
            <a href="<?= APP_URL ?>/index.php?page=artisans"
               class="btn btn-light w-100 mt-2" style="border-radius:50px;font-size:.88rem">
              <i class="bi bi-x-circle me-1"></i>Réinitialiser
            </a>
          </form>
        </div>
      </div>

      <!-- ===== RÉSULTATS ===== -->
      <div class="col-lg-9">

        <!-- Barre résultats -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <p class="mb-0" style="color:var(--muted);font-size:.92rem">
            <strong style="color:var(--navy)"><?= $total ?></strong>
            artisan<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?>
            <?php if ($filtres['ville'] || $filtres['q'] || $filtres['category_id']): ?>
              <span class="ms-2">
                <?php if ($filtres['q']): ?>
                  <span class="badge-categorie">« <?= e($filtres['q']) ?> »</span>
                <?php endif; ?>
                <?php if ($filtres['ville']): ?>
                  <span class="badge-categorie"><i class="bi bi-geo-alt"></i> <?= e($filtres['ville']) ?></span>
                <?php endif; ?>
              </span>
            <?php endif; ?>
          </p>
          <!-- Tri -->
          <select class="form-select form-select-sm" style="width:auto;border-radius:50px"
                  onchange="window.location=this.value">
            <option value="#">Trier par note</option>
          </select>
        </div>

        <!-- Grille artisans -->
        <?php if (empty($artisans)): ?>
          <div class="text-center py-5">
            <i class="bi bi-search" style="font-size:3rem;color:var(--muted)"></i>
            <h5 class="mt-3 text-navy">Aucun artisan trouvé</h5>
            <p class="text-muted">Essayez d'autres critères de recherche.</p>
            <a href="<?= APP_URL ?>/index.php?page=artisans" class="btn-gold mt-2">
              Voir tous les artisans
            </a>
          </div>
        <?php else: ?>
          <div class="row g-4" id="artisans-grid">
            <?php foreach ($artisans as $i => $a): ?>
            <div class="col-6 col-md-6 col-xl-4 fade-up" style="animation-delay:<?= $i * .05 ?>s">
              <a href="<?= APP_URL ?>/index.php?page=artisan-profil&id=<?= $a['id'] ?>"
                 class="text-decoration-none">
                <div class="artisan-card h-100">
                  <div class="artisan-card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                      <img src="<?= UPLOADS_URL ?>/<?= e($a['photo']) ?>"
                           class="artisan-card-img" alt="<?= e($a['nom']) ?>"
                           onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'">
                      <div>
                        <div class="artisan-card-name">
                          <?= e($a['prenom']) ?> <?= e($a['nom']) ?>
                        </div>
                        <div class="artisan-card-category"><?= e($a['categorie']) ?></div>
                      </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mb-2">
                      <span class="stars"><?= render_stars($a['note_moyenne']) ?></span>
                      <span style="font-size:.88rem;color:var(--navy);font-weight:600">
                        <?= number_format($a['note_moyenne'], 1) ?>
                      </span>
                      <span class="text-muted" style="font-size:.8rem">
                        (<?= $a['nb_avis'] ?> avis)
                      </span>
                    </div>

                    <div class="artisan-card-ville">
                      <i class="bi bi-geo-alt me-1" style="color:var(--gold-dark)"></i>
                      <?= e($a['ville']) ?>
                    </div>
                  </div>

                  <div style="padding:.85rem 1.3rem;border-top:1px solid var(--cream-dark);
                              background:var(--cream);display:flex;justify-content:space-between;align-items:center">
                    <span class="badge-categorie"><?= e($a['categorie']) ?></span>
                    <span style="color:var(--gold-dark);font-size:.82rem;font-weight:600">
                      Voir <i class="bi bi-arrow-right"></i>
                    </span>
                  </div>
                </div>
              </a>
            </div>
            <?php endforeach; ?>
          </div>

          <!-- Pagination -->
          <?php if ($nb_pages > 1): ?>
          <nav class="mt-5 d-flex justify-content-center">
            <ul class="pagination">
              <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?page=artisans&p=<?= $page - 1 ?>&<?= http_build_query(array_filter($filtres)) ?>">
                  <i class="bi bi-chevron-left"></i>
                </a>
              </li>
              <?php endif; ?>

              <?php for ($i = 1; $i <= $nb_pages; $i++): ?>
              <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=artisans&p=<?= $i ?>&<?= http_build_query(array_filter($filtres)) ?>">
                  <?= $i ?>
                </a>
              </li>
              <?php endfor; ?>

              <?php if ($page < $nb_pages): ?>
              <li class="page-item">
                <a class="page-link" href="?page=artisans&p=<?= $page + 1 ?>&<?= http_build_query(array_filter($filtres)) ?>">
                  <i class="bi bi-chevron-right"></i>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </nav>
          <?php endif; ?>

        <?php endif; ?>
      </div><!-- /col results -->
    </div><!-- /row -->
  </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
