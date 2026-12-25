<?php
/* ==== Page Notre Histoire ==== */
$CHAPITRES = [
    ['Depuis l\'Antiquité', 'Des racines plus vieilles que Rome', "Dès l'époque de Carthage, vers 814 av. J.-C., l'olivier s'enracine sur cette terre. Magon, agronome carthaginois, rédige le traité agricole de référence du monde antique — un texte si précieux que Rome le fait traduire après avoir détruit la ville. Sous l'Empire romain, la Tunisie devient l'un des greniers à huile de la Méditerranée : la richesse tirée de l'huile d'olive finance jusqu'à l'amphithéâtre d'El Jem.", 'histoire-racines-antiques', 'Oliviers parmi des vestiges antiques en Tunisie'],
    ['Des arbres toujours vivants', 'Certains oliviers ont vu passer 25 siècles', "Près d'El Haouaria, au Cap Bon, un olivier planté à l'époque carthaginoise produit encore aujourd'hui — environ 2 500 ans d'âge. Dans le Sahel, les terrasses d'irrigation traditionnelles « meskat », conçues il y a des siècles, fonctionnent toujours. Cette continuité vivante est rare : peu de cultures au monde peuvent se targuer d'un tel héritage encore en production.", 'histoire-arbre-centenaire', 'Olivier centenaire près de ruines anciennes'],
    ['Le terroir de Sfax', 'Un sol aride, une olive généreuse', "À Sfax, les oliviers poussent espacés, sur un sol sec et sablonneux, sans irrigation — une conduite exigeante qui concentre les arômes. C'est le territoire de la Chemlali, variété dorée et douce qui domine le centre et le sud du pays, aux côtés de la Chetoui, plus poivrée, cultivée au nord.", 'histoire-terroir-sfax', 'Oliveraie de Sfax, arbres espacés sur un sol sec'],
];
$CHIFFRES = [
    ['80', '', "millions d'oliviers"],
    ['2', 'e', "producteur mondial d'huile d'olive"],
    ['1', 'er', "exportateur mondial d'huile bio"],
];
$BIENFAITS = [
    ['coeur', 'Cœur & cardiovasculaire', 'Riche en acides gras mono-insaturés'],
    ['bouclier', 'Antioxydants', 'Polyphénols qui protègent les cellules'],
    ['feuille', 'Anti-inflammatoire', 'Propriétés naturelles reconnues'],
    ['soleil', 'Régime méditerranéen', "Pilier d'une alimentation équilibrée"],
];
/** Rang (2e, 1er) écrit dans la langue de la page. */
function rang($n, $suffixe) {
    global $LANGUE;
    if ($suffixe === '') { return $n; }
    if ($LANGUE === 'en') { return $n . ($n === '1' ? 'st' : 'nd'); }
    if ($LANGUE === 'ar') { return $n === '1' ? 'الأولى' : 'الثانية'; }
    return $n . '<sup>' . $suffixe . '</sup>';
}
?>
<section class="banniere banniere-haute">
  <img class="zoom-lent" src="<?= e(base()) ?>assets/img/histoire-ouverture.webp" alt="<?= te('Olivier au coucher du soleil dans une oliveraie tunisienne') ?>" width="1920" height="1280" fetchpriority="high">
  <div class="banniere-voile"></div>
  <div class="banniere-texte conteneur">
    <span class="surtitre surtitre-clair apparait"><?= te("L'Héritage Orzeta") ?></span>
    <h1 class="apparait apparait-2"><span class="sr-only"><?= te("Histoire de l'huile d'olive tunisienne :") ?> </span><?= te('Quand le soleil') ?><br><em><?= te("rencontre l'oliveraie.") ?></em></h1>
    <p class="apparait apparait-3"><?= te("Un terroir façonné par plus de deux mille ans d'histoire oléicole, entre la Méditerranée et le soleil tunisien.") ?></p>
  </div>
</section>

<section class="section">
  <div class="conteneur">
    <?php foreach ($CHAPITRES as $i => $c): ?>
    <div class="chapitre<?= $i % 2 ? ' chapitre-inverse' : '' ?> revele">
      <div class="chapitre-image"><img src="<?= e(base()) ?>assets/img/<?= $c[3] ?>.webp" alt="<?= te($c[4]) ?>" width="1600" height="1067" loading="lazy" decoding="async"></div>
      <div class="chapitre-texte">
        <span class="chapitre-num">0<?= $i + 1 ?></span>
        <span class="surtitre surtitre-orange"><?= te($c[0]) ?></span>
        <h2><?= te($c[1]) ?></h2>
        <p><?= te($c[2]) ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="chiffres">
  <div class="conteneur">
    <?php titre_section('En chiffres', "La Tunisie aujourd'hui", '', 'centre titre-clair'); ?>
    <div class="chiffres-grille">
      <?php foreach ($CHIFFRES as $c): ?>
      <div class="chiffre revele"><strong<?= $LANGUE === 'ar' && $c[1] !== '' ? ' class="chiffre-mot"' : '' ?>><?= rang($c[0], $c[1]) ?></strong><span><?= te($c[2]) ?></span></div>
      <?php endforeach; ?>
    </div>
    <p class="chiffres-note revele"><?= te("L'huile d'olive représente plus de la moitié des exportations agroalimentaires tunisiennes — le fruit d'une agriculture sèche, peu mécanisée, mais d'une résilience remarquable face au climat méditerranéen.") ?></p>
  </div>
</section>

<section class="section">
  <div class="conteneur bienfaits">
    <div class="bienfaits-image revele"><img src="<?= e(base()) ?>assets/img/histoire-bienfaits.webp" alt="<?= te("Huile d'olive vierge extra versée dans un bol, avec pain, tomates et olives") ?>" width="1400" height="933" loading="lazy" decoding="async"></div>
    <div class="bienfaits-texte">
      <?php titre_section('Bien plus qu\'un ingrédient', "Les bienfaits d'une huile vierge extra"); ?>
      <ul class="bienfaits-liste revele-groupe">
        <?php foreach ($BIENFAITS as $b): ?>
        <li><?= icone($b[0], 'ico ico-grand') ?><div><h3><?= te($b[1]) ?></h3><p><?= te($b[2]) ?></p></div></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<section class="tradition">
  <img src="<?= e(base()) ?>assets/img/histoire-tradition-recolte.webp" alt="<?= te('Récolte des olives en Tunisie, en tenue traditionnelle') ?>" width="1536" height="1024" loading="lazy" decoding="async">
  <div class="tradition-voile"></div>
  <div class="tradition-texte conteneur revele">
    <span class="surtitre surtitre-clair"><?= te('Une tradition transmise') ?></span>
    <blockquote><?= te('« La récolte reste, en Tunisie, un moment de famille — un geste transmis, presque inchangé, de génération en génération. »') ?></blockquote>
    <a class="bouton bouton-orange" href="<?= e(url('produits')) ?>"><?= te('Découvrir nos huiles') ?> <?= icone('fleche', 'ico ico-petit ico-dir') ?></a>
  </div>
</section>
