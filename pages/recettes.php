<?php
/* ==== Page Recettes : bannière + filtres + grille ==== */
$FILTRES = [
    'gamme' => ['Huile', ['all' => 'Toutes les huiles', 'sun' => 'Sun Signature', 'grove' => 'Grove Signature', 'organic' => 'Organic Signature']],
    'categorie' => ['Catégorie', ['all' => 'Toutes les catégories', 'aperitif' => 'Apéritif', 'entree' => 'Entrée', 'salade' => 'Salade', 'plat' => 'Plat']],
    'temps' => ['Temps', ['all' => 'Peu importe', 'court' => 'Moins de 30 min', 'moyen' => '30 min à 1 h', 'long' => "Plus d'1 h"]],
    'niveau' => ['Niveau', ['all' => 'Tous les niveaux', 'facile' => 'Facile', 'intermediaire' => 'Intermédiaire']],
];
// Filtre de départ depuis l'adresse (ex : /recettes?gamme=sun depuis une fiche produit)
$depart = [];
foreach ($FILTRES as $cle => $f) {
    $v = isset($_GET[$cle]) && is_string($_GET[$cle]) ? $_GET[$cle] : 'all';
    $depart[$cle] = isset($f[1][$v]) ? $v : 'all';
}
?>
<section class="banniere">
  <img src="<?= e(base()) ?>assets/img/recettes-banniere.webp" alt="" width="1916" height="821" fetchpriority="high">
  <div class="banniere-voile"></div>
  <div class="banniere-texte conteneur">
    <span class="surtitre surtitre-clair apparait"><?= te('À table') ?></span>
    <h1 class="apparait apparait-2"><?= te('Nos Recettes') ?></h1>
    <p class="apparait apparait-3"><?= te("Des recettes méditerranéennes pensées pour chacune de nos trois huiles. Des gestes simples, des produits justes, et une huile qu'on sent vraiment.") ?></p>
  </div>
</section>

<section class="section">
  <div class="conteneur">
    <div class="filtres" id="filtres">
      <h2 class="filtres-titre"><?= icone('filtre', 'ico ico-petit') ?><?= te('Filtrer les recettes par :') ?></h2>
      <?php foreach ($FILTRES as $cle => $f): ?>
      <div class="filtre-groupe" role="group" aria-label="<?= te($f[0]) ?>" data-groupe="<?= $cle ?>">
        <span class="filtre-nom"><?= te($f[0]) ?></span>
        <?php foreach ($f[1] as $valeur => $libelle): ?>
        <button type="button" class="puce" data-valeur="<?= $valeur ?>" aria-pressed="<?= $depart[$cle] === $valeur ? 'true' : 'false' ?>"><?= $valeur === 'all' ? te('Tout') : te($libelle) ?></button>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
      <div class="filtres-bas">
        <p aria-live="polite"><strong id="recettes-nombre"><?= count($RECETTES) ?></strong> <?= te('recettes') ?></p>
        <button type="button" class="lien-bouton" id="filtres-reset" hidden><?= te('Tout effacer') ?></button>
      </div>
    </div>

    <div class="grille-3 grille-recettes" id="recettes-grille">
      <?php foreach ($RECETTES as $r) { carte_recette($r, true); } ?>
    </div>
    <p class="vide" id="recettes-vide" hidden><?= te('Aucune recette ne correspond à ces filtres.') ?></p>
  </div>
</section>
