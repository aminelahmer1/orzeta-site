<?php
/* ==== Orzeta — blocs réutilisés sur plusieurs pages ==== */

/** En-tête de section : petit surtitre + grand titre + texte facultatif. */
function titre_section($surtitre, $titre, $texte = '', $classe = '') {
    echo '<div class="titre-section ' . e($classe) . '">';
    if ($surtitre !== '') { echo '<span class="surtitre">' . te($surtitre) . '</span>'; }
    echo '<h2>' . te($titre) . '</h2>';
    if ($texte !== '') { echo '<p>' . te($texte) . '</p>'; }
    echo '</div>';
}

/** Slider Sun / Grove / Organic (modèle « Smoothie Slider »). */
function slider_gammes($niveauTitre = 'h2') {
    global $GAMMES;
    $liens = [];
    foreach ($GAMMES as $cle => $g) { $liens[$cle] = url($cle); }
?>
<section class="gs" id="gammes-slider" aria-roledescription="carrousel" aria-label="<?= te("Nos huiles d'olive") ?>"
  data-images="<?= e(base()) ?>assets/images/gammes/" data-liens="<?= e(json_encode($liens, JSON_UNESCAPED_SLASHES)) ?>">
  <<?= $niveauTitre ?> class="sr-only"><?= te('Une origine. Trois expressions.') ?></<?= $niveauTitre ?>>
  <div class="gs-stage" id="gs-stage"></div>
  <div class="gs-ui">
    <div class="gs-haut gs-monte">
      <span class="gs-surtitre"><?= te('La Collection') ?></span>
      <nav class="gs-onglets" aria-label="<?= te('Nos gammes') ?>">
        <button class="gs-onglet" type="button" data-i="0">Sun</button>
        <button class="gs-onglet" type="button" data-i="1">Grove</button>
        <button class="gs-onglet" type="button" data-i="2">Organic</button>
        <span class="gs-trait" id="gs-trait" aria-hidden="true"></span>
      </nav>
    </div>
    <button class="gs-fleche prec gs-monte" id="gs-prec" type="button" aria-label="<?= te('Gamme précédente') ?>"><svg viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 14H4 M12 6l-8 8 8 8"/></svg></button>
    <div class="gs-bas gs-monte">
      <p class="gs-devise"><?php foreach ($GAMMES as $cle => $g): ?><span data-gamme="<?= $cle ?>"<?= $cle === 'sun' ? ' class="active"' : '' ?>><?= te($g['devise']) ?></span><?php endforeach; ?></p>
      <a class="gs-cta" id="gs-cta" href="<?= e(url('sun')) ?>" data-gamme="sun"><span><?= te('Découvrir') ?></span><svg viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14h20 M16 6l8 8-8 8"/></svg></a>
    </div>
    <button class="gs-fleche suiv gs-monte" id="gs-suiv" type="button" aria-label="<?= te('Gamme suivante') ?>"><svg viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14h20 M16 6l8 8-8 8"/></svg></button>
    <p class="sr-only" id="gs-direct" aria-live="polite">Sun Signature</p>
  </div>
</section>
<?php
}

/** Carte d'une gamme (bouteille sur fond coloré). */
function carte_gamme($g, $titre = 'h3') {
?>
<a class="carte-gamme carte-<?= e($g['cle']) ?>" href="<?= e(url($g['cle'])) ?>">
  <div class="carte-gamme-visuel">
    <img src="<?= e(base() . image_bouteille($g['cle'])) ?>" alt="<?= e($g['nom']) ?> — <?= te("Huile d'olive vierge extra tunisienne") ?>" width="190" height="760" loading="lazy" decoding="async">
  </div>
  <div class="carte-gamme-texte">
    <span class="surtitre"><?= te($g['devise']) ?></span>
    <<?= $titre ?>><?= e($g['nom']) ?></<?= $titre ?>>
    <p><?= te($g['description']) ?></p>
    <span class="carte-meta"><?= te('Acidité') ?> <bdi dir="ltr"><?= e($g['acidite']) ?></bdi> · <bdi dir="ltr">250 ml – 1 L</bdi></span>
    <span class="lien-fleche"><?= te('Découvrir') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></span>
  </div>
</a>
<?php
}

/** Carte d'une recette. */
function carte_recette($r, $avecFiltres = false) {
    global $GAMMES;
    $attrs = $avecFiltres
        ? ' data-gamme="' . e($r['gamme']) . '" data-categorie="' . e($r['categorie']) . '" data-temps="' . e($r['temps']) . '" data-niveau="' . e($r['niveau']) . '"'
        : '';
?>
<a class="carte-recette" href="<?= e(url('recettes/' . $r['id'])) ?>"<?= $attrs ?>>
  <div class="carte-recette-image">
    <img src="<?= e(base() . $r['image']) ?>" alt="<?= te($r['titre']) ?>" width="600" height="450" loading="lazy" decoding="async">
    <span class="badge badge-<?= e($r['gamme']) ?>"><?= e($GAMMES[$r['gamme']]['nom']) ?></span>
  </div>
  <div class="carte-recette-texte">
    <h3><?= te($r['titre']) ?></h3>
    <p><?= te($r['resume']) ?></p>
    <span class="carte-meta"><?= icone('horloge', 'ico ico-petit') ?><?= te($r['duree']) ?> · <?= te($r['personnes']) ?></span>
  </div>
</a>
<?php
}

/** Gouttes du profil aromatique (1 à 5). */
function gouttes($n) {
    $h = '<span class="gouttes" role="img" aria-label="' . (int) $n . ' / 5">';
    for ($i = 1; $i <= 5; $i++) {
        $h .= '<svg viewBox="0 0 24 24" aria-hidden="true" class="' . ($i <= $n ? 'pleine' : '') . '"><path d="M12 2.5C12 2.5 5 11 5 15.5a7 7 0 0 0 14 0C19 11 12 2.5 12 2.5z"/></svg>';
    }
    return $h . '</span>';
}

/** Bandeau qui défile en continu (accueil, produits). $ton : orange ou vert. */
function bandeau_defilant($ton = 'orange', $angle = -2, $fond = 'var(--creme)') {
    $mots = ["Huile d'olive vierge extra", 'Extraction à froid', 'Origine Tunisie', 'Sun Signature', 'Grove Signature', 'Organic Signature'];
    $ligne = '';
    foreach ($mots as $i => $m) {
        $ligne .= '<span class="defilant-mot' . ($i % 2 ? ' defilant-contour' : '') . '">' . te($m) . '</span>'
                . '<span class="defilant-sep" aria-hidden="true">' . icone('feuille') . '</span>';
    }
?>
<div class="defilant-zone" aria-hidden="true" style="background:<?= e($fond) ?>">
  <div class="defilant defilant-<?= e($ton) ?>" style="--angle:<?= (float) $angle ?>deg">
    <div class="defilant-piste"><div class="defilant-groupe"><?= $ligne ?></div><div class="defilant-groupe"><?= $ligne ?></div></div>
  </div>
</div>
<?php
}

/** Tuile « magazine » de l'accueil : photo pleine, texte posé dessus. */
function tuile_recette($r, $grande = false, $avecFiltres = false) {
    global $GAMMES;
    $attrs = $avecFiltres
        ? ' data-gamme="' . e($r['gamme']) . '" data-categorie="' . e($r['categorie']) . '" data-temps="' . e($r['temps']) . '" data-niveau="' . e($r['niveau']) . '"'
        : '';
?>
<a class="tuile<?= $grande ? ' tuile-grande' : '' ?> tuile-<?= e($r['gamme']) ?>" href="<?= e(url('recettes/' . $r['id'])) ?>"<?= $attrs ?>>
  <img src="<?= e(base() . $r['image']) ?>" alt="<?= te($r['titre']) ?>" width="900" height="675" loading="lazy" decoding="async">
  <span class="tuile-voile" aria-hidden="true"></span>
  <span class="badge badge-<?= e($r['gamme']) ?>"><?= e($GAMMES[$r['gamme']]['nom']) ?></span>
  <span class="tuile-texte">
    <span class="tuile-meta"><?= icone('horloge', 'ico ico-petit') ?><?= te($r['duree']) ?> · <?= te($r['personnes']) ?></span>
    <span class="tuile-titre"><?= te($r['titre']) ?></span>
    <?php if ($grande || $avecFiltres): ?><span class="tuile-resume"><?= te($r['resume']) ?></span><?php endif; ?>
    <span class="tuile-lien"><?= te('Voir la recette') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></span>
  </span>
</a>
<?php
}

/** Quiz « Quelle huile pour vous ? » : 3 questions, puis l'huile conseillée.
    Le calcul se fait dans assets/js/quiz.js ; sans JavaScript, la section reste cachée. */
function quiz_huile() {
    global $GAMMES;
    require ORZETA_RACINE . '/inc/donnees/quiz.php';
?>
<section class="section quiz" id="quiz" aria-labelledby="quiz-titre">
  <div class="conteneur">
    <div class="titre-section centre">
      <span class="surtitre"><?= te('Le bon choix') ?></span>
      <h2 id="quiz-titre"><?= te('Quelle huile pour vous ?') ?></h2>
      <p><?= te('Trois questions, et nous vous conseillons l’huile Orzeta qui vous ressemble.') ?></p>
    </div>
    <form class="quiz-carte" id="quiz-form" novalidate>
      <?php foreach ($QUIZ as $n => $q): ?>
      <fieldset class="quiz-question">
        <legend><span class="quiz-num"><?= $n + 1 ?></span><?= te($q['question']) ?></legend>
        <div class="quiz-choix">
          <?php foreach ($q['reponses'] as $i => $r): ?>
          <label class="quiz-option">
            <input type="radio" name="q<?= $n ?>" value="<?= $i ?>" data-points="<?= e(json_encode((object) $r[1])) ?>">
            <span><?= te($r[0]) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <?php endforeach; ?>
      <p class="quiz-erreur" id="quiz-erreur" role="alert" hidden><?= te('Répondez aux trois questions pour voir votre huile.') ?></p>
      <button class="bouton bouton-orange" type="submit"><?= te('Voir mon huile') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></button>
    </form>

    <div class="quiz-resultats" id="quiz-resultats" aria-live="polite">
      <?php foreach ($GAMMES as $g): ?>
      <div class="quiz-resultat carte-<?= e($g['cle']) ?>" data-g="<?= e($g['cle']) ?>" hidden tabindex="-1">
        <div class="quiz-resultat-visuel">
          <img src="<?= e(base() . image_bouteille($g['cle'])) ?>" alt="<?= e($g['nom']) ?> — <?= te("Huile d'olive vierge extra tunisienne") ?>" width="190" height="760" loading="lazy" decoding="async">
        </div>
        <div class="quiz-resultat-texte">
          <span class="surtitre"><?= te('Votre huile') ?></span>
          <h3><?= e($g['nom']) ?></h3>
          <p><?= te($QUIZ_RAISONS[$g['cle']]) ?></p>
          <div class="quiz-actions">
            <a class="bouton bouton-plein" href="<?= e(url($g['cle'])) ?>"><?= te('Voir la fiche') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
            <a class="lien-fleche" href="<?= e(url('recettes')) ?>?gamme=<?= e($g['cle']) ?>"><?= te('Ses recettes') ?></a>
            <button class="lien-bouton quiz-refaire" type="button"><?= te('Recommencer') ?></button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
}
