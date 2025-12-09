<?php

$page_title = 'Page introuvable';
include __DIR__ . '/../../includes/header.php';
?>
<section class="py-5 bg-cream" style="min-height:70vh;display:flex;align-items:center">
  <div class="container text-center">
    <div style="font-family:'Playfair Display',serif;font-size:8rem;color:var(--cream-dark);line-height:1">
      404
    </div>
    <h2 class="mt-0 mb-3">Page introuvable</h2>
    <p class="text-muted mb-4">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <a href="<?= APP_URL ?>/index.php?page=home" class="btn-gold">
      <i class="bi bi-house me-2"></i>Retour à l'accueil
    </a>
  </div>
</section>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
