<?php

$page_title = 'Toutes les annonces';
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--navy);padding:1.5rem 0">
  <div class="container">
    <h1 style="color:var(--white);font-size:1.8rem;margin:0">Prestations de services</h1>
  </div>
</div>

<section class="py-5 bg-cream">
  <div class="container">
    <div class="row g-4">
      
      <div class="col-lg-3">
        <div class="bg-white p-4 shadow-sm" style="border-radius:15px">
          <form method="GET" action="<?= APP_URL ?>/index.php">
            <input type="hidden" name="page" value="annonces">
            
            <div class="mb-3">
              <label class="form-label small fw-bold">Recherche</label>
              <input type="text" name="q" class="form-control" placeholder="Plomberie..." value="<?= e($_GET['q'] ?? '') ?>">
            </div>

            <div class="mb-4">
              <label class="form-label small fw-bold">Catégorie</label>
              <select name="category" class="form-select">
                <option value="">Toutes</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= $cat['id'] ?>" <?= (int)($_GET['category'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['nom']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <button type="submit" class="btn-gold w-100">Filtrer</button>
          </form>
        </div>
      </div>

      <div class="col-lg-9">
        <?php if (empty($annonces)): ?>
          <div class="text-center py-5 bg-white shadow-sm" style="border-radius:15px;">
            <i class="bi bi-megaphone" style="font-size:3rem;color:var(--muted)"></i>
            <h5 class="mt-3">Aucune annonce trouvée</h5>
          </div>
        <?php else: ?>
          <div class="row g-4">
            <?php foreach ($annonces as $annonce): ?>
            <div class="col-6 col-md-6">
              <div class="card h-100 shadow-sm border-0" style="border-radius:15px; overflow:hidden">
                <div class="card-body p-4">
                  
                  <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-light text-navy border"><?= e($annonce['categorie']) ?></span>
                    <span class="text-gold fw-bold">
                      <?= $annonce['tarif_min'] ? number_format($annonce['tarif_min'], 0, '.', ' ') . ' FCFA' : 'Sur devis' ?>
                    </span>
                  </div>

                  <h5 class="card-title text-navy fw-bold"><?= e($annonce['titre']) ?></h5>
                  
                  <p class="card-text text-muted small mb-4">
                    <?= substr(e($annonce['description']), 0, 100) ?>...
                  </p>

                  <div class="d-flex align-items-center gap-2 pt-3 border-top">
                    <img src="<?= UPLOADS_URL ?>/<?= e($annonce['photo'] ?? 'default.png') ?>" 
                         class="rounded-circle shadow-sm" style="width:35px; height:35px; object-fit:cover"
                         onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'">
                    <div class="small">
                      <span class="text-muted">Par</span> 
                      <span class="fw-bold text-navy">
                        <?= e($annonce['prenom']) ?> <?= e($annonce['nom']) ?>
                      </span>
                      <div class="text-warning" style="font-size: 0.75rem;">
                        <i class="bi bi-star-fill"></i> <?= number_format($annonce['note_moyenne'], 1) ?>
                        <span class="text-muted text-decoration-none ms-1">• <?= e($annonce['ville']) ?></span>
                      </div>
                    </div>
                  </div>

                </div>
                <div class="card-footer bg-white border-0 pb-4 px-4">
                  <a href="<?= APP_URL ?>/index.php?page=annonce-detail&id=<?= $annonce['id'] ?>" 
                     class="btn btn-outline-navy w-100 rounded-pill">
                    Voir la prestation
                  </a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>