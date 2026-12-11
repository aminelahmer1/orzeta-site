<?php
/* ==== Page Contact ====
   Le formulaire envoie exactement les mêmes champs qu'avant (orzeta_contact, type_contact,
   name, email, subject, message, website…) : il est traité par inc/contact.php, inchangé,
   puis le message apparaît dans admin.php comme avant. */
$TYPES = [
    'particulier' => 'Particulier',
    'distributeur' => 'Distributeur / importateur',
    'restaurant' => 'Restaurant & hôtel',
    'epicerie' => 'Épicerie fine',
    'cadeaux' => 'Cadeaux d’entreprise',
    'autre' => 'Autre',
];
$envoye = !empty($contactSuccess);
$erreur = $contactError ?? '';
// Valeurs à réafficher si l'envoi a échoué (sans JavaScript)
$val = function ($champ) use ($envoye) {
    return (!$envoye && isset($_POST[$champ]) && is_string($_POST[$champ])) ? $_POST[$champ] : '';
};
$typeChoisi = $val('type_contact') ?: (isset($_GET['type']) && is_string($_GET['type']) && isset($TYPES[$_GET['type']]) ? $_GET['type'] : '');
?>
<section class="contact">
  <div class="conteneur contact-grille">
    <div class="contact-intro">
      <span class="surtitre surtitre-orange apparait"><?= te('Restons en Contact') ?></span>
      <h1 class="apparait apparait-2"><?= te('Contactez-nous') ?></h1>
      <p class="apparait apparait-3"><?= te('Une question, un projet, une commande professionnelle ? Notre équipe vous répond sous 24h, du dimanche au vendredi.') ?></p>
      <ul class="coordonnees apparait apparait-4">
        <li><?= icone('tel', 'ico ico-grand') ?><span><small><?= te('Téléphone') ?></small><a href="tel:+21692300800" dir="ltr">+216 92 300 800</a></span></li>
        <li><?= icone('mail', 'ico ico-grand') ?><span><small><?= te('Email') ?></small><a href="mailto:contact@orzeta.com">contact@orzeta.com</a></span></li>
        <li><?= icone('whatsapp', 'ico ico-grand') ?><span><small><?= te('WhatsApp') ?></small><a href="https://wa.me/21692300800" target="_blank" rel="noopener" dir="ltr">+216 92 300 800</a></span></li>
        <li><?= icone('lieu', 'ico ico-grand') ?><span><small><?= te('Adresse') ?></small><?= te('Tunisie, Méditerranée') ?></span></li>
      </ul>
    </div>

    <div class="formulaire-carte">
      <div class="formulaire-merci" id="contact-merci" role="status"<?= $envoye ? '' : ' hidden' ?>>
        <?= icone('check', 'ico ico-grand') ?>
        <p><?= te('Merci, votre message a bien été envoyé ! Nous vous répondrons rapidement.') ?></p>
      </div>
      <form id="contact-form" method="post" action="<?= e(url('contact')) ?>" novalidate<?= $envoye ? ' hidden' : '' ?>
        data-erreur-envoi="<?= te("Une erreur est survenue lors de l'envoi. Merci de réessayer, ou de nous contacter directement par email.") ?>">
        <input type="hidden" name="orzeta_contact" value="1">
        <input aria-hidden="true" autocomplete="off" class="piege" name="website" tabindex="-1" type="text">

        <p class="formulaire-erreur" id="contact-erreur" role="alert"<?= $erreur !== '' ? '' : ' hidden' ?>><?= te($erreur ?: 'Merci de remplir tous les champs obligatoires avec une adresse email valide.') ?></p>

        <fieldset class="champ">
          <legend><?= te('Vous êtes') ?> <span class="requis" aria-hidden="true">*</span></legend>
          <div class="types" id="contact-type">
            <?php foreach ($TYPES as $v => $libelle): ?>
            <label class="type"><input type="radio" name="type_contact" value="<?= $v ?>"<?= $typeChoisi === $v ? ' checked' : '' ?> required><span><?= te($libelle) ?></span></label>
            <?php endforeach; ?>
          </div>
          <div class="champ-autre" id="contact-type-autre-bloc"<?= $typeChoisi === 'autre' ? '' : ' hidden' ?>>
            <label class="sr-only" for="contact-type-autre"><?= te('Précisez') ?></label>
            <input id="contact-type-autre" name="type_contact_autre" type="text" maxlength="60" value="<?= e($val('type_contact_autre')) ?>" placeholder="<?= te('Précisez (ex : association, journaliste, grossiste…)') ?>">
          </div>
        </fieldset>

        <div class="champs-2">
          <div class="champ">
            <label for="contact-name"><?= te('Nom complet') ?> <span class="requis" aria-hidden="true">*</span></label>
            <input id="contact-name" name="name" type="text" maxlength="80" required autocomplete="name" value="<?= e($val('name')) ?>" placeholder="<?= te('Votre nom') ?>">
          </div>
          <div class="champ">
            <label for="contact-email"><?= te('Email') ?> <span class="requis" aria-hidden="true">*</span></label>
            <input id="contact-email" name="email" type="email" maxlength="120" required autocomplete="email" value="<?= e($val('email')) ?>" placeholder="vous@exemple.com" dir="ltr">
          </div>
        </div>
        <div class="champ">
          <label for="contact-subject"><?= te('Sujet') ?></label>
          <input id="contact-subject" name="subject" type="text" maxlength="120" value="<?= e($val('subject')) ?>" placeholder="<?= te('Objet de votre message') ?>">
        </div>
        <div class="champ">
          <label for="contact-message"><?= te('Message') ?> <span class="requis" aria-hidden="true">*</span></label>
          <textarea id="contact-message" name="message" rows="6" minlength="10" maxlength="2000" required placeholder="<?= te('Votre message...') ?>"><?= e($val('message')) ?></textarea>
          <span class="compteur" id="contact-compteur" aria-hidden="true">0 / 2000</span>
        </div>
        <div class="formulaire-bas">
          <p class="petit"><span class="requis">*</span> <?= te('Champs obligatoires') ?></p>
          <button class="bouton bouton-plein" type="submit" id="contact-envoyer"><?= te('Envoyer le message') ?> <?= icone('envoyer', 'ico ico-petit ico-dir') ?></button>
        </div>
      </form>
    </div>
  </div>
</section>
