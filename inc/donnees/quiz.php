<?php
/* ==== Quiz « Quelle huile pour vous ? » (page Produits) ====
   Chaque réponse donne des points aux gammes ; la gamme qui a le plus de points est proposée.
   En cas d'égalité, l'ordre Sun, Grove, Organic l'emporte. Textes en français, traduits dans inc/lang/*.json. */
$QUIZ = [
    [
        'question' => 'Pour quel usage ?',
        'reponses' => [
            ['Cuisine de tous les jours', ['sun' => 3]],
            ['Salades et assaisonnements', ['grove' => 2, 'organic' => 1]],
            ['Dégustation crue, sur du pain', ['organic' => 2, 'grove' => 1]],
        ],
    ],
    [
        'question' => 'Quel goût préférez-vous ?',
        'reponses' => [
            ['Doux et fruité', ['sun' => 2]],
            ['Frais et pur', ['organic' => 2]],
            ['Intense, avec une légère amertume', ['grove' => 3]],
        ],
    ],
    [
        'question' => 'Le bio, c’est important pour vous ?',
        'reponses' => [
            ['Oui, je privilégie le bio', ['organic' => 3]],
            ['Pas forcément', []],
        ],
    ],
];
/* Pourquoi on recommande chaque huile (affiché avec le résultat) */
$QUIZ_RAISONS = [
    'sun' => "Douce et polyvalente, Sun Signature accompagne toute votre cuisine du quotidien, à cru comme à la cuisson.",
    'grove' => "Corsée et structurée, Grove Signature donne du caractère à vos salades, vinaigrettes et plats rôtis.",
    'organic' => "Certifiée biologique et très fine (acidité ≤ 0,3 %), Organic Signature se savoure crue pour profiter de toute sa fraîcheur.",
];
