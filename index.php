<?php
/* ==== Orzeta — point d'entrée unique du site ====
   Chaque adresse (/produits, /sun, /recettes/daurade, /en/contact…) arrive ici grâce au
   fichier .htaccess, puis la bonne page de pages/ est affichée dans le gabarit commun.
   admin.php et carte.php sont des fichiers à part et ne passent pas par ici.

   Test en local sans Apache : php -S localhost:8000 index.php  puis http://localhost:8000/ */

// Serveur PHP intégré (php -S) : laisser passer les vrais fichiers (images, css, admin.php, carte.php…)
if (PHP_SAPI === 'cli-server') {
    $fichier = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($fichier !== __FILE__ && is_file($fichier)) { return false; }
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}

// 1) .env + formulaire de contact (même code et même base de messages qu'avant)
require __DIR__ . '/inc/contact.php';
// 2) catalogue, langues, adresses
require __DIR__ . '/inc/app.php';

// Anciennes adresses (?p=sun, ?p=recettes&r=daurade) : redirection définitive vers les nouvelles
if (isset($_GET['p']) && is_string($_GET['p'])) {
    $ancienne = $_GET['p'];
    $cible = '';
    if (isset($GAMMES[$ancienne]) || in_array($ancienne, ['produits', 'recettes', 'histoire', 'contact'], true)) { $cible = $ancienne; }
    if ($ancienne === 'recettes' && isset($_GET['r']) && is_string($_GET['r']) && isset($RECETTES_PAR_ID[$_GET['r']])) { $cible = 'recettes/' . $_GET['r']; }
    header('Location: ' . base() . $cible, true, 301);
    exit;
}

// Chemin demandé, relatif au dossier du site
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$chemin = rawurldecode($chemin);
if (strpos($chemin, base()) === 0) { $chemin = substr($chemin, strlen(base())); }
// Sans réécriture d'adresse (ex : WAMP sans mod_rewrite) : index.php/produits fonctionne aussi
if (strpos($chemin, 'index.php/') === 0) { $chemin = substr($chemin, strlen('index.php/')); }

list($lang, $PAGE, $PARAM) = router($chemin);
charger_langue($lang);
if ($PAGE === '404') { http_response_code(404); }

list($SEO_TITRE, $SEO_DESC) = seo_page($PAGE, $PARAM);
$CHEMIN_PAGE = chemin_page($PAGE, $PARAM);

require __DIR__ . '/inc/gabarit.php';
require __DIR__ . '/inc/partiels.php';
gabarit_debut();
require __DIR__ . '/pages/' . $PAGE . '.php';
gabarit_fin();
