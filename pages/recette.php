<?php
/* ==== Page d'une recette ==== */
$r = $RECETTES_PAR_ID[$PARAM];
$g = $GAMMES[$r['gamme']];
$ICONES_INFOS = ['Pour' => 'personnes', 'Préparation' => 'horloge', 'Cuisson' => 'feu', 'Niveau' => 'niveau'];
// Autres recettes de la même huile
$autres = array_values(array_filter($RECETTES, function ($x) use ($r) { return $x['gamme'] === $r['gamme'] && $x['id'] !== $r['id']; }));
?>
<article class="recette">
  <div class="conteneur recette-grille">
    <div class="recette-visuel">
      <a class="fil" href="<?= e(url('recettes')) ?>"><?= icone('retour', 'ico ico-petit ico-dir') ?><?= te('Toutes les recettes') ?></a>
      <img class="recette-photo" src="<?= e(base() . $r['image']) ?>" alt="<?= te($r['titre']) ?>" width="1200" height="900" fetchpriority="high">
      <ul class="recette-infos">
        <?php foreach ($r['infos'] as $info): ?>
        <li><?= icone($ICONES_INFOS[$info[0]] ?? 'horloge') ?><span><?= te($info[0]) ?></span><strong><?= te($info[1]) ?></strong></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="recette-texte">
      <a class="badge badge-<?= e($g['cle']) ?>" href="<?= e(url($g['cle'])) ?>"><?= e($g['nom']) ?></a>
      <h1><?= te($r['titre']) ?></h1>
      <p class="recette-resume"><?= te($r['resume']) ?></p>

      <h2><?= te('Ingrédients') ?></h2>
      <ul class="ingredients">
        <?php foreach ($r['ingredients'] as $i): ?><li><?= te($i) ?></li><?php endforeach; ?>
      </ul>

      <h2><?= te('Préparation') ?></h2>
      <ol class="etapes">
        <?php foreach ($r['etapes'] as $n => $etape): ?><li><span><?= $n + 1 ?></span><p><?= te($etape) ?></p></li><?php endforeach; ?>
      </ol>

      <?php if ($r['conseil'] !== ''): ?>
      <aside class="conseil">
        <?= icone('idee', 'ico ico-grand') ?>
        <p><strong><?= te('Le conseil Orzeta :') ?></strong> <?= te($r['conseil']) ?></p>
      </aside>
      <?php endif; ?>

      <a class="huile-recette carte-<?= e($g['cle']) ?>" href="<?= e(url($g['cle'])) ?>">
        <img src="<?= e(base() . image_bouteille($g['cle'])) ?>" alt="" width="60" height="240" loading="lazy">
        <span><small><?= te("L'huile de cette recette") ?></small><strong><?= e($g['nom']) ?></strong><em><?= te('Découvrir cette huile') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></em></span>
      </a>
    </div>
  </div>
</article>

<?php if ($autres): ?>
<section class="section section-creme">
  <div class="conteneur">
    <?php titre_section('La cuisine Orzeta', 'Nos recettes avec cette huile'); ?>
    <div class="grille-2 revele-groupe">
      <?php foreach ($autres as $x) { carte_recette($x); } ?>
    </div>
  </div>
</section>
<?php endif; ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Recipe',
    'name' => t($r['titre']),
    'description' => t($r['resume']),
    'image' => url_absolue($r['image'], 'fr'),
    'recipeIngredient' => array_map('t', $r['ingredients']),
    'recipeInstructions' => array_map(function ($s) { return ['@type' => 'HowToStep', 'text' => t($s)]; }, $r['etapes']),
    'recipeYield' => t($r['personnes']),
    'brand' => ['@id' => 'https://orzeta.com/#organisation'],
    'inLanguage' => $LANGUE,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
