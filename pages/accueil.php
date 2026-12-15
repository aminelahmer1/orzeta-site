<?php /* ==== Page d'accueil ==== */ ?>

<section class="hero">
  <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?= e(base()) ?>assets/img/hero-poster.webp" aria-hidden="true"
    data-mobile="<?= e(base()) ?>assets/videos/orzeta-video-mobile-720p.mp4" data-web="<?= e(base()) ?>assets/videos/orzeta-video-web-1080p.mp4"></video>
  <div class="hero-voile"></div>
  <div class="hero-contenu conteneur">
    <span class="surtitre surtitre-clair apparait"><?= te("Huile d'olive vierge extra · Tunisie") ?></span>
    <h1 class="apparait apparait-2"><span class="sr-only"><?= te("Orzeta, huile d'olive vierge extra tunisienne :") ?> </span><?= te('Née sous le soleil') ?><br><em><?= te('méditerranéen.') ?></em></h1>
    <p class="apparait apparait-3"><?= te("ORZETA naît en Tunisie, là où le soleil, la terre et des générations d'oléiculteurs façonnent des huiles au caractère méditerranéen singulier.") ?></p>
    <div class="hero-boutons apparait apparait-4">
      <a class="bouton bouton-orange" href="<?= e(url('produits')) ?>"><?= te('Découvrir notre gamme') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
      <a class="bouton bouton-contour-clair" href="<?= e(url('histoire')) ?>"><?= te('Notre Histoire') ?></a>
    </div>
  </div>
  <a class="hero-defiler" href="#manifeste" aria-label="<?= te('Découvrir') ?>"><span></span></a>
</section>

<?php bandeau_defilant('orange', -2, 'var(--vert)'); ?>

<section class="manifeste" id="manifeste">
  <img class="flotte-deco deco-feuille" src="<?= e(base()) ?>assets/images/gammes/feuille.svg" alt="" data-vitesse="0.18" aria-hidden="true">
  <img class="flotte-deco deco-olive" src="<?= e(base()) ?>assets/images/gammes/olive-verte.svg" alt="" data-vitesse="-0.12" aria-hidden="true">
  <img class="flotte-deco deco-olive-floue" src="<?= e(base()) ?>assets/images/gammes/olive-noire.svg" alt="" data-vitesse="0.3" aria-hidden="true">
  <div class="conteneur manifeste-grille">
    <div class="manifeste-titre revele">
      <span class="surtitre surtitre-orange"><?= te("L'Histoire Orzeta") ?></span>
      <p class="manifeste-devise">
        <span><?= te('Authentique par son origine.') ?></span>
        <span><?= te('Précise par son art.') ?></span>
        <span><?= te('Distinctive par sa nature.') ?></span>
      </p>
    </div>
    <div class="manifeste-texte revele">
      <p><?= te('ORZETA est née en Tunisie, là où le soleil, la terre et des générations d’oléiculteurs façonnent des huiles au caractère méditerranéen singulier.') ?></p>
      <p><?= te('Portée par un savoir-faire oléicole tunisien, la marque conjugue authenticité, exigence et innovation. Chaque huile est élaborée avec une attention particulière portée à la qualité et à la constance.') ?></p>
      <p><?= te('ORZETA transforme ainsi l’héritage tunisien en une expérience contemporaine.') ?></p>
      <a class="lien-fleche lien-fleche-clair" href="<?= e(url('histoire')) ?>"><?= te('Notre Histoire') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
    </div>
  </div>
</section>

<?php slider_gammes(); ?>


<section class="section">
  <div class="conteneur">
    <div class="titre-ligne">
      <?php titre_section('La cuisine Orzeta', 'Sublimez chaque plat', 'Des recettes méditerranéennes pour tirer le meilleur de chaque huile. Des gestes simples, des produits justes.'); ?>
      <a class="bouton bouton-contour" href="<?= e(url('recettes')) ?>"><?= te('Voir toutes les recettes') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
    </div>
    <div class="mosaique revele-groupe">
      <?php tuile_recette($RECETTES_PAR_ID['daurade'], true); ?>
      <?php tuile_recette($RECETTES_PAR_ID['poulpe']); ?>
      <?php tuile_recette($RECETTES_PAR_ID['caprese']); ?>
    </div>
  </div>
</section>

<section class="partenaires">
  <div class="partenaires-image">
    <img src="<?= e(base()) ?>assets/img/partenaires.webp" alt="<?= te("Chef versant de l'huile d'olive Orzeta sur une assiette") ?>" width="1600" height="901" loading="lazy" decoding="async">
  </div>
  <div class="partenaires-texte">
    <span class="surtitre surtitre-orange"><?= te('Professionnels') ?></span>
    <h2><?= te('Devenir partenaire') ?><br><em><?= te('Grandissons ensemble.') ?></em></h2>
    <p><?= te('Distributeurs, restaurateurs, épiceries fines : faites entrer une huile d’olive vierge extra tunisienne d’exception dans votre offre.') ?></p>
    <ol class="atouts">
      <li><span>01</span><div><h3><?= te('Qualité constante') ?></h3><p><?= te('Extraction à froid et acidité maîtrisée selon la gamme.') ?></p></div></li>
      <li><span>02</span><div><h3><?= te('Trois gammes') ?></h3><p><?= te('3 huiles · 2 bouteilles (Marasca et Dorica) · de 250 mL à 1 L.') ?></p></div></li>
      <li><span>03</span><div><h3><?= te('Un savoir-faire tunisien') ?></h3><p><?= te('Une expertise oléicole ancrée en Tunisie.') ?></p></div></li>
      <li><span>04</span><div><h3><?= te('Accompagnement dédié') ?></h3><p><?= te('Échantillons, fiches techniques et supports de présentation.') ?></p></div></li>
    </ol>
    <p class="partenaires-cibles"><?= te('Distributeurs · Restaurants & hôtels · Épiceries fines · Cadeaux d’entreprise') ?></p>
    <a class="bouton bouton-orange" href="<?= e(url('contact')) ?>?type=distributeur"><?= te('Devenir partenaire') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
  </div>
</section>

<section class="signature">
  <img class="signature-image" src="<?= e(base()) ?>assets/img/histoire-ouverture.webp" alt="<?= te('Olivier au coucher du soleil dans une oliveraie tunisienne') ?>" width="1920" height="1280" loading="lazy" decoding="async">
  <div class="signature-voile"></div>
  <div class="signature-texte conteneur revele">
    <span class="surtitre surtitre-clair"><?= te('La Signature Orzeta') ?></span>
    <p class="signature-citation"><?= te("La nature l'a perfectionnée.") ?><br><em><?= te("Nous l'avons mise en bouteille.") ?></em></p>
    <p class="signature-petit"><?= te('Née en Tunisie. Faite pour le monde.') ?></p>
  </div>
</section>
