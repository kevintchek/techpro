<?php

$page_title = e($annonce['titre']);
include __DIR__ . '/../../includes/header.php';
?>

<div style="background:var(--navy);padding:2rem 0">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-3" style="color:rgba(255,255,255,.6);font-size:.85rem">
            <a href="<?= APP_URL ?>/index.php?page=annonces" style="color:inherit">Annonces</a>
            <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
            <span style="color:var(--gold)"><?= e($annonce['categorie']) ?></span>
        </div>
        <h1 style="color:var(--white);font-size:2rem;margin:0"><?= e($annonce['titre']) ?></h1>
    </div>
</div>

<section class="py-5 bg-cream">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 p-md-5 mb-4" style="border-radius:20px">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="badge bg-cream text-gold-dark px-3 py-2 border border-gold" style="border-radius:10px">
                            <i class="bi bi-tag-fill me-1"></i> <?= e($annonce['categorie']) ?>
                        </span>
                        <span class="text-muted small">
                            Publiée le <?= date('d/m/Y', strtotime($annonce['created_at'])) ?>
                        </span>
                    </div>

                    <h3 class="text-navy fw-bold mb-4">Description du service</h3>
                    <div class="text-secondary" style="line-height:1.8; white-space: pre-line;">
                        <?= e($annonce['description']) ?>
                    </div>

                    <hr class="my-5" style="opacity:0.1">

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-cream" style="border-radius:15px; border-left:4px solid var(--gold)">
                                <span class="d-block text-muted small">Tarif indicatif</span>
                                <span class="h4 fw-bold text-navy mb-0">
                                    <?php if($annonce['tarif_min']): ?>
                                        <?= number_format($annonce['tarif_min'], 0, '.', ' ') ?> 
                                        <?= $annonce['tarif_max'] ? ' - ' . number_format($annonce['tarif_max'], 0, '.', ' ') : '' ?> 
                                        <small>FCFA</small>
                                    <?php else: ?>
                                        Sur devis
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-cream" style="border-radius:15px; border-left:4px solid var(--navy)">
                                <span class="d-block text-muted small">Zone d'intervention</span>
                                <span class="h4 fw-bold text-navy mb-0">
                                    <i class="bi bi-geo-alt me-1"></i> <?= e($annonce['ville']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($similaires)): ?>
                <h4 class="text-navy fw-bold mb-4 mt-5">Services similaires</h4>
                <div class="row g-3">
                    <?php foreach ($similaires as $s): if($s['id'] == $annonce['id']) continue; ?>
                    <div class="col-md-6">
                        <a href="<?= APP_URL ?>/index.php?page=annonce-detail&id=<?= $s['id'] ?>" class="text-decoration-none">
                            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:15px">
                                <h6 class="text-navy fw-bold mb-1"><?= e($s['titre']) ?></h6>
                                <p class="text-muted small mb-0"><?= number_format($s['tarif_min'], 0, '.', ' ') ?> FCFA</p>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="sticky-top" style="top:2rem">
                    <div class="card border-0 shadow-sm text-center p-4" style="border-radius:20px">
                        <img src="<?= UPLOADS_URL ?>/<?= e($annonce['photo'] ?? 'default.png') ?>" 
                             class="rounded-circle mx-auto mb-3 shadow-sm" 
                             style="width:100px; height:100px; object-fit:cover"
                             onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'">
                        
                        <h4 class="text-navy fw-bold mb-1"><?= e($annonce['prenom']) ?> <?= e($annonce['nom']) ?></h4>
                        <div class="mb-3">
                            <span class="text-warning"><i class="bi bi-star-fill"></i> <?= number_format($annonce['note_moyenne'], 1) ?></span>
                            <span class="text-muted small ms-1">Artisan vérifié</span>
                        </div>

                        <p class="text-muted small mb-4"><?= e($annonce['bio'] ?? 'Cet artisan n\'a pas encore de biographie.') ?></p>

                        <div class="d-grid gap-2">
                            <a href="mailto:<?= e($annonce['email']) ?>" class="btn-gold py-3">
                                <i class="bi bi-envelope me-2"></i>Contacter l'artisan
                            </a>
                            <a href="<?= APP_URL ?>/index.php?page=artisan-profil&id=<?= $annonce['artisan_id'] ?>" class="btn btn-outline-navy py-3 rounded-pill">
                                Voir le profil complet
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-white" style="border-radius:15px; border:1px dashed #ced4da">
                        <h6 class="small fw-bold text-navy"><i class="bi bi-shield-check me-2"></i>Conseils de sécurité</h6>
                        <ul class="text-muted small mb-0 ps-3">
                            <li>Ne payez jamais la totalité d'avance.</li>
                            <li>Demandez toujours un devis écrit.</li>
                            <li>Rencontrez l'artisan dans un lieu public si possible.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>