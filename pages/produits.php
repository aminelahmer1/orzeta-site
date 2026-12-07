<?php /* ==== Page Produits : slider + gammes + comparatif ==== */ ?>
<h1 class="sr-only"><?= te('Nos Produits') ?></h1>
<?php slider_gammes(); ?>

<section class="section section-creme">
  <div class="conteneur">
    <?php titre_section('La Collection', 'Une origine. Trois expressions.', "D'une même terre baignée de soleil naissent trois expressions distinctes, qui révèlent chacune une facette de notre héritage oléicole.", 'centre'); ?>
    <div class="grille-3 revele-groupe">
      <?php foreach ($GAMMES as $g) { carte_gamme($g, 'h2'); } ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="conteneur">
    <?php titre_section('', 'Comparer nos huiles', '', 'centre'); ?>
    <div class="comparatif revele" role="region" aria-label="<?= te('Comparer nos huiles') ?>" tabindex="0">
      <table>
        <thead>
          <tr><th scope="col"><span class="sr-only"><?= te('Critère') ?></span></th>
          <?php foreach ($GAMMES as $g): ?>
            <th scope="col"><a href="<?= e(url($g['cle'])) ?>"><span class="pastille pastille-<?= $g['cle'] ?>"></span><?= e($g['nom']) ?></a></th>
          <?php endforeach; ?></tr>
        </thead>
        <tbody>
          <tr><th scope="row"><?= te('Acidité') ?></th><?php foreach ($GAMMES as $g): ?><td><bdi dir="ltr"><?= e($g['acidite']) ?></bdi></td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= te('Profil aromatique') ?></th><?php foreach ($GAMMES as $g): ?><td><?= gouttes($g['intensite']) ?></td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= te('Le caractère') ?></th><?php foreach ($GAMMES as $g): ?><td><?= te($g['devise']) ?></td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= te('Idéal avec') ?></th><?php foreach ($GAMMES as $g): ?><td><?= te($g['ideal']) ?></td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= te('Extraction à froid') ?></th><?php foreach ($GAMMES as $g): ?><td><?= icone('check') ?></td><?php endforeach; ?></tr>
          <tr><th scope="row"><?= te('Agriculture biologique') ?></th><td>—</td><td>—</td><td><?= icone('check') ?></td></tr>
          <tr><th scope="row"><?= te('Conditionnements disponibles') ?></th><?php foreach ($GAMMES as $g): ?><td><bdi dir="ltr">Marasca 250 ml – 1 L</bdi><br><bdi dir="ltr">Dorica 250 – 750 ml</bdi></td><?php endforeach; ?></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="bandeau-image">
  <img src="<?= e(base()) ?>assets/img/la-gamme.webp" alt="<?= te('La gamme Orzeta') ?>" width="1600" height="900" loading="lazy" decoding="async">
  <div class="bandeau-texte revele">
    <span class="surtitre surtitre-orange"><?= te('Professionnels') ?></span>
    <h2><?= te('Une huile d’exception, pensée pour les tables et les rayons les plus exigeants.') ?></h2>
    <a class="bouton bouton-orange" href="<?= e(url('contact')) ?>?type=distributeur"><?= te('Devenir partenaire') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
  </div>
</section>
