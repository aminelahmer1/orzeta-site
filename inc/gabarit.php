<?php
/* ==== Orzeta — gabarit commun : <head>, menu, pied de page ==== */

function gabarit_debut() {
    global $LANGUE, $LANGUES, $PAGE, $PARAM, $SEO_TITRE, $SEO_DESC, $CHEMIN_PAGE, $GAMMES;
    $dir = $LANGUE === 'ar' ? 'rtl' : 'ltr';
    $ogLocale = ['fr' => 'fr_FR', 'en' => 'en_US', 'ar' => 'ar_TN'][$LANGUE];
    $ogImage = url_absolue('assets/img/la-gamme.webp', 'fr');
    if ($PAGE === 'recette') { $ogImage = url_absolue($GLOBALS['RECETTES_PAR_ID'][$PARAM]['image'], 'fr'); }
    $theme = $PAGE === 'gamme' ? $GAMMES[$PARAM]['fond'] : '#F6EEE2';
    $navActive = in_array($PAGE, ['gamme'], true) ? 'produits' : ($PAGE === 'recette' ? 'recettes' : $PAGE);
    // En-tête transparent posé sur la photo / la couleur du haut de page :
    // "blanc" = texte clair sur fond foncé, "encre" = texte foncé sur fond clair, "plein" = barre crème classique.
    if (in_array($PAGE, ['accueil', 'produits', 'recettes', 'histoire'], true)) { $modeEntete = 'blanc'; }
    elseif ($PAGE === 'gamme') { $modeEntete = $GAMMES[$PARAM]['ton'] === 'clair' ? 'encre' : 'blanc'; }
    else { $modeEntete = 'plein'; }
?><!DOCTYPE html>
<html lang="<?= e($LANGUE) ?>" dir="<?= $dir ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js');</script>
<title><?= e($SEO_TITRE) ?></title>
<meta name="description" content="<?= e($SEO_DESC) ?>">
<meta name="theme-color" content="<?= e($theme) ?>">
<?php if ($PAGE === '404'): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= e(url_absolue($CHEMIN_PAGE)) ?>">
<?php foreach (array_keys($LANGUES) as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= e(url_absolue($CHEMIN_PAGE, $l)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(url_absolue($CHEMIN_PAGE, 'fr')) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="Orzeta">
<meta property="og:title" content="<?= e($SEO_TITRE) ?>">
<meta property="og:description" content="<?= e($SEO_DESC) ?>">
<meta property="og:url" content="<?= e(url_absolue($CHEMIN_PAGE)) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="<?= $ogLocale ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" href="<?= e(base()) ?>assets/images/logo-orzeta.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Literata:ital,opsz,wght@0,7..72,400..700;1,7..72,400..700&amp;family=Nunito+Sans:opsz,wght@6..12,400..800<?= $LANGUE === 'ar' ? '&amp;family=Amiri:wght@400;700&amp;family=Noto+Sans+Arabic:wght@400..700' : '' ?>&amp;display=swap">
<link rel="stylesheet" href="<?= e(asset('assets/css/site.css')) ?>">
<?php if (in_array($PAGE, ['accueil', 'produits'], true)): ?>
<link rel="stylesheet" href="<?= e(asset('assets/css/gammes-slider.css')) ?>">
<?php endif; ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => 'https://orzeta.com/#organisation',
            'name' => 'Orzeta',
            'url' => 'https://orzeta.com/',
            'logo' => 'https://orzeta.com/assets/images/logo-orzeta.png',
            'description' => "Marque tunisienne d'huiles d'olive vierge extra : Sun, Grove et Organic.",
            'email' => 'contact@orzeta.com',
            'telephone' => '+216 92 300 800',
            'sameAs' => array_column(reseaux(), 2),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Zen Building, Rue du Lac Tchad, Les Berges du Lac I',
                'postalCode' => '1053',
                'addressLocality' => 'Tunis',
                'addressCountry' => 'TN',
            ],
        ],
        ['@type' => 'WebSite', '@id' => 'https://orzeta.com/#site', 'url' => 'https://orzeta.com/', 'name' => 'Orzeta', 'inLanguage' => ['fr', 'en', 'ar']],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="page-<?= e($PAGE) ?>" data-entete="<?= $modeEntete ?>">
<a class="lien-evitement" href="#contenu"><?= te('Aller au contenu principal') ?></a>

<header class="entete" id="entete">
  <div class="entete-int">
    <a class="logo" href="<?= e(url('')) ?>" aria-label="Orzeta — <?= te('Accueil') ?>">
      <img src="<?= e(base()) ?>assets/images/logo-orzeta-orange.png" alt="Orzeta" width="480" height="370">
    </a>
    <nav class="nav" aria-label="<?= te('Menu principal') ?>">
      <a href="<?= e(url('produits')) ?>"<?= $navActive === 'produits' ? ' aria-current="page"' : '' ?>><?= te('Nos Produits') ?></a>
      <a href="<?= e(url('recettes')) ?>"<?= $navActive === 'recettes' ? ' aria-current="page"' : '' ?>><?= te('Nos Recettes') ?></a>
      <a href="<?= e(url('histoire')) ?>"<?= $navActive === 'histoire' ? ' aria-current="page"' : '' ?>><?= te('Notre Histoire') ?></a>
    </nav>
    <div class="entete-actions">
      <div class="langues" id="langues">
        <button class="langues-bouton" type="button" aria-haspopup="true" aria-expanded="false" id="langues-bouton">
          <?= icone('globe') ?><span><?= e($LANGUES[$LANGUE]) ?></span><?= icone('chevron', 'ico ico-petit') ?>
        </button>
        <ul class="langues-liste" role="list">
          <?php foreach ($LANGUES as $code => $nom): ?>
          <li><a href="<?= e(url($CHEMIN_PAGE, $code)) ?>" hreflang="<?= $code ?>" lang="<?= $code ?>"<?= $code === $LANGUE ? ' aria-current="true"' : '' ?>><?= e($nom) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <a class="bouton bouton-plein bouton-petit" href="<?= e(url('contact')) ?>"><?= te('Contact') ?></a>
      <button class="menu-bouton" type="button" id="menu-bouton" aria-controls="menu-mobile" aria-expanded="false" aria-label="<?= te('Menu') ?>"><?= icone('menu', 'ico ico-menu') ?><?= icone('fermer', 'ico ico-fermer') ?></button>
    </div>
  </div>
</header>

<div class="menu-mobile" id="menu-mobile" hidden>
  <nav aria-label="<?= te('Menu principal') ?>">
    <a href="<?= e(url('')) ?>"><?= te('Accueil') ?></a>
    <a href="<?= e(url('produits')) ?>"><?= te('Nos Produits') ?></a>
    <?php foreach ($GAMMES as $g): ?>
    <a class="menu-mobile-sous" href="<?= e(url($g['cle'])) ?>"><span class="pastille pastille-<?= $g['cle'] ?>"></span><?= e($g['nom']) ?></a>
    <?php endforeach; ?>
    <a href="<?= e(url('recettes')) ?>"><?= te('Nos Recettes') ?></a>
    <a href="<?= e(url('histoire')) ?>"><?= te('Notre Histoire') ?></a>
    <a href="<?= e(url('faq')) ?>"><?= te('Questions fréquentes') ?></a>
    <a href="<?= e(url('contact')) ?>"><?= te('Contact') ?></a>
  </nav>
  <div class="menu-mobile-langues">
    <?php foreach ($LANGUES as $code => $nom): ?>
    <a href="<?= e(url($CHEMIN_PAGE, $code)) ?>" lang="<?= $code ?>"<?= $code === $LANGUE ? ' aria-current="true"' : '' ?>><?= e($nom) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<main id="contenu">
<?php
}

function gabarit_fin() {
    global $LANGUE, $PAGE, $GAMMES;
?>
</main>

<footer class="pied">
  <div class="pied-haut conteneur">
    <div class="pied-marque">
      <img src="<?= e(base()) ?>assets/images/logo-orzeta-orange.png" alt="Orzeta" width="128" height="64" loading="lazy">
      <p class="pied-devise"><?= te("La nature l'a perfectionnée. Nous l'avons mise en bouteille.") ?></p>
      <p class="pied-petit"><?= te('Née en Tunisie · Faite pour le monde') ?></p>
      <ul class="pied-reseaux">
        <?php foreach (reseaux() as $r): ?>
        <li><a href="<?= e($r[2]) ?>" target="_blank" rel="noopener" aria-label="<?= e($r[1]) ?>" title="<?= e($r[1]) ?>"><?= icone($r[0]) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="pied-col">
      <h2><?= te('Nos Produits') ?></h2>
      <?php foreach ($GAMMES as $g): ?>
      <a href="<?= e(url($g['cle'])) ?>"><?= e($g['nom']) ?></a>
      <?php endforeach; ?>
    </div>
    <div class="pied-col">
      <h2><?= te('Découvrir') ?></h2>
      <a href="<?= e(url('recettes')) ?>"><?= te('Nos Recettes') ?></a>
      <a href="<?= e(url('histoire')) ?>"><?= te('Notre Histoire') ?></a>
      <a href="<?= e(url('faq')) ?>"><?= te('Questions fréquentes') ?></a>
      <a href="<?= e(url('contact')) ?>"><?= te('Devenir partenaire') ?></a>
    </div>
    <div class="pied-col">
      <h2><?= te('Contact') ?></h2>
      <a href="mailto:contact@orzeta.com"><?= icone('mail', 'ico ico-petit') ?>contact@orzeta.com</a>
      <a href="tel:+21692300800" dir="ltr"><?= icone('tel', 'ico ico-petit') ?>+216 92 300 800</a>
      <a href="https://wa.me/21692300800" rel="noopener" target="_blank"><?= icone('whatsapp', 'ico ico-petit') ?>WhatsApp</a>
    </div>
  </div>
  <div class="pied-bas conteneur">
    <p>© <?= date('Y') ?> Orzeta. <?= te('Tous droits réservés.') ?></p>
  </div>
</footer>

<script src="<?= e(asset('assets/js/site.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/animations.js')) ?>" defer></script>
<?php if (in_array($PAGE, ['accueil', 'produits'], true)): ?>
<script src="<?= e(asset('assets/js/gammes-slider.js')) ?>" defer></script>
<?php endif; ?>
<?php if ($PAGE === 'produits'): ?>
<script src="<?= e(asset('assets/js/quiz.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
<?php
}
