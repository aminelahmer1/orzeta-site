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
    if (entete) { entete.classList.remove('menu-ouvert'); }
    document.body.style.overflow = '';
  }
  if (menuBouton && menu) {
    menuBouton.addEventListener('click', function () {
      var ouvrir = menu.hidden;
      menu.hidden = !ouvrir;
      menuBouton.setAttribute('aria-expanded', ouvrir ? 'true' : 'false');
      if (entete) { entete.classList.toggle('menu-ouvert', ouvrir); }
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
    var cartes = $$('#recettes-grille .tuile');
    var groupes = $$('.filtre', filtres);
    var actifs = {};
    var iconeFermer = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
    groupes.forEach(function (g) {
      var choisi = $('.filtre-option[aria-pressed="true"]', g);
      actifs[g.getAttribute('data-groupe')] = choisi ? choisi.getAttribute('data-valeur') : 'all';
    });
    var correspond = function (carte, sauf, cle, valeur) {
      return Object.keys(actifs).every(function (k) {
        var v = (k === sauf) ? valeur : actifs[k];
        return v === 'all' || carte.getAttribute('data-' + k) === v;
      });
    };
    var fermer = function (sauf) {
      groupes.forEach(function (g) {
        if (g === sauf) { return; }
        g.classList.remove('ouvert');
        $('.filtre-bouton', g).setAttribute('aria-expanded', 'false');
      });
    };
    var appliquer = function () {
      var n = 0;
      cartes.forEach(function (c) {
        var ok = correspond(c);
        c.classList.toggle('masquee', !ok);
        c.classList.remove('bento-grande', 'bento-droite');
        if (!ok) { return; }
        // rythme « magazine » : une grande photo toutes les 6 recettes, à gauche puis à droite
        if (n % 6 === 0) { c.classList.add('bento-grande'); if (Math.floor(n / 6) % 2) { c.classList.add('bento-droite'); } }
        c.style.setProperty('--d', (n % 6) * 70 + 'ms');
        c.style.animation = 'none'; void c.offsetWidth; c.style.animation = '';
        n++;
      });
      $('#recettes-nombre').textContent = n;
      $('#recettes-vide').hidden = n > 0;
      var resume = $('#filtres-actifs');
      resume.innerHTML = '';
      groupes.forEach(function (g) {
        var cle = g.getAttribute('data-groupe');
        var choisi = null;
        $$('.filtre-option', g).forEach(function (o) {
          var v = o.getAttribute('data-valeur');
          var total = cartes.filter(function (c) { return correspond(c, cle, cle, v); }).length;
          $('.filtre-compte', o).textContent = total;
          o.disabled = (total === 0 && v !== 'all');
          var oui = (v === actifs[cle]);
          o.setAttribute('aria-pressed', oui ? 'true' : 'false');
          if (oui) { choisi = o; }
        });
        g.classList.toggle('actif', actifs[cle] !== 'all');
        if (choisi) { $('.filtre-valeur', g).textContent = choisi.getAttribute('data-libelle'); }
        if (actifs[cle] !== 'all' && choisi) {
          var puce = document.createElement('button');
          puce.type = 'button';
          puce.className = 'puce-active';
          puce.setAttribute('data-groupe', cle);
          puce.innerHTML = '<span></span>' + iconeFermer;
          puce.firstChild.textContent = choisi.getAttribute('data-libelle');
          resume.appendChild(puce);
        }
      });
      $('#filtres-reset').hidden = Object.keys(actifs).every(function (k) { return actifs[k] === 'all'; });
    };
    filtres.addEventListener('click', function (e) {
      var bouton = e.target.closest('.filtre-bouton');
      if (bouton) {
        var g = bouton.closest('.filtre');
        var ouvrir = !g.classList.contains('ouvert');
        fermer(g);
        g.classList.toggle('ouvert', ouvrir);
        bouton.setAttribute('aria-expanded', ouvrir ? 'true' : 'false');
        if (ouvrir) { var sel = $('.filtre-option[aria-pressed="true"]', g); if (sel) { sel.focus(); } }
        return;
      }
      var o = e.target.closest('.filtre-option');
      if (o && !o.disabled) {
        var groupe = o.closest('.filtre');
        actifs[groupe.getAttribute('data-groupe')] = o.getAttribute('data-valeur');
        fermer(null);
        appliquer();
        $('.filtre-bouton', groupe).focus();
        return;
      }
      var p = e.target.closest('.puce-active');
      if (p) { actifs[p.getAttribute('data-groupe')] = 'all'; appliquer(); }
    });
    document.addEventListener('click', function (e) { if (!filtres.contains(e.target)) { fermer(null); } });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') { return; }
      var ouvert = $('.filtre.ouvert', filtres);
      if (ouvert) { fermer(null); $('.filtre-bouton', ouvert).focus(); }
    });
    $('#filtres-reset').addEventListener('click', function () {
      Object.keys(actifs).forEach(function (k) { actifs[k] = 'all'; });
      appliquer();
    });
    appliquer();
  }

  /* 6 bis. Comparatif (mobile) : une gamme à la fois ------------- */
  var cmp = $('.cmp');
  if (cmp) {
    $$('.cmp-onglet').forEach(function (o) {
      o.addEventListener('click', function () {
        cmp.setAttribute('data-actif', o.getAttribute('data-g'));
        $$('.cmp-onglet').forEach(function (x) { x.setAttribute('aria-selected', x === o ? 'true' : 'false'); });
      });
    });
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
