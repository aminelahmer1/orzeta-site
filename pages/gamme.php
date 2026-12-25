<?php
/* ==== Page d'une gamme : Sun, Grove ou Organic ==== */
$g = $GAMMES[$PARAM];
$images = [];
foreach ($BOUTEILLES as $forme => $tailles) {
    foreach ($tailles as $taille => $libelle) { $images[$forme][$taille] = base() . image_bouteille($g['cle'], $forme, $taille); }
}
?>
<section class="fiche fiche-<?= e($g['cle']) ?> ton-<?= e($g['ton']) ?>" style="--fond:<?= e($g['fond']) ?>;--degrade:<?= e($g['degrade']) ?>;--accent:<?= e($g['accent']) ?>">
  <div class="fiche-mot" aria-hidden="true"><?= e($g['court']) ?></div>
  <div class="conteneur fiche-grille">
    <div class="fiche-visuel">
      <div class="fiche-bouteille">
        <img id="fiche-image" src="<?= e(base() . image_bouteille($g['cle'])) ?>" alt="<?= e($g['nom']) ?> — <?= te("Huile d'olive vierge extra tunisienne") ?>" width="225" height="900" fetchpriority="high">
      </div>
      <div class="choix-bouteille" id="choix-bouteille" data-images="<?= e(json_encode($images, JSON_UNESCAPED_SLASHES)) ?>">
        <p class="choix-titre"><?= te('Conditionnements disponibles') ?></p>
        <div class="choix-ligne" role="group" aria-label="<?= te('Bouteille') ?>">
          <?php foreach (array_keys($BOUTEILLES) as $i => $forme): ?>
          <button type="button" class="choix-forme" data-forme="<?= $forme ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= ucfirst($forme) ?></button>
          <?php endforeach; ?>
        </div>
        <div class="choix-ligne" role="group" aria-label="<?= te('Contenance') ?>">
          <?php foreach ($BOUTEILLES['marasca'] as $taille => $libelle): ?>
          <button type="button" class="choix-taille" data-taille="<?= $taille ?>" aria-pressed="<?= $taille === '1l' ? 'true' : 'false' ?>"><?= e($libelle) ?></button>
          <?php endforeach; ?>
        </div>
        <p class="choix-aide"><?= te('Choisissez une bouteille, puis une contenance.') ?></p>
      </div>
    </div>
    <div class="fiche-texte">
      <a class="fil" href="<?= e(url('produits')) ?>"><?= icone('retour', 'ico ico-petit ico-dir') ?><?= te('Nos Produits') ?></a>
      <span class="surtitre"><?= te($g['devise']) ?></span>
      <h1><?= e($g['nom']) ?><span class="sr-only"> — <?= te($g['seo_titre']) ?></span></h1>
      <p class="fiche-technique"><?= te($g['fiche']) ?></p>
      <p class="fiche-description"><?= te($g['description']) ?></p>
      <?php if ($g['details'] !== ''): ?><p class="fiche-details"><?= te($g['details']) ?></p><?php endif; ?>
      <dl class="fiche-chiffres">
        <div><dt><?= te('Acidité') ?></dt><dd><bdi dir="ltr"><?= e($g['acidite']) ?></bdi><small><?= te("Plus elle est basse, plus l'huile est fine.") ?></small></dd></div>
        <div><dt><?= te('Extraction à froid') ?></dt><dd><?= icone('check', 'ico') ?></dd></div>
        <?php if ($g['cle'] === 'organic'): ?><div><dt><?= te('Agriculture biologique') ?></dt><dd><?= icone('feuille', 'ico') ?><?= te('Certifiée') ?></dd></div><?php endif; ?>
      </dl>
      <div class="fiche-profil">
        <span><?= te('Profil aromatique') ?></span>
        <span class="fiche-profil-echelle"><small><?= te('Doux') ?></small><?= gouttes($g['intensite']) ?><small><?= te('Intense') ?></small></span>
      </div>
      <a class="bouton <?= $g['ton'] === 'clair' ? 'bouton-plein' : 'bouton-clair' ?>" href="<?= e(url('contact')) ?>?type=distributeur"><?= te('Contactez-nous') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="conteneur infos-grille">
    <div class="info revele">
      <?= icone('goutte', 'ico ico-grand') ?>
      <h2><?= te('En quelques mots') ?></h2>
      <p><?= te($g['description']) ?></p>
    </div>
    <div class="info revele">
      <?= icone('couverts', 'ico ico-grand') ?>
      <h2><?= te('Idéal avec') ?></h2>
      <p><?= te($g['ideal']) ?></p>
    </div>
    <div class="info revele">
      <?= icone('feuille', 'ico ico-grand') ?>
      <h2><?= te('Le caractère') ?></h2>
      <p><?= te($g['caractere']) ?></p>
    </div>
  </div>
  <div class="conteneur">
    <blockquote class="citation revele"><?= te($g['citation']) ?></blockquote>
    <details class="nutrition revele">
      <summary><?= te('Déclaration nutritionnelle') ?> <?= icone('chevron', 'ico ico-petit') ?></summary>
      <p class="nutrition-pour"><?= te('Pour 100 mL') ?></p>
      <dl>
        <?php foreach ($NUTRITION as $ligne): ?>
        <div><dt><?= te($ligne[0]) ?></dt><dd><?= e($ligne[1]) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </details>
  </div>
</section>

<section class="section section-creme">
  <div class="conteneur">
    <div class="titre-ligne">
      <?php titre_section('La cuisine Orzeta', 'Nos recettes avec cette huile'); ?>
      <a class="bouton bouton-contour" href="<?= e(url('recettes')) ?>?gamme=<?= e($g['cle']) ?>"><?= te('Voir toutes les recettes') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
    </div>
    <div class="grille-3 revele-groupe">
      <?php foreach ($g['recettes'] as $id) { carte_recette($RECETTES_PAR_ID[$id]); } ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="conteneur">
    <?php titre_section('', 'Produits associés', '', 'centre'); ?>
    <div class="grille-2 revele-groupe">
      <?php foreach ($GAMMES as $autre) { if ($autre['cle'] !== $g['cle']) { carte_gamme($autre); } } ?>
    </div>
  </div>
</section>
<?php
/* Données structurées (Google) : la fiche produit et le fil d'Ariane */
$contenances = [];
foreach ($BOUTEILLES as $tailles) { foreach ($tailles as $libelle) { $contenances[$libelle] = true; } }
?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Product',
            '@id' => url_absolue($g['cle']) . '#produit',
            'name' => 'Orzeta ' . $g['nom'],
            'description' => t($g['seo_desc']),
            'url' => url_absolue($g['cle']),
            'image' => url_absolue(image_bouteille($g['cle']), 'fr'),
            'brand' => ['@type' => 'Brand', 'name' => 'Orzeta'],
            'manufacturer' => ['@id' => 'https://orzeta.com/#organisation'],
            'category' => t("Huile d'olive vierge extra"),
            'countryOfOrigin' => ['@type' => 'Country', 'name' => t('Tunisie')],
            'additionalProperty' => [
                ['@type' => 'PropertyValue', 'name' => t('Acidité'), 'value' => $g['acidite']],
                ['@type' => 'PropertyValue', 'name' => t('Contenance'), 'value' => implode(' · ', array_keys($contenances))],
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => t('Accueil'), 'item' => url_absolue('')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => t('Nos Produits'), 'item' => url_absolue('produits')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $g['nom']],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
