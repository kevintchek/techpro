<?php

$page_title = 'Modifier mon profil';
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--navy);padding:1.5rem 0">
  <div class="container">
    <div class="d-flex align-items-center gap-2" style="color:rgba(255,255,255,.6);font-size:.88rem">
      <a href="<?= APP_URL ?>/index.php?page=artisan-dashboard" style="color:rgba(255,255,255,.6)">Tableau de bord</a>
      <i class="bi bi-chevron-right" style="font-size:.75rem"></i>
      <span style="color:var(--gold)">Paramètres du profil</span>
    </div>
    <h1 style="color:var(--white);font-size:1.8rem;margin-top:.5rem;margin-bottom:0">
      Modifier mon profil
    </h1>
  </div>
</div>

<section class="py-5 bg-cream">
  <div class="container">
    <div class="row g-4">

      <div class="col-lg-3">
        <div class="filter-card">
          <h6 class="mb-4"><i class="bi bi-person-gear me-2" style="color:var(--gold-dark)"></i>Mon Compte</h6>
          
          <div class="list-group list-group-flush shadow-sm" style="border-radius:15px; overflow:hidden;">
            <a href="<?= APP_URL ?>/index.php?page=artisan-dashboard" class="list-group-item list-group-item-action py-3">
              <i class="bi bi-grid-1x2 me-2"></i> Tableau de bord
            </a>
            <a href="#" class="list-group-item list-group-item-action py-3 active" style="background:var(--gold); border-color:var(--gold)">
              <i class="bi bi-pencil-square me-2"></i> Modifier Profil
            </a>
            <a href="<?= APP_URL ?>/index.php?page=artisan-annonces" class="list-group-item list-group-item-action py-3">
              <i class="bi bi-card-list me-2"></i> Mes Annonces
            </a>
          </div>

          <div class="mt-4 p-3 bg-white" style="border-radius:15px; border:1px solid #E0DED8">
            <p class="small text-muted mb-2">Besoin d'aide ?</p>
            <a href="mailto:support@artisan.com" class="text-navy fw-bold text-decoration-none small">
              <i class="bi bi-envelope me-1"></i> Contacter le support
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-9">
        <div class="bg-white p-4 p-md-5 shadow-sm" style="border-radius:20px; border:1px solid #E0DED8">
          
          <form action="<?= APP_URL ?>/index.php?page=artisan-edit" method="POST" enctype="multipart/form-data">
            
            <div class="row g-4">
              <div class="col-12 text-center mb-4">
                <div class="position-relative d-inline-block">
                  <img src="<?= UPLOADS_URL ?>/<?= e($artisan['photo']) ?>" 
                       class="rounded-circle shadow-sm" 
                       style="width:120px; height:120px; object-fit:cover; border:4px solid var(--cream)"
                       onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'">
                  <label for="photo" class="position-absolute bottom-0 end-0 bg-gold text-white rounded-circle d-flex align-items-center justify-content-center shadow" 
                         style="width:35px; height:35px; cursor:pointer; border:2px solid white">
                    <i class="bi bi-camera-fill"></i>
                  </label>
                  <input type="file" name="photo" id="photo" class="d-none" accept="image/*">
                </div>
                <div class="mt-2 text-muted small">Cliquez sur l'icône pour changer la photo</div>
                <?php if(isset($errors['photo'])): ?>
                  <div class="text-danger small mt-1"><?= $errors['photo'] ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold">Ville d'exercice</label>
                <div class="input-group">
                  <span class="input-group-text bg-cream border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                  <input type="text" name="ville" class="form-control border-start-0 <?= isset($errors['ville']) ? 'is-invalid' : '' ?>" 
                         placeholder="Ex: Douala" value="<?= e($artisan['ville']) ?>">
                </div>
                <?php if(isset($errors['ville'])): ?>
                  <div class="text-danger small mt-1"><?= $errors['ville'] ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-bold">Numéro de téléphone</label>
                <div class="input-group">
                  <span class="input-group-text bg-cream border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                  <input type="text" name="telephone" class="form-control border-start-0" 
                         placeholder="Ex: 690..." value="<?= e($artisan['telephone']) ?>">
                </div>
              </div>

              <div class="col-12">
                <label class="form-label fw-bold">Votre spécialité principale</label>
                <select name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                  <option value="">Choisir une catégorie...</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (int)$artisan['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                      <?= e($cat['nom']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php if(isset($errors['category_id'])): ?>
                  <div class="text-danger small mt-1"><?= $errors['category_id'] ?></div>
                <?php endif; ?>
              </div>

              <div class="col-12">
                <label class="form-label fw-bold">Présentation / Biographie</label>
                <textarea name="bio" class="form-control <?= isset($errors['bio']) ? 'is-invalid' : '' ?>" 
                          rows="6" placeholder="Décrivez votre savoir-faire, votre expérience..."><?= e($artisan['bio']) ?></textarea>
                <div class="form-text">Minimum 20 caractères. Décrivez précisément vos services.</div>
                <?php if(isset($errors['bio'])): ?>
                  <div class="text-danger small mt-1"><?= $errors['bio'] ?></div>
                <?php endif; ?>
              </div>

              <div class="col-12 mt-4 pt-3 border-top">
                <div class="d-flex gap-3">
                  <button type="submit" class="btn-gold px-5">
                    <i class="bi bi-check-lg me-2"></i>Enregistrer les modifications
                  </button>
                  <a href="<?= APP_URL ?>/index.php?page=artisan-dashboard" class="btn btn-light px-4" style="border-radius:50px">
                    Annuler
                  </a>
                </div>
              </div>

            </div>
          </form>

        </div>
      </div></div></div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>