<?php
/* ==== Page Questions fréquentes ==== */
require ORZETA_RACINE . '/inc/donnees/faq.php';
$faq_ld = [];
?>
<section class="contact faq">
  <div class="conteneur">
    <div class="faq-intro">
      <span class="surtitre surtitre-orange apparait"><?= te('Questions fréquentes') ?></span>
      <h1 class="apparait apparait-2"><?= te('Tout savoir sur nos huiles') ?></h1>
      <p class="apparait apparait-3"><?= te("Origine, acidité, cuisson, conservation, formats : les réponses aux questions que l'on nous pose le plus souvent sur l'huile d'olive vierge extra tunisienne Orzeta.") ?></p>
    </div>

    <?php foreach ($FAQ as $theme => $questions): ?>
    <div class="faq-theme revele">
      <h2><?= te($theme) ?></h2>
      <?php foreach ($questions as $q):
          $faq_ld[] = ['@type' => 'Question', 'name' => t($q[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => t($q[1])]]; ?>
      <details class="faq-question">
        <summary><?= te($q[0]) ?> <?= icone('chevron', 'ico ico-petit') ?></summary>
        <div class="faq-reponse">
          <p><?= te($q[1]) ?></p>
          <?php if ($q[2]): ?><a class="lien-fleche" href="<?= e(url($q[2][0])) ?>"><?= te($q[2][1]) ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a><?php endif; ?>
        </div>
      </details>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div class="faq-fin revele">
      <p><?= te("Vous ne trouvez pas votre réponse ?") ?></p>
      <a class="bouton bouton-plein" href="<?= e(url('contact')) ?>"><?= te('Contactez-nous') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
    </div>
  </div>
</section>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faq_ld,
    'inLanguage' => $LANGUE,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
