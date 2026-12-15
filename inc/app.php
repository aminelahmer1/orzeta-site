<?php
/* ==== Orzeta — noyau du site : langues, adresses (URL), traductions, outils ====
   Langues : français (par défaut, sans préfixe), anglais (/en/...), arabe (/ar/...).
   Les traductions sont dans inc/lang/en.json et inc/lang/ar.json :
   la clé est le texte français, la valeur sa traduction. Un texte absent reste en français. */

define('ORZETA_RACINE', dirname(__DIR__));

/* ---- Données du catalogue ---- */
require __DIR__ . '/donnees/gammes.php';
$RECETTES = json_decode(file_get_contents(__DIR__ . '/donnees/recettes.json'), true);
$RECETTES_PAR_ID = [];
foreach ($RECETTES as $r) { $RECETTES_PAR_ID[$r['id']] = $r; }

/* ---- Langue courante + traductions ---- */
$LANGUES = ['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'];
$LANGUE = 'fr';
$DICO = [];

function charger_langue($lang) {
    global $LANGUE, $DICO;
    $LANGUE = $lang;
    $DICO = [];
    if ($lang !== 'fr') {
        $f = __DIR__ . '/lang/' . $lang . '.json';
        if (is_readable($f)) { $DICO = json_decode(file_get_contents($f), true) ?: []; }
    }
}

/** Traduit un texte français dans la langue de la page. */
function t($fr) {
    global $DICO;
    return isset($DICO[$fr]) ? $DICO[$fr] : $fr;
}
/** Échappe pour le HTML. */
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
/** Traduit puis échappe (le cas le plus courant dans les gabarits). */
function te($fr) { return e(t($fr)); }

/* ---- Adresses ---- */
/** Dossier du site vu depuis le navigateur ("/" en ligne, "/orzeta2/" sous WAMP par exemple). */
function base() {
    static $b = null;
    if ($b === null) {
        $b = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $b = rtrim($b, '/') . '/';
    }
    return $b;
}
/** Lien vers une page dans la langue courante (ou celle demandée). */
function url($chemin = '', $lang = null) {
    global $LANGUE;
    $lang = $lang ?: $LANGUE;
    $prefixe = $lang === 'fr' ? '' : $lang . '/';
    return base() . $prefixe . ltrim($chemin, '/');
}
/** Lien vers un fichier statique, avec numéro de version pour vider le cache du navigateur. */
function asset($chemin) {
    $f = ORZETA_RACINE . '/' . $chemin;
    $v = is_file($f) ? '?v=' . substr((string) filemtime($f), -6) : '';
    return base() . $chemin . $v;
}
/** Adresse complète (pour le référencement et les réseaux sociaux). */
function url_absolue($chemin = '', $lang = null) {
    $site = rtrim(orzeta_env('SITE_URL') ?: 'https://orzeta.com', '/');
    $prefixe = ($lang ?: $GLOBALS['LANGUE']) === 'fr' ? '' : ($lang ?: $GLOBALS['LANGUE']) . '/';
    return $site . '/' . $prefixe . ltrim($chemin, '/');
}

/* ---- Icônes (SVG en ligne, plus léger qu'une police d'icônes) ---- */
function icone($nom, $classe = 'ico') {
    static $I = [
        'fleche'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'retour'    => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'fermer'    => '<path d="M6 6l12 12M18 6L6 18"/>',
        'horloge'   => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'personnes' => '<circle cx="9" cy="8.5" r="3.2"/><path d="M3.5 19c.6-3.2 2.8-5 5.5-5s4.9 1.8 5.5 5"/><circle cx="17" cy="9.5" r="2.5"/><path d="M16 14.2c2.4.1 4 1.7 4.5 4.3"/>',
        'feu'       => '<path d="M12 3c1 3.5 5 5.5 5 10a5 5 0 0 1-10 0c0-2.2 1-3.6 2-4.6.3 1.6 1.2 2.6 2.2 2.6C11 8.5 11 6 12 3z"/>',
        'niveau'    => '<path d="M5 19v-4M10 19v-8M15 19v-11M20 19V5"/>',
        'goutte'    => '<path d="M12 3s6 7 6 11a6 6 0 0 1-12 0c0-4 6-11 6-11z"/>',
        'couverts'  => '<path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10M17 3c-2 1-3 3.5-3 6.5V13h3v8"/>',
        'idee'      => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>',
        'tel'       => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/>',
        'lieu'      => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'whatsapp'  => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20z"/><path d="M9 9.5c.3 2 2.5 4.2 4.5 4.6l1.2-1.2 1.8.8c-.2 1.3-1.3 2-2.5 1.9-3.3-.4-6.2-3.3-6.5-6.6-.1-1.2.6-2.3 1.9-2.5l.8 1.8L9 9.5z"/>',
        'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/>',
        'chevron'   => '<path d="M6 9l6 6 6-6"/>',
        'envoyer'   => '<path d="M4 12l16-8-6 16-2.5-6.5L4 12z"/>',
        'check'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'feuille'   => '<path d="M5 19c0-8 5-14 15-15-1 10-7 15-15 15z"/><path d="M5 19c3-4 6-7 10-9"/>',
        'filtre'    => '<path d="M4 6h16M7 12h10M10 18h4"/>',
        'coeur'     => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
        'bouclier'  => '<path d="M12 3l7 3v5c0 4.6-3 8.3-7 10-4-1.7-7-5.4-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        'soleil'    => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/>',
        'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="4"/><path d="M8 10.5V16M8 7.6v.1M11.5 16v-5.5M11.5 13c0-1.6 1-2.6 2.3-2.6s2.2.9 2.2 2.6V16"/>',
        'x'         => '<path d="M4.5 4h4l11 16h-4z"/><path d="M19.5 4l-6.3 7.2M4.5 20l6.3-7.2"/>',
        'facebook'  => '<path d="M14 21v-7.5h2.6l.4-3H14V8.8c0-.9.3-1.5 1.5-1.5H17V4.6c-.3 0-1.2-.1-2.2-.1-2.2 0-3.8 1.3-3.8 3.8v2.2H8.5v3H11V21"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><path d="M17 7v.1"/>',
        'zoom'      => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5M11 8.5v5M8.5 11h5"/>',
    ];
    if (!isset($I[$nom])) { return ''; }
    return '<svg class="' . e($classe) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $I[$nom] . '</svg>';
}

/** Réseaux sociaux : [icône, nom, lien]. */
function reseaux() {
    return [
        ['instagram', 'Instagram', 'https://www.instagram.com/orzeta_official/'],
        ['facebook', 'Facebook', 'https://www.facebook.com/profile.php?id=61592980053686'],
        ['linkedin', 'LinkedIn', 'https://www.linkedin.com/company/orzeta'],
        ['x', 'X (Twitter)', 'https://x.com/Orzeta__'],
    ];
}

/* ---- Routage : quelle page afficher pour une adresse ---- */
/** Renvoie [langue, page, paramètre] à partir du chemin demandé. */
function router($chemin) {
    global $GAMMES, $RECETTES_PAR_ID;
    $morceaux = array_values(array_filter(explode('/', trim($chemin, '/')), 'strlen'));
    $lang = 'fr';
    if ($morceaux && in_array($morceaux[0], ['en', 'ar'], true)) { $lang = array_shift($morceaux); }
    $p = $morceaux[0] ?? '';
    $q = $morceaux[1] ?? '';
    if (count($morceaux) > 2) { return [$lang, '404', null]; }
    if ($p === '' || $p === 'index.php') { return [$lang, 'accueil', null]; }
    if (in_array($p, ['produits', 'histoire', 'contact', 'faq'], true) && $q === '') { return [$lang, $p, null]; }
    if (isset($GAMMES[$p]) && $q === '') { return [$lang, 'gamme', $p]; }
    if ($p === 'recettes' && $q === '') { return [$lang, 'recettes', null]; }
    if ($p === 'recettes' && isset($RECETTES_PAR_ID[$q])) { return [$lang, 'recette', $q]; }
    return [$lang, '404', null];
}

/** Chemin (sans langue) de la page courante, pour le sélecteur de langue et les balises hreflang. */
function chemin_page($page, $param) {
    switch ($page) {
        case 'accueil': return '';
        case 'gamme': return $param;
        case 'recette': return 'recettes/' . $param;
        case '404': return '';
        default: return $page;
    }
}

/* ---- Référencement : titre et description de chaque page ---- */
function seo_page($page, $param) {
    global $GAMMES, $RECETTES_PAR_ID;
    $D = [
        'accueil'  => ["Huile d'olive vierge extra tunisienne | Orzeta", "Orzeta, huile d'olive vierge extra de Tunisie, extraite à froid. Trois huiles tunisiennes — Sun, Grove et Organic bio — pour la cuisine, les salades et la dégustation."],
        'produits' => ["Huiles d'olive vierge extra tunisiennes : Sun, Grove, Organic | Orzeta", "Comparez nos trois huiles d'olive vierge extra tunisiennes : Sun, Grove et Organic bio. Extraction à froid, acidité de 0,3 à 0,8 %, du 250 mL au 1 L."],
        'recettes' => ["Recettes tunisiennes et méditerranéennes à l'huile d'olive | Orzeta", "Slata tounsia, daurade à la sfaxienne, houmous… Recettes tunisiennes et méditerranéennes à l'huile d'olive vierge extra Orzeta, expliquées pas à pas."],
        'histoire' => ["Histoire de l'huile d'olive tunisienne, de Carthage à Orzeta", "De Carthage aux oliveraies de Sfax : l'histoire de l'huile d'olive tunisienne, ses variétés Chemlali et Chetoui, et le savoir-faire qui a donné naissance à Orzeta."],
        'contact'  => ["Contact et distribution — Orzeta, huile d'olive tunisienne", "Contactez Orzeta : questions sur nos huiles d'olive tunisiennes, distribution, export, restaurants, hôtels et épiceries fines."],
        'faq'      => ["Questions fréquentes sur l'huile d'olive tunisienne | Orzeta", "Origine, acidité, extraction à froid, cuisson, conservation, formats : toutes les réponses sur les huiles d'olive vierge extra tunisiennes Orzeta."],
        '404'      => ["Page introuvable — Orzeta", "Cette page n'existe pas ou a été déplacée."],
    ];
    if ($page === 'gamme') {
        $g = $GAMMES[$param];
        return [$g['nom'] . ' — ' . t($g['seo_titre']) . ' | Orzeta', t($g['seo_desc'])];
    }
    if ($page === 'recette') {
        $r = $RECETTES_PAR_ID[$param];
        return [t($r['titre']) . ' — ' . t("Recette à l'huile d'olive") . ' | Orzeta', t($r['resume'])];
    }
    return [t($D[$page][0]), t($D[$page][1])];
}
