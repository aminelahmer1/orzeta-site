<?php /* ==== Page Produits : slider + une huile pour chaque moment ==== */ ?>
<h1 class="sr-only"><?= te("Nos huiles d'olive vierge extra tunisiennes") ?></h1>
<?php slider_gammes(); ?>

<?php bandeau_defilant('vert', 1.5, 'var(--ecru)'); ?>

<section class="section section-creme moments">
  <div class="conteneur">
    <?php titre_section('Nos gammes', 'Une huile pour chaque moment', 'Douce pour cuisiner, intense pour assaisonner, bio pour déguster. Dans une cuisine tunisienne, on ne choisit pas : on a les trois.', 'centre'); ?>

    <div class="moments-grille">
      <?php foreach ($GAMMES as $g): $bio = $g['cle'] === 'organic'; ?>
      <article class="moment revele" data-g="<?= e($g['cle']) ?>">
        <span class="moment-quand"><?= te($g['moment']) ?></span>
        <a class="moment-visuel" href="<?= e(url($g['cle'])) ?>" tabindex="-1" aria-hidden="true">
          <span class="moment-disque"></span>
          <img src="<?= e(base() . image_bouteille($g['cle'])) ?>" alt="" width="190" height="760" loading="lazy" decoding="async">
          <?php if ($bio): ?><span class="moment-badge"><?= icone('feuille', 'ico ico-petit') ?><?= te('Certifiée bio') ?></span><?php endif; ?>
        </a>
        <span class="moment-devise"><?= te($g['devise']) ?></span>
        <h3><a href="<?= e(url($g['cle'])) ?>"><?= e($g['nom']) ?></a></h3>
        <p class="moment-accroche"><?= te($g['accroche']) ?></p>
        <ul class="moment-usages"><?php foreach ($g['usages'] as $u): ?><li><?= te($u) ?></li><?php endforeach; ?></ul>
        <?php if ($bio): ?><p class="moment-bio"><?= te('Olives tunisiennes issues de l’agriculture biologique, cultivées sans pesticides ni engrais chimiques de synthèse.') ?></p><?php endif; ?>
        <a class="moment-lien" href="<?= e(url($g['cle'])) ?>"><?= te('Voir la fiche') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="trio revele">
      <div class="trio-tete">
        <span class="surtitre"><?= te('Le rituel Orzeta') ?></span>
        <h3><?= te('Trois huiles, une journée de cuisine') ?></h3>
        <p><?= te('Chaque huile a sa place dans la cuisine. Gardez les trois à portée de main.') ?></p>
      </div>
      <ol class="trio-etapes">
        <li data-g="organic"><span class="trio-heure"><?= te('Le matin') ?></span><b>Organic Signature</b><span><?= te('Un filet cru sur le pain chaud, avec quelques olives.') ?></span></li>
        <li data-g="sun"><span class="trio-heure"><?= te('Le midi') ?></span><b>Sun Signature</b><span><?= te('Pour la cuisson : poissons, légumes et plats mijotés.') ?></span></li>
        <li data-g="grove"><span class="trio-heure"><?= te('Le soir') ?></span><b>Grove Signature</b><span><?= te('Sur la slata tounsia, la méchouia ou une viande grillée.') ?></span></li>
      </ol>
      <a class="bouton bouton-plein trio-bouton" href="<?= e(url('contact')) ?>"><?= te('Demander les trois huiles') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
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
