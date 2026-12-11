<?php /* ==== Page introuvable ==== */ ?>
<section class="introuvable">
  <div class="conteneur">
    <span class="introuvable-code" aria-hidden="true">404</span>
    <h1><?= te('Page introuvable') ?></h1>
    <p><?= te("Cette page n'existe pas ou a été déplacée.") ?></p>
    <div class="hero-boutons">
      <a class="bouton bouton-plein" href="<?= e(url('')) ?>"><?= te('Accueil') ?></a>
      <a class="bouton bouton-contour" href="<?= e(url('produits')) ?>"><?= te('Nos Produits') ?></a>
    </div>
  </div>
</section>
