<?php

$page_title = 'Créer mon profil artisan';
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--navy);padding:2rem 0">
    <div class="container text-center">
        <h1 style="color:var(--white);font-size:2rem;margin-bottom:0.5rem">Complétez votre profil professionnel</h1>
        <p style="color:rgba(255,255,255,.7);font-size:1rem">Ces informations permettront aux clients de vous trouver et de vous contacter.</p>
    </div>
</div>

<section class="py-5 bg-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="bg-white p-4 p-md-5 shadow-sm" style="border-radius:20px; border:1px solid #E0DED8">
                    
                    <form action="<?= APP_URL ?>/index.php?page=artisan-create" method="POST" enctype="multipart/form-data">
                        
                        <div class="row g-4">
                            
                            <div class="col-12 text-center mb-3">
                                <div class="position-relative d-inline-block">
                                    <div style="width:120px; height:120px; border-radius:50%; background:var(--cream); display:flex; align-items:center; justify-content:center; border:2px dashed var(--muted); overflow:hidden">
                                        <i class="bi bi-person-plus" style="font-size:3rem; color:var(--muted)"></i>
                                    </div>
                                    <label for="photo" class="position-absolute bottom-0 end-0 bg-gold text-white rounded-circle d-flex align-items-center justify-content-center shadow" 
                                           style="width:35px; height:35px; cursor:pointer; border:2px solid white">
                                        <i class="bi bi-camera-fill"></i>
                                    </label>
                                    <input type="file" name="photo" id="photo" class="d-none" accept="image/*">
                                </div>
                                <div class="mt-2 fw-bold text-navy">Photo de profil</div>
                                <?php if(isset($errors['photo'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['photo'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Votre Spécialité <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" style="border-radius:10px; padding:0.6rem">
                                    <option value="">Sélectionnez un métier...</option>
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
                                <label class="form-label fw-bold">Ville d'exercice <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-cream border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                                    <input type="text" name="ville" class="form-control border-start-0 <?= isset($errors['ville']) ? 'is-invalid' : '' ?>" 
                                           placeholder="Ex: Douala, Yaoundé" value="<?= e($old['ville'] ?? '') ?>" style="border-radius:0 10px 10px 0; padding:0.6rem">
                                </div>
                                <?php if(isset($errors['ville'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['ville'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Numéro de téléphone WhatsApp / Appel</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-cream border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                                    <input type="text" name="telephone" class="form-control border-start-0" 
                                           placeholder="Ex: 699 00 00 00" value="<?= e($old['telephone'] ?? '') ?>" style="border-radius:0 10px 10px 0; padding:0.6rem">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Parlez-nous de vous (Bio) <span class="text-danger">*</span></label>
                                <textarea name="bio" class="form-control <?= isset($errors['bio']) ? 'is-invalid' : '' ?>" 
                                          rows="5" placeholder="Décrivez votre expérience, vos outils et vos services..." 
                                          style="border-radius:10px"><?= e($old['bio'] ?? '') ?></textarea>
                                <div class="form-text small">Minimum 20 caractères pour inspirer confiance aux clients.</div>
                                <?php if(isset($errors['bio'])): ?>
                                    <div class="invalid-feedback d-block"><?= $errors['bio'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12 mt-4 text-center">
                                <button type="submit" class="btn-gold w-100 py-3 shadow-sm" style="font-size:1.1rem">
                                    <i class="bi bi-check-circle me-2"></i>Finaliser mon profil artisan
                                </button>
                                <p class="text-muted small mt-3">En validant, vous acceptez nos conditions d'utilisation artisan.</p>
                            </div>

                        </div>
                    </form>

                </div></div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
