<?php /* ==== Page Produits : slider + comparatif ==== */ ?>
<h1 class="sr-only"><?= te("Nos huiles d'olive vierge extra tunisiennes") ?></h1>
<?php slider_gammes(); ?>

<?php bandeau_defilant('vert', 1.5, 'var(--ecru)'); ?>

<section class="section section-creme comparer">
  <div class="conteneur">
    <?php titre_section('Nos gammes', 'Comparer nos huiles', 'Trois caractères, une même exigence : trouvez celle qui vous ressemble.', 'centre'); ?>

    <div class="cmp-onglets" role="tablist" aria-label="<?= te('Nos gammes') ?>">
      <?php foreach ($GAMMES as $g): ?>
      <button type="button" role="tab" class="cmp-onglet" data-g="<?= e($g['cle']) ?>" aria-selected="<?= $g['cle'] === 'sun' ? 'true' : 'false' ?>"><span class="pastille pastille-<?= e($g['cle']) ?>"></span><?= e($g['court']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="cmp revele" data-actif="sun">
      <!-- en-têtes : bouteilles -->
      <div class="cmp-coin" aria-hidden="true"></div>
      <?php foreach ($GAMMES as $g): ?>
      <a class="cmp-cell cmp-tete" data-g="<?= e($g['cle']) ?>" href="<?= e(url($g['cle'])) ?>">
        <span class="cmp-disque"></span>
        <img src="<?= e(base() . image_bouteille($g['cle'])) ?>" alt="<?= e($g['nom']) ?> — <?= te("Huile d'olive vierge extra tunisienne") ?>" width="190" height="760" loading="lazy" decoding="async">
        <span class="cmp-devise"><?= te($g['devise']) ?></span>
        <h3><?= e($g['nom']) ?></h3>
      </a>
      <?php endforeach; ?>

      <!-- acidité -->
      <div class="cmp-label"><?= te('Acidité') ?><small><?= te("Plus elle est basse, plus l'huile est fine.") ?></small></div>
      <?php foreach ($GAMMES as $g): ?>
      <div class="cmp-cell" data-g="<?= e($g['cle']) ?>">
        <strong class="cmp-valeur"><bdi dir="ltr"><?= e($g['acidite']) ?></bdi></strong>
        <span class="cmp-jauge" style="--v:<?= round($g['acidite_max'] / 0.8 * 100) ?>%"><span></span></span>
      </div>
      <?php endforeach; ?>

      <!-- intensité -->
      <div class="cmp-label"><?= te('Profil aromatique') ?></div>
      <?php foreach ($GAMMES as $g): ?>
      <div class="cmp-cell" data-g="<?= e($g['cle']) ?>">
        <span class="cmp-niveaux" role="img" aria-label="<?= (int) $g['intensite'] ?> / 5"><?php for ($i = 1; $i <= 5; $i++): ?><span class="<?= $i <= $g['intensite'] ? 'plein' : '' ?>"></span><?php endfor; ?></span>
        <span class="cmp-bornes"><span><?= te('Doux') ?></span><span><?= te('Intense') ?></span></span>
      </div>
      <?php endforeach; ?>

      <!-- usages -->
      <div class="cmp-label"><?= te('Idéal avec') ?></div>
      <?php foreach ($GAMMES as $g): ?>
      <div class="cmp-cell" data-g="<?= e($g['cle']) ?>">
        <ul class="cmp-tags"><?php foreach ($g['usages'] as $u): ?><li><?= te($u) ?></li><?php endforeach; ?></ul>
      </div>
      <?php endforeach; ?>

      <!-- extraction / bio -->
      <div class="cmp-label"><?= te('Extraction à froid') ?></div>
      <?php foreach ($GAMMES as $g): ?>
      <div class="cmp-cell" data-g="<?= e($g['cle']) ?>"><span class="cmp-oui"><?= icone('check', 'ico') ?></span></div>
      <?php endforeach; ?>
      <div class="cmp-label"><?= te('Agriculture biologique') ?></div>
      <?php foreach ($GAMMES as $g): $bio = $g['cle'] === 'organic'; ?>
      <div class="cmp-cell" data-g="<?= e($g['cle']) ?>"><?php if ($bio): ?><span class="cmp-badge"><?= icone('feuille', 'ico ico-petit') ?><?= te('Certifiée') ?></span><?php else: ?><span class="cmp-non" aria-label="<?= te('Non') ?>">—</span><?php endif; ?></div>
      <?php endforeach; ?>

      <!-- formats -->
      <div class="cmp-label"><?= te('Conditionnements disponibles') ?></div>
      <?php foreach ($GAMMES as $g): ?>
      <div class="cmp-cell" data-g="<?= e($g['cle']) ?>">
        <span class="cmp-format"><b>Marasca</b><bdi dir="ltr">250 ml – 1 L</bdi></span>
        <span class="cmp-format"><b>Dorica</b><bdi dir="ltr">250 – 750 ml</bdi></span>
      </div>
      <?php endforeach; ?>

      <!-- boutons -->
      <div class="cmp-coin" aria-hidden="true"></div>
      <?php foreach ($GAMMES as $g): ?>
      <div class="cmp-cell cmp-pied" data-g="<?= e($g['cle']) ?>"><a class="cmp-bouton" href="<?= e(url($g['cle'])) ?>"><?= te('Voir la fiche') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php quiz_huile(); ?>

<section class="bandeau-image">
  <img src="<?= e(base()) ?>assets/img/la-gamme.webp" alt="<?= te('La gamme Orzeta') ?>" width="1600" height="900" loading="lazy" decoding="async">
  <div class="bandeau-texte revele">
    <span class="surtitre surtitre-orange"><?= te('Professionnels') ?></span>
    <h2><?= te('Une huile d’exception, pensée pour les tables et les rayons les plus exigeants.') ?></h2>
    <a class="bouton bouton-orange" href="<?= e(url('contact')) ?>?type=distributeur"><?= te('Devenir partenaire') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
  </div>
</section>
