/* ==== Orzeta — slider des gammes Sun / Grove / Organic (page Produits) ====
   Adapté du modèle « Smoothie Slider » : volet qui balaye d'un côté à l'autre,
   couches en parallaxe (mot, ombres, bouteille, olives, coins flous),
   onglets avec trait animé, flèches, clavier, glisser du doigt et défilement auto.
   Aucune dépendance. Les textes (devise, bouton) sont dans le HTML pour que la
   traduction FR / EN / AR du site s'y applique normalement. */
(function () {
  'use strict';

  var section = document.getElementById('gammes-slider');
  if (!section) { return; }
  var stage = document.getElementById('gs-stage');

  /* ================================================================
   *  1. DONNÉES
   * ================================================================ */
  var IMG = section.getAttribute('data-images') || 'assets/images/gammes/';
  var LIENS = {};
  try { LIENS = JSON.parse(section.getAttribute('data-liens') || '{}'); } catch (err) {}
  // proportions hauteur / largeur de chaque visuel (pour réserver la place avant chargement)
  var RATIO = { 'olive-verte': 1.25, 'olive-noire': 1.25, 'feuille': 0.25, 'rameau': 0.75, 'goutte': 1.4 };
  var BOUTEILLE = { x: 631, y: 95, w: 178, ratio: 1000 / 254 };

  // pièce : [visuel, x, y, largeur, rotation, miroir, coin flou]
  var GAMMES = [
    {
      cle: 'sun', mot: 'Sun', ton: 'fonce',
      fond: 'radial-gradient(85% 75% at 50% 42%, #F47A36 0%, #EA580D 55%, #C9470A 100%)',
      couleurCta: '#EA580D',
      couleurMot: '#FCEBD8',
      halo: 'radial-gradient(closest-side, rgba(255,222,180,.42), rgba(255,222,180,0))',
      ombre: 'rgba(95,30,0,.38)',
      pieces: [
        ['goutte',      420, 175,  66, -12, 0, 0],
        ['olive-verte', 905, 205, 100,  18, 0, 0],
        ['feuille',     215, 480, 250, -24, 0, 0],
        ['olive-verte',1150, 440, 112, -20, 0, 0],
        ['goutte',      930, 600,  58,  10, 0, 0],
        ['feuille',     960, 470, 210, 150, 0, 0],
        ['olive-verte', -30, 590, 230,   0, 0, 1],
        ['feuille',    1170,  40, 320,  32, 0, 1]
      ]
    },
    {
      cle: 'grove', mot: 'Grove', ton: 'fonce',
      fond: 'radial-gradient(85% 75% at 50% 42%, #2C6440 0%, #153C1F 58%, #0B2412 100%)',
      couleurCta: '#153C1F',
      couleurMot: '#EA580D',
      halo: 'radial-gradient(closest-side, rgba(250,190,120,.30), rgba(250,190,120,0))',
      ombre: 'rgba(0,0,0,.5)',
      pieces: [
        ['olive-noire', 410, 180,  98, -10, 0, 0],
        ['rameau',      880, 165, 300,  -6, 0, 0],
        ['feuille',     210, 470, 250,  22, 1, 0],
        ['olive-noire',1160, 470, 112,  24, 0, 0],
        ['olive-verte', 935, 590,  90, -14, 0, 0],
        ['olive-noire', -30, 600, 230,   0, 0, 1],
        ['feuille',    1170,  40, 320, -28, 0, 1]
      ]
    },
    {
      cle: 'organic', mot: 'Organic', ton: 'clair',
      fond: 'radial-gradient(85% 75% at 50% 42%, #FFFDF8 0%, #F6EEE2 55%, #E4D2B6 100%)',
      couleurCta: '#F6EEE2',
      couleurMot: '#153C1F',
      halo: 'radial-gradient(closest-side, rgba(255,255,255,.75), rgba(255,255,255,0))',
      ombre: 'rgba(80,58,25,.28)',
      pieces: [
        ['rameau',      250, 150, 300,  12, 1, 0],
        ['olive-verte', 920, 210, 100,  16, 0, 0],
        ['feuille',     230, 500, 240, -16, 0, 0],
        ['rameau',     1060, 430, 290,  -8, 0, 0],
        ['olive-verte', 930, 610,  86, -10, 0, 0],
        ['feuille',     -40, 610, 300,  20, 0, 1],
        ['olive-verte',1230,  50, 210,   0, 0, 1]
      ]
    }
  ];

  // ombres au sol : [centre x, centre y, largeur, hauteur]
  var OMBRES = [
    [720, 808, 330, 34]
  ];
  // vitesse de parallaxe par couche : mot, ombres, bouteille, pièces, coins
  var FACTEURS = [0.40, 0.30, 0.15, 0.55, 0.75];
  // courbe de couverture du volet (t -> c), reprise du modèle
  var COUVERTURE = [
    [0.000, 0.000], [0.031, 0.006], [0.134, 0.012], [0.206, 0.023],
    [0.278, 0.047], [0.340, 0.070], [0.412, 0.105], [0.485, 0.158],
    [0.546, 0.246], [0.583, 0.550], [0.620, 0.825], [0.690, 0.900],
    [0.790, 0.940], [0.850, 0.956], [0.930, 0.975], [1.000, 1.000]
  ];
  var DUREE = 970;
  var N = GAMMES.length;

  /* ================================================================
   *  2. OUTILS
   * ================================================================ */
  var px = function (n) { return 'calc(var(--gs-u) * ' + (Math.round(n * 1000) / 1000) + ')'; };
  var borne = function (v, a, b) { return v < a ? a : (v > b ? b : v); };
  var sortieQuad = function (x) { return 1 - (1 - x) * (1 - x); };
  var mouvementReduit = function () {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  };

  function couvertureA(t) {
    if (t <= 0) { return 0; }
    if (t >= 1) { return 1; }
    for (var i = 1; i < COUVERTURE.length; i++) {
      if (t <= COUVERTURE[i][0]) {
        var t0 = COUVERTURE[i - 1][0], c0 = COUVERTURE[i - 1][1], c1 = COUVERTURE[i][1];
        var k = (t - t0) / (COUVERTURE[i][0] - t0);
        return c0 + (c1 - c0) * (k * k * (3 - 2 * k));
      }
    }
    return 1;
  }

  function ouvrirGamme(cle) {
    window.location.href = LIENS[cle] || ('?p=' + cle);
  }

  /* ================================================================
   *  3. CONSTRUCTION DES SCÈNES
   * ================================================================ */
  var scenes = [];

  GAMMES.forEach(function (g) {
    var sec = document.createElement('div');
    sec.className = 'gs-slide';
    sec.style.background = g.fond;
    sec.setAttribute('aria-hidden', 'true');

    var cadre = document.createElement('div');
    cadre.className = 'gs-cadre';

    // mot
    var coucheMot = document.createElement('div');
    coucheMot.className = 'gs-couche';
    var halo = document.createElement('div');
    halo.className = 'gs-halo';
    halo.style.background = g.halo;
    coucheMot.appendChild(halo);
    var mot = document.createElement('div');
    mot.className = 'gs-mot';
    mot.textContent = g.mot;
    mot.style.color = g.couleurMot;
    coucheMot.appendChild(mot);

    // ombres
    var coucheOmbre = document.createElement('div');
    coucheOmbre.className = 'gs-couche';
    OMBRES.forEach(function (o) {
      var d = document.createElement('div');
      d.className = 'gs-ombre';
      d.style.left = px(o[0] - o[2] / 2);
      d.style.top = px(o[1] - o[3] / 2);
      d.style.width = px(o[2]);
      d.style.height = px(o[3]);
      d.style.background = 'radial-gradient(closest-side, ' + g.ombre + ', rgba(0,0,0,0))';
      coucheOmbre.appendChild(d);
    });

    // bouteille
    var coucheBouteille = document.createElement('div');
    coucheBouteille.className = 'gs-couche';
    var b = document.createElement('img');
    b.className = 'gs-bouteille';
    b.src = IMG + g.cle + '-bouteille.webp';
    b.alt = '';
    b.loading = 'lazy';
    b.decoding = 'async';
    b.draggable = false;
    b.style.left = px(BOUTEILLE.x);
    b.style.top = px(BOUTEILLE.y);
    b.style.width = px(BOUTEILLE.w);
    b.style.height = px(BOUTEILLE.w * BOUTEILLE.ratio);
    b.addEventListener('click', function () { if (!aGlisse) { ouvrirGamme(g.cle); } });
    coucheBouteille.appendChild(b);

    // olives, feuilles, gouttes + coins flous
    var couchePieces = document.createElement('div');
    couchePieces.className = 'gs-couche';
    var coucheCoins = document.createElement('div');
    coucheCoins.className = 'gs-couche gs-coin';

    g.pieces.forEach(function (p) {
      var visuel = p[0], w = p[3];
      var boite = document.createElement('div');
      boite.className = 'gs-piece';
      boite.style.left = px(p[1]);
      boite.style.top = px(p[2]);
      boite.style.width = px(w);
      boite.style.height = px(w * RATIO[visuel]);
      if (p[5]) { boite.style.transform = 'scaleX(-1)'; }
      var img = document.createElement('img');
      img.src = IMG + visuel + '.svg';
      img.alt = '';
      img.loading = 'lazy';
      img.decoding = 'async';
      img.draggable = false;
      img.style.setProperty('--gs-r', p[4] + 'deg');
      img.style.setProperty('--gs-dur', (3.4 + Math.random() * 1.8).toFixed(2) + 's');
      img.style.setProperty('--gs-delai', (-Math.random() * 4).toFixed(2) + 's');
      boite.appendChild(img);
      (p[6] ? coucheCoins : couchePieces).appendChild(boite);
    });

    cadre.appendChild(coucheMot);
    cadre.appendChild(coucheOmbre);
    cadre.appendChild(coucheBouteille);
    cadre.appendChild(couchePieces);
    cadre.appendChild(coucheCoins);
    sec.appendChild(cadre);
    stage.appendChild(sec);

    scenes.push({ sec: sec, mot: mot, couches: [coucheMot, coucheOmbre, coucheBouteille, couchePieces, coucheCoins] });
  });

  /* ================================================================
   *  4. ÉCHELLE + TAILLE DU MOT
   * ================================================================ */
  var U = 1, estMobile = false;

  function calculerUnites() {
    var w = section.clientWidth, h = section.clientHeight;
    if (!w || !h) { return false; }
    estMobile = (w <= 820) || (h > w);
    section.classList.toggle('mobile', estMobile);
    h = section.clientHeight;                       // la hauteur change avec la classe mobile
    var haut = estMobile ? 92 : 104;                // place réservée aux onglets
    // Page Produits : l'en-tête transparent est posé sur le slider, on lui réserve sa hauteur
    if (document.body.classList.contains('page-produits')) {
      haut += parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--entete-h')) || 0;
    }
    var bas = estMobile ? 140 : 150;                // place réservée à la devise et au bouton
    U = estMobile
      ? Math.max(0.15, Math.min(w / 600, (h - haut - bas) / 720))
      : Math.max(0.15, Math.min(w / 1440, (h - haut - bas) / 720));
    section.style.setProperty('--gs-u', U + 'px');
    section.style.setProperty('--gs-fy', ((haut - bas) / 2) + 'px');
    return true;
  }

  var canvasMesure = document.createElement('canvas');
  var ctxMesure = canvasMesure.getContext && canvasMesure.getContext('2d');

  function mesurer(texte) {
    if (!ctxMesure) { return null; }
    ctxMesure.font = '700 100px Literata, Georgia, serif';
    var m = ctxMesure.measureText(texte.toUpperCase());
    return {
      largeur: ((m.actualBoundingBoxLeft || 0) + (m.actualBoundingBoxRight || 0)) || m.width || 1,
      capitale: m.actualBoundingBoxAscent || 70,
      asc: m.fontBoundingBoxAscent || 92,
      desc: m.fontBoundingBoxDescent || 26
    };
  }

  function placerMots() {
    var visible = Math.min(1440, section.clientWidth / U);
    var largeurMax = Math.min(1340, visible * 0.94);
    scenes.forEach(function (s, i) {
      var m = mesurer(GAMMES[i].mot) || { largeur: 300, capitale: 70, asc: 92, desc: 26 };
      var F = 430;
      if (m.largeur * F / 100 > largeurMax) { F = largeurMax / m.largeur * 100; }
      var k = F / 100;
      // centre des capitales aligné à mi-hauteur de la bouteille (y ≈ 430)
      var demiInterligne = (F - (m.asc + m.desc) * k) / 2;
      var haut = 430 + (m.capitale * k) / 2 - (demiInterligne + m.asc * k);
      s.mot.style.fontSize = px(F);
      s.mot.style.top = px(haut);
      s.mot.style.letterSpacing = (F < 430 ? '-0.02em' : '0.01em');
    });
  }

  /* ================================================================
   *  5. ONGLETS, DEVISE, BOUTON
   * ================================================================ */
  var onglets = Array.prototype.slice.call(section.querySelectorAll('.gs-onglet'));
  var trait = document.getElementById('gs-trait');
  var devises = Array.prototype.slice.call(section.querySelectorAll('.gs-devise [data-gamme]'));
  var cta = document.getElementById('gs-cta');
  var direct = document.getElementById('gs-direct');

  function majOnglets(index) {
    onglets.forEach(function (o, i) {
      if (i === index) { o.setAttribute('aria-current', 'true'); }
      else { o.removeAttribute('aria-current'); }
    });
    var o = onglets[index];
    if (o && trait) {
      trait.style.width = o.offsetWidth + 'px';
      trait.style.transform = 'translateX(' + o.offsetLeft + 'px)';
    }
  }

  function majTheme(index) {
    var g = GAMMES[index];
    section.setAttribute('data-ton', g.ton);
    if (document.body.classList.contains('page-produits')) { document.body.setAttribute('data-entete', g.ton === 'clair' ? 'encre' : 'blanc'); }
    section.setAttribute('data-gamme', g.cle);
    section.style.setProperty('--gs-fond-cta', g.couleurCta);
    devises.forEach(function (d) { d.classList.toggle('active', d.getAttribute('data-gamme') === g.cle); });
    if (cta) {
      cta.setAttribute('href', LIENS[g.cle] || ('?p=' + g.cle));
      cta.setAttribute('data-gamme', g.cle);
    }
    if (direct) { direct.textContent = g.mot + ' Signature'; }
  }


  /* ================================================================
   *  6. CHANGEMENT DE GAMME
   * ================================================================ */
  var courante = 0;
  var enCours = false;

  function decaler(scene, x) {
    var v = x ? 'translateX(' + x + 'px)' : '';
    scene.couches.forEach(function (c) { c.style.transform = v; });
  }

  function changer(cible, sens) {
    cible = ((cible % N) + N) % N;
    if (enCours || cible === courante) { return; }
    arreterEntree();

    var A = scenes[courante], B = scenes[cible];
    A.sec.classList.add('courante');
    B.sec.classList.add('entrante');
    majOnglets(cible);
    enCours = true;
    var themeFait = false;

    function finir() {
      A.sec.classList.remove('courante');
      B.sec.classList.remove('entrante');
      B.sec.classList.add('courante');
      scenes.forEach(function (s) {
        s.sec.style.clipPath = '';
        s.couches.forEach(function (c) { c.style.transform = ''; });
      });
      if (!themeFait) { majTheme(cible); }
      courante = cible;
      enCours = false;
    }

    if (mouvementReduit()) { finir(); return; }

    var largeurCadre = 1440 * U;
    var t0 = performance.now();

    function etape(now) {
      var t = (now - t0) / DUREE;
      var c = couvertureA(Math.min(t, 1));
      A.sec.style.clipPath = sens > 0
        ? 'inset(0 ' + (c * 100).toFixed(3) + '% 0 0)'
        : 'inset(0 0 0 ' + (c * 100).toFixed(3) + '%)';
      decaler(A, -sens * c * 0.14 * largeurCadre);

      var k = sortieQuad(borne((t - 0.5) / 0.42, 0, 1));
      var base = sens * (1 - k) * largeurCadre;
      B.couches.forEach(function (cc, i) { cc.style.transform = 'translateX(' + (base * FACTEURS[i]) + 'px)'; });

      if (!themeFait && c > 0.5) { majTheme(cible); themeFait = true; }
      if (now - t0 < DUREE) { requestAnimationFrame(etape); } else { finir(); }
    }
    requestAnimationFrame(etape);
  }

  /* ================================================================
   *  7. ENTRÉE (à chaque affichage de la page Produits)
   * ================================================================ */
  var entreeEnCours = false;

  function jouerEntree() {
    if (mouvementReduit()) { return; }
    var largeurCadre = 1440 * U;
    var A = scenes[courante];
    entreeEnCours = true;
    A.couches.forEach(function (c, i) {
      c.style.setProperty('--gs-depuis', (FACTEURS[i] * largeurCadre) + 'px');
      c.style.animation = 'none';
      void c.offsetWidth;
      c.style.animation = 'gsEntree 900ms cubic-bezier(.22,.8,.3,1) both';
    });
    section.classList.remove('pret');
    void section.offsetWidth;
    section.classList.add('pret');
    window.setTimeout(function () {
      if (!entreeEnCours) { return; }
      entreeEnCours = false;
      A.couches.forEach(function (c) { c.style.animation = ''; });
    }, 920);
  }

  function arreterEntree() {
    if (!entreeEnCours) { return; }
    entreeEnCours = false;
    scenes.forEach(function (s) {
      s.couches.forEach(function (c) { c.style.animation = ''; c.style.transform = ''; });
    });
  }

  /* ================================================================
   *  8. INTERACTIONS + DÉFILEMENT AUTOMATIQUE
   * ================================================================ */
  var derniereAction = -1e9;
  var survol = false;
  var dansLaVue = false;
  var aGlisse = false;
  function action() { derniereAction = performance.now(); }

  onglets.forEach(function (o) {
    o.addEventListener('click', function () {
      action();
      var i = Number(o.getAttribute('data-i'));
      if (i === courante || enCours) { return; }
      changer(i, i > courante ? 1 : -1);
    });
  });
  document.getElementById('gs-prec').addEventListener('click', function () { action(); changer(courante - 1, -1); });
  document.getElementById('gs-suiv').addEventListener('click', function () { action(); changer(courante + 1, 1); });

  // flèches du clavier : seulement quand le focus est dans le slider
  section.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') { e.preventDefault(); action(); changer(courante - 1, -1); }
    else if (e.key === 'ArrowRight') { e.preventDefault(); action(); changer(courante + 1, 1); }
  });

  // glisser du doigt / de la souris
  var departX = 0, departY = 0, suivi = false;
  stage.addEventListener('pointerdown', function (e) {
    departX = e.clientX; departY = e.clientY; suivi = true; aGlisse = false;
  });
  window.addEventListener('pointerup', function (e) {
    if (!suivi) { return; }
    suivi = false;
    var dx = e.clientX - departX, dy = e.clientY - departY;
    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
      aGlisse = true;
      window.setTimeout(function () { aGlisse = false; }, 50);
      action();
      if (dx < 0) { changer(courante + 1, 1); } else { changer(courante - 1, -1); }
    }
  });
  window.addEventListener('pointercancel', function () { suivi = false; });

  section.addEventListener('mouseenter', function () { survol = true; });
  section.addEventListener('mouseleave', function () { survol = false; });
  section.addEventListener('focusin', function () { survol = true; });
  section.addEventListener('focusout', function () { survol = false; });

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entrees) {
      dansLaVue = entrees[0].isIntersecting;
    }, { threshold: 0.5 }).observe(section);
  } else {
    dansLaVue = true;
  }

  window.setInterval(function () {
    if (document.visibilityState !== 'visible' || !dansLaVue || survol || enCours) { return; }
    if (!section.offsetParent) { return; }                 // page Produits masquée
    if (mouvementReduit()) { return; }
    if (performance.now() - derniereAction < 8000) { return; }
    changer(courante + 1, 1);
  }, 5000);

  /* ================================================================
   *  9. DÉMARRAGE + REDIMENSIONNEMENT
   * ================================================================ */
  var etaitVisible = false;

  function miseEnPage() {
    var visible = calculerUnites();
    if (!visible) { etaitVisible = false; return; }
    placerMots();
    majOnglets(courante);
    if (!etaitVisible) {
      etaitVisible = true;
      jouerEntree();
    }
  }

  scenes[0].sec.classList.add('courante');
  majTheme(0);

  var rafTaille = null;
  function auRedimensionnement() {
    if (rafTaille) { cancelAnimationFrame(rafTaille); }
    rafTaille = requestAnimationFrame(miseEnPage);
  }
  if ('ResizeObserver' in window) {
    new ResizeObserver(auRedimensionnement).observe(section);
  }
  window.addEventListener('resize', auRedimensionnement);
  window.addEventListener('orientationchange', auRedimensionnement);

  miseEnPage();
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(function () { placerMots(); majOnglets(courante); });
  }
  // libellés d'accessibilité dans la langue du site
  var LIBELLES = {
    fr: ["Nos huiles d'olive", 'Nos gammes', 'Gamme précédente', 'Gamme suivante'],
    en: ['Our olive oils', 'Our ranges', 'Previous range', 'Next range'],
    ar: ['زيوت الزيتون لدينا', 'تشكيلاتنا', 'التشكيلة السابقة', 'التشكيلة التالية']
  };
  function majLibelles() {
    var l = LIBELLES[document.documentElement.getAttribute('lang')] || LIBELLES.fr;
    section.setAttribute('aria-label', l[0]);
    var nav = section.querySelector('.gs-onglets');
    if (nav) { nav.setAttribute('aria-label', l[1]); }
    document.getElementById('gs-prec').setAttribute('aria-label', l[2]);
    document.getElementById('gs-suiv').setAttribute('aria-label', l[3]);
  }
  majLibelles();
  // la langue change aussi la largeur des onglets : on recale le trait
  new MutationObserver(function () {
    majLibelles();
    window.setTimeout(function () { majOnglets(courante); }, 60);
  }).observe(document.documentElement, { attributes: true, attributeFilter: ['lang'] });
})();
