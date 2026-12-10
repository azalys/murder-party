<?php
declare(strict_types=1);

/*
 * Scénario médiéval : « Le Banquet de Haute-Roche ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Médiéval',
    'players' => '4 à 10 joueurs',
    'name'    => 'Le Banquet de Haute-Roche',
    'pitch'   => "Hiver 1350. Le comte Aymeric de Haute-Roche donne un grand banquet dans son château perché pour célébrer la fin de la peste dans ses terres. Jongleurs, chevaliers et dames festoient jusqu’au cœur de la nuit. À minuit, on retrouve le comte au pied de l’escalier de la tour, la nuque brisée. Une chute d’ivrogne, disent certains. La neige a bloqué le pont-levis : personne ne quittera le château avant l’aube.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : le comte Aymeric de Haute-Roche, 55 ans, seigneur dur mais aimé de ses paysans. Veuf remarié, sans enfant légitime. Retrouvé mort à minuit au pied de l’escalier de la tour nord. La neige bloque le pont-levis jusqu’au matin.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il est resté au village : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : bougies, pain, cruches, musique médiévale, une nappe épaisse.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage. Le maître de jeu lit le pitch, puis annonce la mort du comte.
2. Premier tour d’enquête (40 min) : discussions libres.
3. Révélation (5 min) : le médecin du village, appelé en hâte, déclare : « Le comte n’est pas mort de sa chute. Il porte à la tempe la marque d’un coup violent, donné avec un objet lourd, avant d’être poussé dans l’escalier. »
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : on trouve dans la chambre du comte un testament prêt à être scellé demain. Il nomme un héritier inattendu, et un chandelier d’argent manque dans la chapelle.
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les deux révélations au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

La tueuse : Dame Isabeau de Vaucelles, sœur du comte.

Le mobile : Isabeau, veuve sans fortune, comptait sur l’héritage de son frère pour son fils. À 22h, en passant près de la chapelle, elle a entendu le comte confier à Frère Anselme qu’il scellerait demain un testament faisant de Gauthier le fauconnier, son fils caché, l’héritier de Haute-Roche.

Le moyen :
- 22h : Isabeau surprend la confession du comte.
- 23h45 : elle prend un chandelier d’argent dans la chapelle et attend son frère en haut de la tour nord, où il monte chaque nuit regarder ses terres.
- Minuit : elle le frappe à la tempe, puis le pousse dans l’escalier. Sa manche de soie bleue se déchire sur un clou.
- 0h10 : elle rentre dans sa chambre essoufflée et ordonne à Mahaut de brûler la robe. Le chandelier est caché sous son lit.

Les preuves (connues des personnages indispensables) :
- Frère Anselme : la confession du comte à 22h, et la silhouette d’Isabeau près de la chapelle à ce moment-là.
- Gauthier : un lambeau de soie bleue accroché à un clou de l’escalier de la tour.
- Mahaut : Isabeau rentrée à 0h10, essoufflée, manche déchirée, et l’ordre de brûler la robe.
- Révélations : le coup à la tempe, le testament au nom d’un héritier inattendu, le chandelier disparu.

Les fausses pistes : Gauthier (héritier, il a crié contre le comte ce soir), Aliénor (jeune épouse délaissée), Raoul (rival en armes), Hugues (l’intendant voleur), Maître Guillaume (le médecin à la mixture suspecte), Yolande (accusée de sorcellerie).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Dame Isabeau de Vaucelles',
            'essential' => true,
            'killer' => true,
            'presentation' => "Sœur aînée du comte, veuve d’un chevalier mort à la guerre. Pieuse en apparence, fière, tu tiens la maison du château d’une main de fer.",
            'backstory' => "Ton mari t’a laissé des dettes et un fils de quinze ans, Thibaud. Toute ta vie, tu as attendu que ton frère, sans enfant légitime, fasse de Thibaud son héritier. C’était promis. Ce soir, tu as découvert qu’il allait te trahir.",
            'relationships' => "Frère Anselme : le chapelain. Il entend les confessions de tout le château, méfie-toi de lui.\nGauthier le fauconnier : un simple serviteur… que ton frère allait faire seigneur.\nMahaut : ta servante, dévouée et craintive.\nDame Aliénor (si présente) : la jeune épouse du comte, que tu méprises.",
            'secrets' => "C’est toi qui as tué ton frère.\n- 22h : près de la chapelle, tu l’as entendu dire à Frère Anselme qu’il scellerait demain un testament faisant de Gauthier, son fils caché, l’héritier de Haute-Roche.\n- 23h45 : tu as pris un chandelier d’argent dans la chapelle et tu l’as attendu en haut de la tour nord, où il monte chaque nuit.\n- Minuit : tu l’as frappé à la tempe, puis poussé dans l’escalier. Ta manche de soie bleue s’est déchirée sur un clou.\n- 0h10 : tu as ordonné à Mahaut de brûler ta robe. Le chandelier est caché sous ton lit.",
            'objectives' => "Ne pas être démasquée.\nFaire disparaître le testament avant qu’on le lise.\nFaire accuser Gauthier (il a crié contre le comte ce soir) ou Yolande (une sorcière, tout le monde y croira).\nAssurer l’héritage à ton fils.",
            'outfit' => "Longue robe de dame à manches évasées, voile ou guimpe sur les cheveux, ceinture basse.",
            'outfit_colors' => "Bleu profond et gris, une croix ou un chapelet, un trousseau de clés à la ceinture.",
            'outfit_simple' => "Une robe longue sombre et un foulard noué sur les cheveux.",
        ],
        [
            'name' => 'Frère Anselme',
            'essential' => true,
            'killer' => false,
            'presentation' => "Chapelain du château. Doux, savant, tu connais les secrets de chacun par la confession, et tu ne dois en révéler aucun.",
            'backstory' => "Le comte t’a recueilli enfant et t’a fait instruire. Tu lui dois tout. Mais tu as aussi un péché : tu prélèves en cachette sur les dons de la chapelle pour nourrir les pauvres du village.",
            'relationships' => "Dame Isabeau : la sœur du comte, très pieuse. Elle vient prier chaque soir.\nGauthier le fauconnier : tu sais qu’il est le fils caché du comte.\nMahaut : la servante, tu l’as baptisée.\nHugues l’intendant (si présent) : il surveille les comptes de la chapelle de trop près.",
            'secrets' => "À 22h, le comte s’est confessé à toi : il scellerait demain un testament faisant de Gauthier, son fils caché, l’héritier de Haute-Roche.\nPendant cette confession, tu as vu une silhouette de femme en robe bleue s’éloigner de la porte de la chapelle. Tu crois que c’était Dame Isabeau.\nEn rangeant la chapelle à minuit et demi, tu as remarqué qu’un des deux chandeliers d’argent avait disparu.\nTon secret : les dons détournés pour les pauvres.",
            'objectives' => "Trouver la vérité sans trahir le secret de la confession… ou décider qu’un meurtre vaut plus que ce secret.\nProtéger Gauthier.\nCacher les dons détournés.",
            'outfit' => "Bure de moine à capuche, cordelière à la taille, sandales.",
            'outfit_colors' => "Brun ou noir, une croix de bois, un livre de prières.",
            'outfit_simple' => "Un grand pull brun ou une robe de chambre marron, serrée par une corde.",
        ],
        [
            'name' => 'Gauthier le Fauconnier',
            'essential' => true,
            'killer' => false,
            'presentation' => "Fauconnier du comte. Taiseux, fier, à l’aise avec les rapaces bien plus qu’avec les seigneurs.",
            'backstory' => "Ta mère, une lavandière morte de la peste, t’a dit à son dernier souffle que le comte était ton père. Ce soir, tu lui as demandé publiquement de le reconnaître. Il t’a répondu : « Pas ici. Demain. »",
            'relationships' => "Dame Isabeau : la sœur du comte. Elle te regarde comme un chien.\nFrère Anselme : le seul qui ait toujours été bon avec toi.\nMahaut : la servante. Vous vous aimez en secret.\nSire Raoul (si présent) : il t’a humilié devant tous au banquet.",
            'secrets' => "Au banquet, tu as crié au comte : « Vous me devez un nom ! » Tout le monde l’a entendu.\nEn découvrant le corps à minuit et quart, tu as vu un lambeau de soie bleue accroché à un clou de l’escalier de la tour. Tu l’as pris et caché sur toi.\nTu ignores que le comte voulait faire de toi son héritier.",
            'objectives' => "Ne pas être accusé à cause de ta dispute.\nDécouvrir à qui appartient la soie bleue.\nObtenir la vérité sur ta naissance.",
            'outfit' => "Tunique simple, gant de cuir épais sur un bras pour le faucon, ceinture et sacoche.",
            'outfit_colors' => "Vert forêt et brun, une plume de rapace, un gant de cuir.",
            'outfit_simple' => "Une chemise ample, un pantalon brun et un gros gant de jardinage.",
        ],
        [
            'name' => 'Mahaut',
            'essential' => true,
            'killer' => false,
            'presentation' => "Servante de Dame Isabeau. Vive, discrète, tu sais tout ce qui se passe dans les couloirs du château.",
            'backstory' => "Orpheline, élevée au château, tu sers Dame Isabeau depuis dix ans. Elle est dure, mais elle t’a appris à lire. Tu rêves d’épouser Gauthier et de partir loin d’ici.",
            'relationships' => "Dame Isabeau : ta maîtresse. Tu la crains et tu lui dois tout.\nGauthier le fauconnier : ton amour secret.\nFrère Anselme : il t’a baptisée.\nYolande (si présente) : elle t’a vendu un philtre d’amour.",
            'secrets' => "À 0h10, Dame Isabeau est rentrée dans sa chambre essoufflée, la manche de sa robe bleue déchirée. Elle t’a ordonné de brûler la robe dans la cheminée. Tu ne l’as pas encore fait : la robe est cachée dans le coffre à linge.\nTu as vu quelque chose briller sous son lit, comme de l’argent.\nTu as acheté un philtre d’amour à Yolande pour Gauthier.",
            'objectives' => "Décider si tu protèges ta maîtresse ou si tu dis la vérité.\nProtéger Gauthier, que tout le monde soupçonne.\nCacher le philtre d’amour.",
            'outfit' => "Robe simple de servante, tablier, coiffe de lin.",
            'outfit_colors' => "Écru, beige, brun, un trousseau ou un panier à linge.",
            'outfit_simple' => "Une robe ou une jupe longue, un tablier et un foulard blanc sur la tête.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Dame Aliénor',
            'essential' => false,
            'killer' => false,
            'presentation' => "Jeune épouse du comte, mariée il y a un an pour une alliance. Belle, cultivée, malheureuse.",
            'backstory' => "Le comte ne t’a jamais aimée. Tu échanges des lettres d’amour avec Sire Raoul.",
            'relationships' => "Sire Raoul : ton amant secret.\nDame Isabeau : ta belle-sœur, qui te surveille.",
            'secrets' => "Tes lettres d’amour avec Raoul.\nÀ 23h50, en allant retrouver Raoul, tu as entendu des pas légers monter l’escalier de la tour nord. Des pas de femme, avec un froissement de robe.",
            'objectives' => "Garder ton secret.\nNe pas être chassée du château.\nRetrouver tes lettres avant qu’on les lise.",
            'outfit' => "Robe longue élégante, couronne de fleurs ou diadème, cape.",
            'outfit_colors' => "Rouge ou or, bijoux, longue tresse.",
            'outfit_simple' => "Une robe longue de couleur vive et un serre-tête doré.",
        ],
        [
            'name' => 'Sire Raoul de Vervins',
            'essential' => false,
            'killer' => false,
            'presentation' => "Chevalier, champion des tournois. Vaniteux, courageux, couvert de dettes de jeu.",
            'backstory' => "Le comte devait te prêter de l’argent ce soir. Il a refusé devant tout le monde.",
            'relationships' => "Dame Aliénor : tu l’aimes en secret.\nGauthier : un serviteur insolent que tu as humilié au banquet.",
            'secrets' => "Tes dettes et ton amour pour Aliénor.\nTu étais avec Aliénor de minuit moins dix à minuit et demi : vous êtes innocents tous les deux, mais vous ne pouvez pas le dire sans vous perdre.",
            'objectives' => "Protéger Aliénor.\nTrouver de l’argent avant l’aube.\nGarder ton honneur.",
            'outfit' => "Tunique de chevalier avec un blason, cape, épée en bois ou en carton.",
            'outfit_colors' => "Blanc et rouge, un blason (un lion ou une tour) dessiné sur la poitrine.",
            'outfit_simple' => "Un tee-shirt blanc avec un blason dessiné et une cape faite d’une couverture.",
        ],
        [
            'name' => 'Maître Guillaume',
            'essential' => false,
            'killer' => false,
            'presentation' => "Médecin et alchimiste du comte. Savant, bavard, toujours une fiole à la main.",
            'backstory' => "Tu as « guéri » le comte de la peste avec une potion secrète. En vérité, il n’a jamais eu la peste.",
            'relationships' => "Dame Isabeau : elle t’a demandé hier un remède pour dormir.\nYolande : ta rivale, guérisseuse du village.",
            'secrets' => "Ta potion contre la peste est une imposture.\nCe soir, tu as donné au comte un breuvage « pour la digestion ». Tu as peur qu’on t’accuse s’il avait la tête qui tournait.",
            'objectives' => "Prouver que ton breuvage n’y est pour rien.\nCacher ton imposture.\nFaire accuser Yolande de sorcellerie.",
            'outfit' => "Longue robe de savant, chapeau mou, sacoche pleine de fioles.",
            'outfit_colors' => "Noir et violet, des fioles colorées, un parchemin.",
            'outfit_simple' => "Un peignoir sombre, un chapeau et quelques petites bouteilles.",
        ],
        [
            'name' => 'Tibalt le Jongleur',
            'essential' => false,
            'killer' => false,
            'presentation' => "Troubadour et jongleur de passage. Drôle, insolent, tu composes des chansons sur tout le monde.",
            'backstory' => "Tu es en réalité un espion envoyé par un seigneur voisin pour savoir qui héritera de Haute-Roche.",
            'relationships' => "Sire Raoul : tu chantes ses exploits, il te paie mal.\nHugues l’intendant : il te soupçonne.",
            'secrets' => "Tu es un espion.\nÀ 22h, tu as vu Dame Isabeau sortir de l’ombre de la chapelle, pâle comme la mort.",
            'objectives' => "Découvrir qui héritera du château.\nNe pas être démasqué comme espion.\nÉcrire la chanson de ce meurtre.",
            'outfit' => "Habit bariolé, chapeau à grelots, luth ou instrument.",
            'outfit_colors' => "Deux couleurs vives (jaune et rouge), des grelots, des balles à jongler.",
            'outfit_simple' => "Des vêtements de deux couleurs vives et un bonnet à pompon.",
        ],
        [
            'name' => 'Hugues l’Intendant',
            'essential' => false,
            'killer' => false,
            'presentation' => "Intendant du château. Méticuleux, avare, tu comptes chaque pièce et chaque sac de grain.",
            'backstory' => "Tu as volé dans les réserves pendant la peste. Le comte allait vérifier les comptes demain.",
            'relationships' => "Frère Anselme : tu sais qu’il détourne les dons de la chapelle.\nTibalt : un jongleur qui pose trop de questions.",
            'secrets' => "Tes vols dans les réserves.\nÀ minuit et demi, en faisant ta ronde, tu as vu de la lumière sous la porte de Dame Isabeau et senti une odeur de tissu brûlé.",
            'objectives' => "Faire disparaître le livre de comptes.\nSavoir qui héritera, et t’en faire un allié.\nFaire accuser Frère Anselme.",
            'outfit' => "Tunique longue, ceinture avec une bourse et un trousseau de clés, bonnet.",
            'outfit_colors' => "Gris et brun, un registre sous le bras, une plume.",
            'outfit_simple' => "Une chemise longue, une ceinture avec une petite bourse et un cahier.",
        ],
        [
            'name' => 'Yolande',
            'essential' => false,
            'killer' => false,
            'presentation' => "Guérisseuse et marchande d’herbes du village, invitée pour avoir soigné les paysans. On murmure que tu es sorcière.",
            'backstory' => "Le comte t’a protégée des accusations de sorcellerie. Sans lui, on te brûlera peut-être.",
            'relationships' => "Mahaut : tu lui as vendu un philtre d’amour (de l’eau et du miel).\nMaître Guillaume : un charlatan qui veut ta perte.",
            'secrets' => "Tes philtres sont faux : tu soignes avec des plantes, pas avec de la magie.\nTu as soigné la main du comte hier : il t’a dit qu’il avait « enfin trouvé son héritier ».",
            'objectives' => "Ne pas être accusée de sorcellerie.\nTrouver un nouveau protecteur.\nDémasquer Maître Guillaume.",
            'outfit' => "Robe rapiécée, châle, bouquets d’herbes séchées à la ceinture.",
            'outfit_colors' => "Vert mousse, brun, bouquets de lavande ou de thym, un petit sac de toile.",
            'outfit_simple' => "Une jupe longue, un châle et un bouquet d’herbes aromatiques.",
        ],
    ],
];
