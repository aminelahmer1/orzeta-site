/* ==========================================================================
   Orzeta — animations du site (chargé sur toutes les pages, après site.js)
   1. Barre de progression de lecture      6. Bandeau défilant réactif au défilement
   2. Titres qui apparaissent mot à mot     7. Boutons « aimantés »
   3. Chiffres qui comptent                 8. Bouteille qui suit la souris (fiches)
   4. Parallaxe des grandes images          9. Images dévoilées au défilement
   5. Accueil : vidéo qui zoome, décors flottants
   Tout est coupé si le visiteur a demandé « moins d'animations ».
   ========================================================================== */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var reduit = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var sourisFine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (reduit) { return; }
  document.documentElement.classList.add('anime');

  var observer = function (elements, fn, options) {
    if (!('IntersectionObserver' in window)) { elements.forEach(fn); return; }
    var io = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (en) { if (en.isIntersecting) { fn(en.target); io.unobserve(en.target); } });
    }, options || { threshold: 0.2, rootMargin: '0px 0px -60px 0px' });
    elements.forEach(function (el) { io.observe(el); });
  };

  /* 1. Barre de progression ------------------------------------------- */
  var entete = $('#entete');
  var barre = null;
  if (entete) {
    barre = document.createElement('span');
    barre.className = 'progression';
    barre.setAttribute('aria-hidden', 'true');
    entete.appendChild(barre);
  }

  /* 2. Titres mot à mot ----------------------------------------------- */
  function decouper(el) {
    var i = 0;
    (function parcourir(noeud) {
      Array.prototype.slice.call(noeud.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var morceaux = n.textContent.split(/(\s+)/);
          var frag = document.createDocumentFragment();
          morceaux.forEach(function (m) {
            if (!m) { return; }
            if (/^\s+$/.test(m)) { frag.appendChild(document.createTextNode(' ')); return; }
            var ext = document.createElement('span'); ext.className = 'mot';
            var int = document.createElement('span'); int.textContent = m;
            int.style.setProperty('--i', i++);
            ext.appendChild(int); frag.appendChild(ext);
          });
          n.parentNode.replaceChild(frag, n);
        } else if (n.nodeType === 1 && n.tagName !== 'BR' && n.tagName !== 'SUP') {
          parcourir(n);
        }
      });
    })(el);
    el.classList.add('mots');
  }
  var titres = $$('.titre-section h2, .banniere h1, .signature-citation, .manifeste-devise, .fiche-texte h1, .page-recette main h1, .page-contact main h1, .page-404 main h1');
  titres.forEach(decouper);
  var heroTitre = $('.hero h1');
  if (heroTitre) {
    heroTitre.classList.remove('apparait', 'apparait-2');
    decouper(heroTitre);
    requestAnimationFrame(function () { heroTitre.classList.add('vu'); });
  }
  observer(titres, function (el) { el.classList.add('vu'); }, { threshold: 0.3 });

  /* 3. Chiffres qui comptent ------------------------------------------ */
  observer($$('.chiffre strong'), function (el) {
    var texte = el.firstChild;
    if (!texte || texte.nodeType !== 3) { return; }
    var cible = parseInt(texte.textContent, 10);
    if (!cible || cible < 2) { el.classList.add('chiffre-pop'); return; }
    var debut = null, duree = 1600;
    (function etape(t) {
      if (!debut) { debut = t; }
      var p = Math.min(1, (t - debut) / duree);
      var v = Math.round(cible * (1 - Math.pow(1 - p, 3)));
      texte.textContent = String(v);
      if (p < 1) { requestAnimationFrame(etape); }
    })(performance.now());
  }, { threshold: 0.6 });

  /* 9. Images dévoilées -------------------------------------------------- */
  var aDevoiler = $$('.chapitre-image, .bienfaits-image, .partenaires-image, .recette-visuel > img');
  aDevoiler.forEach(function (el) { el.classList.add('devoile'); });
  observer(aDevoiler, function (el) { el.classList.add('vu'); }, { threshold: 0.25 });

  /* 4 & 5. Parallaxe, vidéo, décors ------------------------------------- */
  var parallaxes = $$('.banniere > img, .signature-image, .bandeau-image > img, .partenaires-image img')
    .map(function (img) { img.classList.add('parallaxe'); return { el: img, cadre: img.parentElement, vitesse: 0.14 }; });
  var decos = $$('[data-vitesse]').map(function (el) { return { el: el, vitesse: parseFloat(el.getAttribute('data-vitesse')) || 0 }; });
  var hero = $('.hero'), heroVideo = $('.hero-video'), heroContenu = $('.hero-contenu');

  /* 6. Bandeau défilant : accélère quand on fait défiler ----------------- */
  var pistes = $$('.defilant-piste').map(function (p) { return { el: p, anim: p.getAnimations ? p.getAnimations()[0] : null }; });
  var dernierY = window.scrollY, vitesseDefil = 0;

  var enAttente = false;
  function maj() {
    enAttente = false;
    var y = window.scrollY, h = window.innerHeight;
    if (barre) {
      var max = document.documentElement.scrollHeight - h;
      barre.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
    }
    parallaxes.forEach(function (p) {
      var r = p.cadre.getBoundingClientRect();
      if (r.bottom < -100 || r.top > h + 100) { return; }
      var centre = r.top + r.height / 2 - h / 2;
      p.el.style.transform = 'translate3d(0,' + (-centre * p.vitesse).toFixed(1) + 'px,0) scale(1.16)';
    });
    decos.forEach(function (d) {
      var r = d.el.parentElement.getBoundingClientRect();
      if (r.bottom < 0 || r.top > h) { return; }
      d.el.style.translate = '0 ' + ((r.top - h / 2) * d.vitesse).toFixed(1) + 'px';
    });
    if (hero && heroVideo && y < h * 1.2) {
      var k = Math.min(1, y / h);
      heroVideo.style.transform = 'scale(' + (1 + k * 0.12).toFixed(3) + ')';
      if (heroContenu) {
        heroContenu.style.transform = 'translate3d(0,' + (y * 0.28).toFixed(1) + 'px,0)';
        heroContenu.style.opacity = String(Math.max(0, 1 - k * 1.4).toFixed(2));
      }
    }
    vitesseDefil = Math.abs(y - dernierY);
    dernierY = y;
    pistes.forEach(function (p) {
      if (!p.anim) { p.anim = p.el.getAnimations ? p.el.getAnimations()[0] : null; }
      if (p.anim) { p.anim.playbackRate = 1 + Math.min(vitesseDefil / 6, 5); }
    });
  }
  function demander() { if (!enAttente) { enAttente = true; requestAnimationFrame(maj); } }
  window.addEventListener('scroll', demander, { passive: true });
  window.addEventListener('resize', demander);
  // le bandeau revient doucement à sa vitesse normale
  window.setInterval(function () {
    pistes.forEach(function (p) {
      if (p.anim && p.anim.playbackRate > 1) { p.anim.playbackRate = Math.max(1, p.anim.playbackRate * 0.85); }
    });
  }, 120);
  maj();

  if (!sourisFine) { return; }

  /* 7. Boutons aimantés --------------------------------------------------- */
  $$('.bouton, .cmp-bouton, .gs-cta, .hero-defiler').forEach(function (b) {
    b.classList.add('aimant');
    b.addEventListener('pointermove', function (e) {
      var r = b.getBoundingClientRect();
      var dx = e.clientX - (r.left + r.width / 2), dy = e.clientY - (r.top + r.height / 2);
      b.style.translate = (dx * 0.22).toFixed(1) + 'px ' + (dy * 0.32).toFixed(1) + 'px';
    });
    b.addEventListener('pointerleave', function () { b.style.translate = ''; });
  });

  /* 8. Bouteille qui suit la souris (fiches produit) ------------------------ */
  var fiche = $('.fiche'), bouteille = $('.fiche-bouteille');
  if (fiche && bouteille) {
    fiche.addEventListener('pointermove', function (e) {
      var r = fiche.getBoundingClientRect();
      var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
      bouteille.style.transform = 'perspective(900px) rotateY(' + (x * 14).toFixed(2) + 'deg) rotateX(' + (-y * 8).toFixed(2) + 'deg) translateX(' + (x * 16).toFixed(1) + 'px)';
    });
    fiche.addEventListener('pointerleave', function () { bouteille.style.transform = ''; });
  }

  /* Cartes recettes et gammes : légère inclinaison 3D au survol ------------- */
  $$('.carte-recette').forEach(function (c) {
    c.addEventListener('pointermove', function (e) {
      var r = c.getBoundingClientRect();
      var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
      c.style.setProperty('--rx', (-y * 6).toFixed(2) + 'deg');
      c.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
      c.style.setProperty('--mx', ((x + 0.5) * 100).toFixed(1) + '%');
      c.style.setProperty('--my', ((y + 0.5) * 100).toFixed(1) + '%');
      c.classList.add('incline');
    });
    c.addEventListener('pointerleave', function () { c.classList.remove('incline'); });
  });
})();
