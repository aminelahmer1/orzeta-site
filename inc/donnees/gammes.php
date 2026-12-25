<?php
/* ==== Orzeta — les trois gammes ====
   Textes en français : leurs traductions sont dans inc/lang/*.json.
   Couleurs : fond de la gamme, couleur d'accent et ton (clair/foncé) pour le texte. */

$NUTRITION = [
    ['Énergie', '3389 kJ / 824 kcal'],
    ['Matières grasses', '91,6 g'],
    ['dont acides gras saturés', '13,1 g'],
    ['Glucides', '0 g'],
    ['dont sucres', '0 g'],
    ['Protéines', '0 g'],
    ['Sel', '0 g'],
];

$GAMMES = [
    'sun' => [
        'cle' => 'sun',
        'seo_titre' => "Huile d'olive vierge extra tunisienne douce",
        'seo_desc' => "Sun Signature d'Orzeta : huile d'olive vierge extra tunisienne douce et fruitée, acidité < 0,8 %, extraite à froid. Idéale pour la cuisine de tous les jours.",
        'nom' => 'Sun Signature',
        'court' => 'Sun',
        'devise' => "L'essentiel du quotidien",
        'moment' => "Pour cuisiner",
        'accroche' => "Vous aimez une huile douce ? Sun accompagne toutes vos cuissons, chaque jour, sans hésiter.",
        'fiche' => "Huile d'olive vierge extra — Acidité < 0,8% — Extraction à froid",
        'acidite' => '< 0,8 %',
        'acidite_max' => 0.8,
        'description' => "Une huile d’olive vierge extra douce et équilibrée, aux notes fruitées et florales. Polyvalente et raffinée, idéale pour toute votre cuisine du quotidien.",
        'details' => '',
        'ideal' => "Cuisine de tous les jours : salades composées, poissons grillés, légumes, pâtes, plats mijotés.",
        'usages' => ['Cuisine du quotidien', 'Poissons grillés', 'Légumes', 'Pâtes et mijotés'],
        'caractere' => "Une huile douce et légère, la plus accessible de la gamme — celle qu'on utilise tous les jours, sans hésiter.",
        'citation' => "« Une touche de lumière méditerranéenne dans chaque assiette. »",
        'intensite' => 3,
        'ton' => 'fonce',
        'fond' => '#EA580D',
        'degrade' => 'radial-gradient(90% 80% at 50% 40%, #F47A36 0%, #EA580D 55%, #C9470A 100%)',
        'accent' => '#FCEBD8',
        'recettes' => ['slata-tounsia', 'daurade', 'fenouil-orange'],
    ],
    'grove' => [
        'cle' => 'grove',
        'seo_titre' => "Huile d'olive vierge extra tunisienne intense",
        'seo_desc' => "Grove Signature d'Orzeta : huile d'olive vierge extra tunisienne intense, acidité < 0,5 %, olives de parcelles sélectionnées. Pour salades, assaisonnements et finitions.",
        'nom' => 'Grove Signature',
        'court' => 'Grove',
        'devise' => "L'essentiel à table",
        'moment' => "Pour assaisonner",
        'accroche' => "Vous aimez une huile qui a du caractère ? Grove relève vos salades, votre pain et vos grillades.",
        'fiche' => "Huile d'olive vierge extra — Acidité < 0,5% — Récolte de parcelles sélectionnées — Extraction à froid",
        'acidite' => '< 0,5 %',
        'acidite_max' => 0.5,
        'description' => "Une huile d’olive vierge extra plus intense, au profil structuré et à l’amertume délicate. Idéale pour les salades, les assaisonnements et la finition de vos plats.",
        'details' => '',
        'ideal' => "Salades, vinaigrettes et assaisonnements, légumes grillés, viandes rôties, pain rustique, touches finales.",
        'usages' => ['Salades', 'Vinaigrettes', 'Viandes rôties', 'Pain rustique'],
        'caractere' => "Une huile plus corsée, au caractère affirmé — pour celles et ceux qui aiment qu'une huile se remarque dans l'assiette.",
        'citation' => "« La force du verger, capturée dans chaque goutte. »",
        'intensite' => 4,
        'ton' => 'fonce',
        'fond' => '#153C1F',
        'degrade' => 'radial-gradient(90% 80% at 50% 40%, #2C6440 0%, #153C1F 58%, #0B2412 100%)',
        'accent' => '#EA580D',
        'recettes' => ['poulpe', 'bruschetta', 'agneau'],
    ],
    'organic' => [
        'cle' => 'organic',
        'seo_titre' => "Huile d'olive bio tunisienne vierge extra",
        'seo_desc' => "Organic Signature d'Orzeta : huile d'olive vierge extra bio, 100 % olives tunisiennes (Chemlali, Koroneiki, Arbosana), acidité ≤ 0,3 %, extraite à froid.",
        'nom' => 'Organic Signature',
        'court' => 'Organic',
        'devise' => "L'essentiel bio",
        'moment' => "Pour déguster cru",
        'accroche' => "Vous voulez le meilleur, sans compromis ? Organic, certifiée bio, se savoure crue pour garder tous ses arômes.",
        'fiche' => "Huile d'olive vierge extra multivariétale biologique — Acidité ≤ 0,3% — Extraction à froid",
        'acidite' => '≤ 0,3 %',
        'acidite_max' => 0.3,
        'description' => "Une huile d’olive vierge extra certifiée biologique, au profil pur et authentique. Idéale avec du pain frais ou en touche finale sur vos plats préférés.",
        'details' => "La nature, sans artifice. Huile d'olive vierge extra issue de l'agriculture biologique, obtenue directement du fruit de l'olivier par des procédés exclusivement mécaniques. Assemblage multivariétal (Chemlali, Koroneiki, Arbosana), 100% olives tunisiennes, sans pesticides ni intrants chimiques de synthèse. Extraction à froid (max. 27°C), sans ajout d'eau.",
        'ideal' => "Cuisine premium au quotidien, recettes d'inspiration méditerranéenne, finition de plats — à savourer de préférence crue pour préserver tous ses polyphénols.",
        'usages' => ['Dégustation crue', 'Finition de plats', 'Cuisine méditerranéenne'],
        'caractere' => "Une huile fraîche et pure, issue de l'agriculture biologique. Acidité ≤ 0,3% · Extraction à froid · Conservation 18 à 24 mois.",
        'citation' => "« Rien de superflu. Simplement de l'huile d'olive vierge extra, telle que la nature l'a voulue. »",
        'intensite' => 3,
        'ton' => 'clair',
        'fond' => '#F6EEE2',
        'degrade' => 'radial-gradient(90% 80% at 50% 40%, #FFFDF8 0%, #F6EEE2 55%, #E4D2B6 100%)',
        'accent' => '#153C1F',
        'recettes' => ['caprese', 'houmous', 'tartare-saumon'],
    ],
];

/* Bouteilles disponibles : forme => contenances */
$BOUTEILLES = [
    'marasca' => ['250ml' => '250 ml', '500ml' => '500 ml', '750ml' => '750 ml', '1l' => '1 L'],
    'dorica'  => ['250ml' => '250 ml', '500ml' => '500 ml', '750ml' => '750 ml'],
];

/** Image d'une bouteille (optimisée en WebP, détourée). */
function image_bouteille($gamme, $forme = 'marasca', $taille = '1l') {
    return 'assets/img/' . $gamme . '-' . $forme . '-' . $taille . '.webp';
}
