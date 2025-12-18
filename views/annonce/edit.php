<?php

$page_title = "Modifier l'annonce";
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--navy);padding:1.5rem 0">
  <div class="container">
    <h1 style="color:var(--white);font-size:1.8rem;margin:0">Modifier votre prestation</h1>
    <p class="text-white-50 mb-0">Mettez à jour les informations de votre service</p>
  </div>
</div>

<section class="py-5 bg-cream">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius:20px">
          
          <form action="" method="POST">
            
            <div class="mb-4">
              <label class="form-label fw-bold">Titre de l'annonce</label>
              <input type="text" name="titre" 
                     class="form-control <?= isset($errors['titre']) ? 'is-invalid' : '' ?>" 
                     placeholder="Ex: Réparation de fuites et plomberie générale"
                     value="<?= e($annonce['titre']) ?>">
              <?php if(isset($errors['titre'])): ?>
                <div class="invalid-feedback"><?= $errors['titre'] ?></div>
              <?php endif; ?>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label class="form-label fw-bold">Catégorie</label>
                <select name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (int)$annonce['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                      <?= e($cat['nom']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php if(isset($errors['category_id'])): ?>
                  <div class="invalid-feedback"><?= $errors['category_id'] ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-3 mb-4">
                <label class="form-label fw-bold">Prix min (FCFA)</label>
                <input type="number" name="tarif_min" class="form-control" 
                       value="<?= e($annonce['tarif_min']) ?>">
              </div>
              <div class="col-md-3 mb-4">
                <label class="form-label fw-bold">Prix max (FCFA)</label>
                <input type="number" name="tarif_max" class="form-control" 
                       value="<?= e($annonce['tarif_max']) ?>">
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-bold">Description détaillée</label>
              <textarea name="description" rows="8" 
                        class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                        placeholder="Décrivez précisément votre service..."><?= e($annonce['description']) ?></textarea>
              <div class="form-text text-end small">Minimum 30 caractères</div>
              <?php if(isset($errors['description'])): ?>
                <div class="invalid-feedback"><?= $errors['description'] ?></div>
              <?php endif; ?>
            </div>

            <div class="d-flex gap-3 mt-4">
              <button type="submit" class="btn-gold px-5 py-2">
                Enregistrer les modifications
              </button>
              <a href="<?= APP_URL ?>/index.php?page=artisan-dashboard" class="btn btn-light px-4 py-2" style="border-radius:50px">
                Annuler
              </a>
            </div>

          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>