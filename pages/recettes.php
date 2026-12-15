<?php
/* ==== Page Recettes : bannière + filtres + grille ==== */
$FILTRES = [
    'gamme' => ['Huile', 'goutte', ['all' => 'Toutes les huiles', 'sun' => 'Sun Signature', 'grove' => 'Grove Signature', 'organic' => 'Organic Signature']],
    'categorie' => ['Catégorie', 'couverts', ['all' => 'Toutes les catégories', 'aperitif' => 'Apéritif', 'entree' => 'Entrée', 'salade' => 'Salade', 'plat' => 'Plat']],
    'temps' => ['Temps', 'horloge', ['all' => 'Peu importe', 'court' => 'Moins de 30 min', 'moyen' => '30 min à 1 h', 'long' => "Plus d'1 h"]],
    'niveau' => ['Niveau', 'niveau', ['all' => 'Tous les niveaux', 'facile' => 'Facile', 'intermediaire' => 'Intermédiaire']],
];
// Filtre de départ depuis l'adresse (ex : /recettes?gamme=sun depuis une fiche produit)
$depart = [];
foreach ($FILTRES as $cle => $f) {
    $v = isset($_GET[$cle]) && is_string($_GET[$cle]) ? $_GET[$cle] : 'all';
    $depart[$cle] = isset($f[2][$v]) ? $v : 'all';
}
?>
<section class="banniere">
  <img src="<?= e(base()) ?>assets/img/recettes-banniere.webp" alt="<?= te("Recettes méditerranéennes à l'huile d'olive : bruschetta, caprese et houmous") ?>" width="1916" height="821" fetchpriority="high">
  <div class="banniere-voile"></div>
  <div class="banniere-texte conteneur">
    <span class="surtitre surtitre-clair apparait"><?= te('À table') ?></span>
    <h1 class="apparait apparait-2"><?= te('Nos Recettes') ?><span class="sr-only"> <?= te("— recettes tunisiennes et méditerranéennes à l'huile d'olive") ?></span></h1>
    <p class="apparait apparait-3"><?= te("Des recettes méditerranéennes pensées pour chacune de nos trois huiles. Des gestes simples, des produits justes, et une huile qu'on sent vraiment.") ?></p>
  </div>
</section>

<section class="section section-recettes">
  <div class="conteneur">
    <div class="filtres" id="filtres">
      <div class="filtres-barre">
        <h2 class="filtres-titre"><?= icone('filtre', 'ico') ?><span class="sr-only"><?= te('Filtrer les recettes par :') ?></span></h2>
        <?php foreach ($FILTRES as $cle => $f): $choix = $depart[$cle]; ?>
        <div class="filtre<?= $choix !== 'all' ? ' actif' : '' ?>" data-groupe="<?= $cle ?>">
          <button type="button" class="filtre-bouton" aria-expanded="false" aria-controls="panneau-<?= $cle ?>">
            <span class="filtre-ico"><?= icone($f[1]) ?></span>
            <span class="filtre-nom"><?= te($f[0]) ?></span>
            <span class="filtre-valeur"><?= te($f[2][$choix]) ?></span>
            <?= icone('chevron', 'ico ico-petit filtre-chevron') ?>
          </button>
          <div class="filtre-panneau" id="panneau-<?= $cle ?>" role="group" aria-label="<?= te($f[0]) ?>">
            <?php foreach ($f[2] as $valeur => $libelle): ?>
            <button type="button" class="filtre-option" data-valeur="<?= $valeur ?>" data-libelle="<?= te($libelle) ?>" aria-pressed="<?= $choix === $valeur ? 'true' : 'false' ?>">
              <span class="filtre-option-nom"><?php if ($cle === 'gamme' && $valeur !== 'all'): ?><span class="pastille pastille-<?= $valeur ?>"></span><?php endif; ?><?= te($libelle) ?></span>
              <span class="filtre-compte"></span>
            </button>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
        <p class="filtres-nombre" aria-live="polite"><strong id="recettes-nombre"><?= count($RECETTES) ?></strong> <span><?= te('recettes') ?></span></p>
      </div>
      <div class="filtres-resume">
        <div class="filtres-actifs" id="filtres-actifs"></div>
        <button type="button" class="lien-bouton" id="filtres-reset" hidden><?= te('Tout effacer') ?></button>
      </div>
    </div>

    <div class="bento" id="recettes-grille">
      <?php foreach ($RECETTES as $r) { tuile_recette($r, false, true); } ?>
    </div>
    <p class="vide" id="recettes-vide" hidden><?= te('Aucune recette ne correspond à ces filtres.') ?></p>
  </div>
</section>
