<?php

$page_title = 'Publier une annonce';
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--navy);padding:2rem 0">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-2" style="color:rgba(255,255,255,.6);font-size:.85rem">
            <a href="<?= APP_URL ?>/index.php?page=artisan-dashboard" style="color:inherit">Tableau de bord</a>
            <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
            <span style="color:var(--gold)">Nouvelle annonce</span>
        </div>
        <h1 style="color:var(--white);font-size:1.8rem;margin:0">Publier une prestation</h1>
    </div>
</div>

<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="bg-white p-4 p-md-5 shadow-sm" style="border-radius:20px; border:1px solid #E0DED8">
                    
                    <form action="<?= APP_URL ?>/index.php?page=annonce-create" method="POST">
                        
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold text-navy">Titre de votre prestation <span class="text-danger">*</span></label>
                                <input type="text" name="titre" 
                                       class="form-control <?= isset($errors['titre']) ? 'is-invalid' : '' ?>" 
                                       placeholder="Ex: Installation complète de plomberie sanitaire" 
                                       value="<?= e($old['titre'] ?? '') ?>"
                                       style="padding:0.75rem; border-radius:10px">
                                <?php if(isset($errors['titre'])): ?>
                                    <div class="invalid-feedback"><?= $errors['titre'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-navy">Catégorie concernée <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" 
                                        style="padding:0.75rem; border-radius:10px">
                                    <option value="">Choisir la catégorie de ce service...</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= (isset($old['category_id']) && $old['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                            <?= e($cat['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(isset($errors['category_id'])): ?>
                                    <div class="invalid-feedback"><?= $errors['category_id'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy">Tarif minimum (FCFA)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-cream"><i class="bi bi-cash"></i></span>
                                    <input type="number" name="tarif_min" 
                                           class="form-control <?= isset($errors['tarif_min']) ? 'is-invalid' : '' ?>" 
                                           placeholder="Ex: 5000" 
                                           value="<?= e($old['tarif_min'] ?? '') ?>"
                                           style="padding:0.75rem; border-radius:0 10px 10px 0">
                                </div>
                                <?php if(isset($errors['tarif_min'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['tarif_min'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-navy">Tarif maximum (FCFA)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-cream"><i class="bi bi-cash-stack"></i></span>
                                    <input type="number" name="tarif_max" 
                                           class="form-control <?= isset($errors['tarif_max']) ? 'is-invalid' : '' ?>" 
                                           placeholder="Ex: 15000" 
                                           value="<?= e($old['tarif_max'] ?? '') ?>"
                                           style="padding:0.75rem; border-radius:0 10px 10px 0">
                                </div>
                                <?php if(isset($errors['tarif_max'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['tarif_max'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-navy">Description détaillée du service <span class="text-danger">*</span></label>
                                <textarea name="description" 
                                          class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                                          rows="8" 
                                          placeholder="Expliquez précisément ce que comprend votre prestation, vos délais, et vos conditions..."
                                          style="border-radius:10px"><?= e($old['description'] ?? '') ?></textarea>
                                <div class="form-text">Donnez un maximum de détails pour rassurer les clients (min. 30 caractères).</div>
                                <?php if(isset($errors['description'])): ?>
                                    <div class="invalid-feedback"><?= $errors['description'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 mt-4 pt-3 border-top">
                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <button type="submit" class="btn-gold px-5 py-3 flex-grow-1">
                                        <i class="bi bi-megaphone me-2"></i>Publier l'annonce
                                    </button>
                                    <a href="<?= APP_URL ?>/index.php?page=artisan-dashboard" 
                                       class="btn btn-light px-4 py-3" style="border-radius:50px">
                                        Annuler
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>

                </div><div class="mt-4 p-3 bg-white d-flex align-items-start gap-3 shadow-sm" style="border-radius:15px; border-left:4px solid var(--gold)">
                    <i class="bi bi-info-circle-fill text-gold" style="font-size:1.2rem"></i>
                    <p class="mb-0 small text-muted">
                        <strong>Conseil :</strong> Une annonce avec une description claire et des tarifs indicatifs reçoit en moyenne 3 fois plus de demandes de devis.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>