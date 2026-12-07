/* ==== Orzeta — comportements du site (sans dépendance) ====
   1. En-tête qui se marque au défilement   5. Choix de la bouteille (fiche produit)
   2. Menu mobile                           6. Filtres des recettes
   3. Sélecteur de langue                   7. Formulaire de contact
   4. Apparitions au défilement + vidéo */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduit = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. En-tête ---------------------------------------------------- */
  var entete = $('#entete');
  function majEntete() { if (entete) { entete.classList.toggle('defile', window.scrollY > 10); } }
  window.addEventListener('scroll', majEntete, { passive: true });
  majEntete();

  /* 2. Menu mobile ------------------------------------------------ */
  var menuBouton = $('#menu-bouton'), menu = $('#menu-mobile');
  function fermerMenu() {
    if (!menu || menu.hidden) { return; }
    menu.hidden = true;
    menuBouton.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }
  if (menuBouton && menu) {
    menuBouton.addEventListener('click', function () {
      var ouvrir = menu.hidden;
      menu.hidden = !ouvrir;
      menuBouton.setAttribute('aria-expanded', ouvrir ? 'true' : 'false');
      document.body.style.overflow = ouvrir ? 'hidden' : '';
    });
    window.addEventListener('resize', function () { if (window.innerWidth > 1080) { fermerMenu(); } });
  }

  /* 3. Langues ---------------------------------------------------- */
  var langues = $('#langues'), languesBouton = $('#langues-bouton');
  if (langues && languesBouton) {
    languesBouton.addEventListener('click', function (e) {
      e.stopPropagation();
      var ouvert = langues.classList.toggle('ouvert');
      languesBouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!langues.contains(e.target)) { langues.classList.remove('ouvert'); languesBouton.setAttribute('aria-expanded', 'false'); }
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') { return; }
    fermerMenu();
    if (langues) { langues.classList.remove('ouvert'); }
  });

  /* 4. Apparitions + vidéo d'accueil ------------------------------ */
  var aReveler = $$('.revele, .revele-groupe');
  if ('IntersectionObserver' in window && !reduit) {
    var io = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('vu'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    aReveler.forEach(function (el) { io.observe(el); });
  } else {
    aReveler.forEach(function (el) { el.classList.add('vu'); });
  }

  var video = $('.hero-video');
  if (video) {
    // vidéo légère sur mobile, HD sur ordinateur ; rien si l'utilisateur limite les animations
    var economie = navigator.connection && navigator.connection.saveData;
    if (!reduit && !economie) {
      video.src = window.innerWidth < 768 ? video.getAttribute('data-mobile') : video.getAttribute('data-web');
      var p = video.play();
      if (p && p.catch) { p.catch(function () {}); }
    }
  }

  /* 5. Choix de la bouteille -------------------------------------- */
  var choix = $('#choix-bouteille'), imageFiche = $('#fiche-image');
  if (choix && imageFiche) {
    var images = JSON.parse(choix.getAttribute('data-images') || '{}');
    var forme = 'marasca', taille = '1l';
    var majBouteille = function () {
      if (!images[forme][taille]) { taille = '750ml'; }
      $$('.choix-forme', choix).forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-forme') === forme ? 'true' : 'false'); });
      $$('.choix-taille', choix).forEach(function (b) {
        var t = b.getAttribute('data-taille');
        b.hidden = !images[forme][t];
        b.setAttribute('aria-pressed', t === taille ? 'true' : 'false');
      });
      imageFiche.src = images[forme][taille];
      imageFiche.classList.remove('change');
      void imageFiche.offsetWidth;
      imageFiche.classList.add('change');
    };
    choix.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) { return; }
      if (b.classList.contains('choix-forme')) { forme = b.getAttribute('data-forme'); }
      if (b.classList.contains('choix-taille')) { taille = b.getAttribute('data-taille'); }
      majBouteille();
    });
    // précharge les autres images au premier survol
    choix.addEventListener('pointerenter', function () {
      Object.keys(images).forEach(function (f) { Object.keys(images[f]).forEach(function (t) { (new Image()).src = images[f][t]; }); });
    }, { once: true });
  }

  /* 6. Filtres des recettes --------------------------------------- */
  var filtres = $('#filtres');
  if (filtres) {
    var cartes = $$('#recettes-grille .carte-recette');
    var actifs = {};
    $$('.filtre-groupe', filtres).forEach(function (g) {
      var choisi = $('[aria-pressed="true"]', g);
      actifs[g.getAttribute('data-groupe')] = choisi ? choisi.getAttribute('data-valeur') : 'all';
    });
    var correspond = function (carte, sauf) {
      return Object.keys(actifs).every(function (cle) {
        return cle === sauf || actifs[cle] === 'all' || carte.getAttribute('data-' + cle) === actifs[cle];
      });
    };
    var appliquer = function () {
      var n = 0;
      cartes.forEach(function (c) { var ok = correspond(c); c.classList.toggle('masquee', !ok); if (ok) { n++; } });
      $('#recettes-nombre').textContent = n;
      $('#recettes-vide').hidden = n > 0;
      $('#filtres-reset').hidden = Object.keys(actifs).every(function (k) { return actifs[k] === 'all'; });
      // désactive les choix qui ne donneraient aucune recette
      $$('.filtre-groupe', filtres).forEach(function (g) {
        var cle = g.getAttribute('data-groupe');
        $$('.puce', g).forEach(function (p) {
          var v = p.getAttribute('data-valeur');
          if (v === 'all') { return; }
          p.disabled = !cartes.some(function (c) { return correspond(c, cle) && c.getAttribute('data-' + cle) === v; });
        });
      });
    };
    filtres.addEventListener('click', function (e) {
      var p = e.target.closest('.puce');
      if (!p || p.disabled) { return; }
      var g = p.closest('.filtre-groupe');
      actifs[g.getAttribute('data-groupe')] = p.getAttribute('data-valeur');
      $$('.puce', g).forEach(function (x) { x.setAttribute('aria-pressed', x === p ? 'true' : 'false'); });
      appliquer();
    });
    $('#filtres-reset').addEventListener('click', function () {
      Object.keys(actifs).forEach(function (k) { actifs[k] = 'all'; });
      $$('.puce', filtres).forEach(function (x) { x.setAttribute('aria-pressed', x.getAttribute('data-valeur') === 'all' ? 'true' : 'false'); });
      appliquer();
    });
    appliquer();
  }

  /* 7. Formulaire de contact -------------------------------------- */
  var form = $('#contact-form');
  if (form) {
    var msg = $('#contact-message'), compteur = $('#contact-compteur');
    var blocAutre = $('#contact-type-autre-bloc'), autre = $('#contact-type-autre');
    var erreur = $('#contact-erreur'), merci = $('#contact-merci'), envoyer = $('#contact-envoyer');
    var texteChamps = erreur.textContent;   // « Merci de remplir tous les champs… » déjà traduit
    var majCompteur = function () { if (msg && compteur) { compteur.textContent = msg.value.length + ' / 2000'; } };
    if (msg) { msg.addEventListener('input', majCompteur); majCompteur(); }
    form.addEventListener('change', function (e) {
      if (e.target.name === 'type_contact') {
        blocAutre.hidden = e.target.value !== 'autre';
        $('#contact-type').classList.remove('invalide');
        if (!blocAutre.hidden) { autre.focus(); }
      }
    });
    form.addEventListener('input', function (e) { e.target.classList && e.target.classList.remove('invalide'); });

    var valider = function () {
      var premier = null;
      var marquer = function (el, ok) { el.classList.toggle('invalide', !ok); if (!ok && !premier) { premier = el; } };
      var type = $('input[name="type_contact"]:checked', form);
      marquer($('#contact-type'), !!type);
      if (type && type.value === 'autre') { marquer(autre, autre.value.trim() !== ''); }
      marquer($('#contact-name'), $('#contact-name').value.trim() !== '');
      marquer($('#contact-email'), /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test($('#contact-email').value.trim()));
      marquer(msg, msg.value.trim().length >= 10);
      if (premier) {
        erreur.textContent = texteChamps;
        erreur.hidden = false;
        (premier.querySelector ? (premier.querySelector('input') || premier) : premier).focus();
      }
      return !premier;
    };

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!valider()) { return; }
      erreur.hidden = true;
      envoyer.disabled = true;
      var xhr = new XMLHttpRequest();
      xhr.open('POST', form.getAttribute('action'));
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.onload = function () {
        envoyer.disabled = false;
        var r = null;
        try { r = JSON.parse(xhr.responseText); } catch (err) {}
        if (r && r.success) {
          form.hidden = true;
          merci.hidden = false;
          merci.scrollIntoView({ behavior: reduit ? 'auto' : 'smooth', block: 'center' });
        } else {
          // le serveur répond en français : on affiche le message déjà traduit qui correspond
          erreur.textContent = (r && r.error && r.error.indexOf('champs obligatoires') !== -1) ? texteChamps : form.getAttribute('data-erreur-envoi');
          erreur.hidden = false;
        }
      };
      xhr.onerror = function () {
        envoyer.disabled = false;
        erreur.textContent = form.getAttribute('data-erreur-envoi');
        erreur.hidden = false;
      };
      xhr.send(new FormData(form));
    });
  }
})();
