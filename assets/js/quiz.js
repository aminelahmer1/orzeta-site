/* ==== Quiz « Quelle huile pour vous ? » (page Produits) ====
   Additionne les points des réponses choisies et affiche la gamme gagnante.
   Égalité : l'ordre Sun, Grove, Organic l'emporte. */
(function () {
  var form = document.getElementById('quiz-form');
  if (!form) { return; }
  var erreur = document.getElementById('quiz-erreur');
  var resultats = Array.prototype.slice.call(document.querySelectorAll('.quiz-resultat'));
  var ordre = ['sun', 'grove', 'organic'];

  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var choisis = form.querySelectorAll('input[type=radio]:checked');
    var nbQuestions = form.querySelectorAll('fieldset').length;
    if (choisis.length < nbQuestions) { erreur.hidden = false; return; }
    erreur.hidden = true;
    var points = { sun: 0, grove: 0, organic: 0 };
    Array.prototype.forEach.call(choisis, function (c) {
      var p = JSON.parse(c.getAttribute('data-points') || '{}');
      Object.keys(p).forEach(function (g) { points[g] = (points[g] || 0) + p[g]; });
    });
    var gagnant = ordre.reduce(function (meilleur, g) { return points[g] > points[meilleur] ? g : meilleur; }, ordre[0]);
    form.hidden = true;
    resultats.forEach(function (r) {
      var actif = r.getAttribute('data-g') === gagnant;
      r.hidden = !actif;
      if (actif) {
        r.classList.remove('vu'); void r.offsetWidth; r.classList.add('vu');
        r.focus({ preventScroll: true });
        r.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
  });

  form.addEventListener('change', function () { if (!erreur.hidden && form.querySelectorAll('input:checked').length >= form.querySelectorAll('fieldset').length) { erreur.hidden = true; } });

  resultats.forEach(function (r) {
    r.querySelector('.quiz-refaire').addEventListener('click', function () {
      form.reset();
      resultats.forEach(function (x) { x.hidden = true; });
      form.hidden = false;
      form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
})();
