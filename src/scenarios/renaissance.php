<?php
declare(strict_types=1);

/*
 * Scénario Renaissance : « Le Dernier Carnaval des Moretti ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Renaissance',
    'players' => '4 à 10 joueurs',
    'name'    => 'Le Dernier Carnaval des Moretti',
    'pitch'   => "Venise, février 1526, dernière nuit du Carnaval. Le riche marchand d’épices Bartolomeo Moretti donne un bal masqué dans son palais du Grand Canal. On y vient pour danser, conclure des affaires et régler de vieux comptes. Peu avant minuit, le maître de maison est retrouvé mort dans son cabinet. La lagune est prise dans le brouillard, aucune gondole ne part avant l’aube. L’un des masques cache un assassin.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : Ser Bartolomeo Moretti, marchand d’épices très riche, avare et rancunier. Il a passé la soirée à recevoir ses invités un par un dans son cabinet, à l’étage. Il y a été pris de vomissements vers 23h15 et il est mort peu avant minuit. Le brouillard empêche toute gondole de partir : personne ne quitte le palais avant l’aube.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il n’est pas venu au bal : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : masques de carnaval, bougies, musique baroque ou Renaissance.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente masqué, en personnage. Le maître de jeu lit le pitch, puis annonce la mort de Bartolomeo.
2. Premier tour d’enquête (40 min) : discussions libres. On peut retirer son masque quand on veut… ou jamais.
3. Révélation (5 min) : le maître de jeu annonce qu’on a trouvé des traces de poudre jaune vif au fond de la coupe de Bartolomeo, et que ses lèvres étaient tachées de jaune.
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : on découvre que le registre secret de Bartolomeo, son « livre noir » où il notait les secrets de chacun, a une page arrachée.
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les annonces au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

Le tueur : Maestro Tommaso Lanza, le peintre qui faisait le portrait de Bartolomeo.

Le mobile : Tommaso a peint, il y a trois ans, un faux tableau d’un grand maître, vendu très cher à une grande famille de Venise. Bartolomeo l’a découvert et le faisait chanter : il exigeait de nouveaux faux, gratuitement, et menaçait de le dénoncer au Conseil des Dix, ce qui l’aurait mené en prison ou à la mort. Ce soir, Bartolomeo lui a annoncé qu’il le dénoncerait quand même.

Le moyen : l’orpiment, un pigment jaune vif à base d’arsenic que les peintres utilisent.
- 22h30 : dernière séance de pose dans le cabinet. Bartolomeo s’absente quelques minutes. Tommaso verse l’orpiment broyé dans la coupe de vin épicé posée près du chevalet.
- Il arrache ensuite la page du livre noir qui le concerne, cachée dans le bureau.
- 22h50 : en sortant, il essuie la poudre jaune de ses doigts. Alvise le voit.

Les preuves (connues des personnages indispensables) :
- Marco, l’intendant : il a servi la coupe à 22h25 et l’a laissée près du chevalet. Personne d’autre n’est entré avant 23h, quand Bartolomeo a demandé de l’aide en vomissant.
- Alvise : a vu Tommaso s’essuyer les doigts tachés de jaune vif avec un mouchoir, en sortant du cabinet.
- Lucrezia : sait que Bartolomeo tenait un livre noir, et qu’une page commençait par « T. L. – le tableau du palais… ».
- Révélations : poudre jaune dans la coupe (orpiment), page arrachée du livre noir.

Les fausses pistes : Lucrezia (mariage malheureux, amant), Alvise (dette), Nicolò (jeu, héritage), Caterina (a vendu de la mort-aux-rats), Ginevra (poèmes satiriques), Yusuf (cargaison disparue), Piero (le luthiste qui a tout vu… ou presque).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Maestro Tommaso Lanza',
            'essential' => true,
            'killer' => true,
            'presentation' => "Peintre de talent, très demandé par les grandes familles de Venise. Ce soir, tu terminais le portrait de Bartolomeo Moretti dans son cabinet.",
            'backstory' => "Il y a trois ans, criblé de dettes, tu as peint un faux tableau d’un grand maître, vendu très cher à une puissante famille. Bartolomeo l’a découvert. Depuis, il te fait chanter : tu peins pour lui des copies gratuites qu’il revend. Ce soir, pendant la dernière séance de pose, il t’a annoncé qu’il allait quand même te dénoncer au Conseil des Dix, pour le plaisir de te voir tomber.",
            'relationships' => "Lucrezia Moretti : l’épouse de Bartolomeo. Tu as fait son portrait l’an dernier. Elle sait beaucoup de choses sur son mari.\nAlvise Corradin : le banquier. Il était dans le couloir quand tu es sorti du cabinet.\nMarco Benin : l’intendant. Il a servi le vin pendant la séance de pose.\nCaterina Vescovi (si présente) : l’apothicaire qui te vend tes pigments.",
            'secrets' => "C’est toi qui as tué Bartolomeo.\n- 22h30 : pendant la séance de pose, il est sorti quelques minutes. Tu as versé de l’orpiment broyé, un pigment jaune vif à base d’arsenic, dans sa coupe de vin épicé posée près de ton chevalet.\n- Puis tu as fouillé son bureau et arraché la page de son « livre noir » qui te concernait. Elle est cachée dans ta manche.\n- 22h50 : en sortant, tu t’es essuyé les doigts tachés de jaune avec un mouchoir. Alvise passait dans le couloir.",
            'objectives' => "Ne pas être démasqué.\nTe débarrasser de la page arrachée et du mouchoir taché.\nFaire accuser Caterina (elle vend des poisons) ou Lucrezia (elle détestait son mari).\nExpliquer les taches jaunes : « c’est ma peinture, évidemment ».",
            'outfit' => "Tenue d’artiste : chemise ample, pourpoint ouvert, béret, tablier taché de peinture.",
            'outfit_colors' => "Brun, ocre, avec des taches de peinture jaune. Un pinceau derrière l’oreille.",
            'outfit_simple' => "Une chemise blanche ample, un béret et quelques taches de peinture.",
        ],
        [
            'name' => 'Lucrezia Moretti',
            'essential' => true,
            'killer' => false,
            'presentation' => "Épouse de Bartolomeo, fille d’une famille noble mais ruinée. Belle, cultivée, tu tiens ce palais d’une main ferme.",
            'backstory' => "Ta famille t’a mariée à Bartolomeo pour son argent, il y a dix ans. Il te méprise et te surveille. Tu aimes en secret un autre homme, et tu rêves de liberté.",
            'relationships' => "Tommaso Lanza : le peintre qui a fait ton portrait. Vous avez parlé d’art pendant des heures ; il te semblait triste et inquiet.\nAlvise Corradin : le banquier de ton mari, qui te fait la cour.\nMarco Benin : l’intendant, ton allié dans cette maison.\nNicolò Moretti (si présent) : le fils d’un premier mariage de Bartolomeo. Il te déteste.",
            'secrets' => "Bartolomeo tenait un registre secret, son « livre noir », où il notait les secrets de chacun pour les faire chanter. Il le cachait dans le double fond de son bureau.\nTu l’as feuilleté en cachette le mois dernier. Une page commençait par « T. L. – le tableau du palais… », la suite était trop longue à lire. Une autre parlait des dettes d’Alvise.\nTu as dit à ton amant, la semaine dernière : « Un jour, je le tuerai. »",
            'objectives' => "Ne pas être accusée : tu as un mobile évident.\nRécupérer le livre noir avant que d’autres ne le lisent : ton amant y figure sûrement.\nDécouvrir la vérité, et enfin vivre libre.",
            'outfit' => "Robe Renaissance à manches bouffantes ou costume de velours, masque de carnaval doré.",
            'outfit_colors' => "Pourpre ou bleu profond, perles, voile ou résille dans les cheveux.",
            'outfit_simple' => "Une robe ou une tenue longue et un masque.",
        ],
        [
            'name' => 'Alvise Corradin',
            'essential' => true,
            'killer' => false,
            'presentation' => "Banquier vénitien, prêteur de Bartolomeo pour ses voyages d’épices. Affable, généreux en apparence, redoutable en affaires.",
            'backstory' => "Une mauvaise spéculation sur des navires t’a ruiné en secret. Tu dois une somme énorme à Bartolomeo, et il exigeait d’être remboursé avant Pâques. Tu fais aussi la cour à son épouse.",
            'relationships' => "Lucrezia Moretti : tu l’aimes, ou tu aimes sa fortune, tu ne sais plus très bien.\nTommaso Lanza : le peintre. Tu l’as croisé ce soir à la sortie du cabinet.\nMarco Benin : l’intendant, qui t’a fait attendre une heure à la porte du cabinet.\nYusuf al-Hakim (si présent) : le marchand d’Alexandrie, associé de Bartolomeo.",
            'secrets' => "Vers 22h50, tu attendais dans le couloir pour parler à Bartolomeo de ta dette. Tu as vu Tommaso sortir du cabinet en s’essuyant vivement les doigts avec un mouchoir. Ses doigts étaient tachés d’un jaune très vif, pas comme de la peinture ordinaire. Il a sursauté en te voyant.\nTu n’as finalement pas pu voir Bartolomeo : Marco t’a dit qu’il ne recevait plus.\nTa ruine : si on l’apprend, tu es fini à Venise.",
            'objectives' => "Cacher ta ruine.\nRécupérer la reconnaissance de dette que Bartolomeo gardait dans son cabinet.\nConquérir Lucrezia, maintenant qu’elle est veuve.",
            'outfit' => "Riche manteau de banquier, chaîne d’or, chapeau à plume, masque noir.",
            'outfit_colors' => "Noir et or, bagues à chaque doigt, bourse à la ceinture.",
            'outfit_simple' => "Une tenue noire, un collier doré et un masque.",
        ],
        [
            'name' => 'Marco Benin',
            'essential' => true,
            'killer' => false,
            'presentation' => "Intendant du palais Moretti depuis vingt ans. Tu sais tout ce qui se passe entre ces murs, et tu ne dis rien… sauf si on te le demande bien.",
            'backstory' => "Bartolomeo t’a sorti de la misère enfant, mais il te traite comme un meuble. Tu veilles sur Lucrezia comme sur ta propre fille.",
            'relationships' => "Lucrezia Moretti : ta maîtresse de maison, que tu protèges.\nTommaso Lanza : le peintre. Tu lui as ouvert la porte du cabinet à 22h20 pour la dernière séance de pose.\nAlvise Corradin : le banquier. Tu l’as éconduit vers 23h, sur ordre.\nPiero (si présent) : le joueur de luth, ton neveu.",
            'secrets' => "À 22h25, tu as servi à Bartolomeo sa coupe de vin épicé, qu’il a posée près du chevalet du peintre. Entre 22h20 et 23h, personne d’autre que Tommaso et Bartolomeo n’est entré dans le cabinet : tu gardais la porte. Bartolomeo est sorti quelques minutes vers 22h30, par la petite porte vers ses appartements.\nÀ 23h, Bartolomeo t’a appelé : il vomissait, ses lèvres étaient tachées de jaune. Tu as cru à une indigestion.\nTu as volé des chandeliers d’argent au fil des années pour aider ta sœur.",
            'objectives' => "Protéger Lucrezia de tout soupçon.\nQue personne ne découvre tes petits vols.\nFaire éclater la vérité : tu dois bien ça à ton maître, malgré tout.",
            'outfit' => "Livrée d’intendant : tunique sombre boutonnée, trousseau de clés à la ceinture.",
            'outfit_colors' => "Gris et bordeaux, gants blancs, un plateau ou une carafe à la main.",
            'outfit_simple' => "Une tenue sombre et un trousseau de clés.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Caterina Vescovi',
            'essential' => false,
            'killer' => false,
            'presentation' => "Apothicaire réputée du Rialto. On vient chez toi pour des remèdes, des parfums, des pigments… et parfois pour des choses moins avouables.",
            'backstory' => "Tu fournis les épices de Bartolomeo en remèdes et les peintres en pigments. Bartolomeo voulait racheter ta boutique pour y installer un comptoir.",
            'relationships' => "Tommaso Lanza : un bon client. Il t’a acheté de l’orpiment le mois dernier, une grosse quantité.\nLucrezia Moretti : elle t’a acheté de la mort-aux-rats il y a deux semaines.",
            'secrets' => "Tu sais reconnaître un empoisonnement à l’arsenic : vomissements, et si c’est de l’orpiment, des traces jaunes.\nTu as vendu de la mort-aux-rats à Lucrezia (elle a dit : « pour la cave »).\nTu as vendu de l’orpiment à Tommaso : « pour un grand tableau », a-t-il dit.",
            'objectives' => "Ne pas être accusée : on se méfie toujours de l’apothicaire.\nGarder ta boutique.\nVendre tes informations au meilleur prix.",
            'outfit' => "Robe ou tenue sobre, tablier aux nombreuses poches, sacoche de fioles.",
            'outfit_colors' => "Vert sombre, brun. Petites fioles et herbes séchées à la ceinture.",
            'outfit_simple' => "Une tenue sombre avec un tablier et quelques petites bouteilles.",
        ],
        [
            'name' => 'Nicolò Moretti',
            'essential' => false,
            'killer' => false,
            'presentation' => "Fils d’un premier mariage de Bartolomeo. Joueur, fêtard, charmeur, tu vis au-dessus de tes moyens.",
            'backstory' => "Ton père menaçait de te déshériter à cause de tes dettes de jeu. Tu es venu ce soir le supplier une dernière fois.",
            'relationships' => "Lucrezia Moretti : ta belle-mère, à peine plus âgée que toi. Tu la crois intéressée.\nGinevra Sartori (si présente) : la poétesse dont tu es fou.",
            'secrets' => "Tu dois 2 000 ducats à des gens dangereux.\nÀ 22h, tu t’es disputé avec ton père dans l’escalier, devant témoins.\nTu as volé une bague dans le coffret de Lucrezia ce soir.",
            'objectives' => "Hériter, et vite.\nTrouver de l’argent avant l’aube.\nSéduire Ginevra.",
            'outfit' => "Pourpoint flamboyant, collants ou chausses, cape et masque à plumes.",
            'outfit_colors' => "Rouge et or, plumes, dés à jouer dans la poche.",
            'outfit_simple' => "Une chemise colorée, une cape ou un foulard et un masque.",
        ],
        [
            'name' => 'Ginevra Sartori',
            'essential' => false,
            'killer' => false,
            'presentation' => "Poétesse à la langue acérée, célèbre dans les salons vénitiens. Tes vers font rire… et trembler.",
            'backstory' => "Bartolomeo t’a payée pour écrire un poème à sa gloire. Tu as écrit en secret un poème satirique qui le ridiculise, déjà lu dans plusieurs salons.",
            'relationships' => "Nicolò Moretti : il te fait la cour, et ça t’amuse.\nTommaso Lanza : un ami artiste. Tu l’as trouvé nerveux toute la soirée.",
            'secrets' => "Ton poème satirique révèle que Bartolomeo « a plus de secrets que d’épices ». Il l’a appris ce soir et t’a menacée.\nVers 22h55, tu as vu Tommaso jeter quelque chose dans un brasero du salon. Ça ressemblait à un mouchoir.",
            'objectives' => "Que ton poème ne te vaille pas d’être accusée.\nFaire de cette nuit un poème inoubliable.\nDécouvrir les secrets du livre noir.",
            'outfit' => "Tenue raffinée et un peu excentrique, plume d’écriture à la main.",
            'outfit_colors' => "Bleu et argent, encre sur les doigts, couronne de laurier.",
            'outfit_simple' => "Une tenue élégante et un carnet avec une plume.",
        ],
        [
            'name' => 'Yusuf al-Hakim',
            'essential' => false,
            'killer' => false,
            'presentation' => "Marchand d’Alexandrie, associé de Bartolomeo dans le commerce des épices. Courtois, cultivé, tu parles quatre langues.",
            'backstory' => "Une de vos cargaisons de poivre a disparu le mois dernier. Tu soupçonnes Bartolomeo de l’avoir revendue en secret pour te voler ta part.",
            'relationships' => "Alvise Corradin : le banquier. Tu sais qu’il a perdu beaucoup sur les navires cet hiver.\nCaterina Vescovi : l’apothicaire, à qui tu vends des épices rares.",
            'secrets' => "Tu as la preuve que Bartolomeo t’a volé : une lettre d’un acheteur de Gênes.\nTu sais qu’Alvise est ruiné.",
            'objectives' => "Récupérer ta part de la cargaison auprès des héritiers.\nRester au-dessus de tout soupçon : un étranger est vite accusé.\nAider à trouver le coupable.",
            'outfit' => "Longue robe de marchand, ceinture large, turban ou bonnet brodé.",
            'outfit_colors' => "Safran, indigo, bijoux en cuivre, un petit sac d’épices odorantes.",
            'outfit_simple' => "Une tunique longue, une ceinture en tissu et un foulard.",
        ],
        [
            'name' => 'Piero',
            'essential' => false,
            'killer' => false,
            'presentation' => "Joueur de luth engagé pour le bal. On ne te remarque pas, et c’est pour ça que tu vois tout.",
            'backstory' => "Tu es le neveu de Marco l’intendant. Tu rêves d’être musicien à la cour d’un prince.",
            'relationships' => "Marco Benin : ton oncle.\nNicolò Moretti : il t’a promis une place si tu jouais à ses fêtes.",
            'secrets' => "Vers 22h30, en jouant près de la fenêtre, tu as vu Bartolomeo traverser la galerie vers ses appartements, puis revenir dix minutes plus tard.\nTu as entendu Bartolomeo crier dans le cabinet vers 22h40 : « Le Conseil des Dix saura tout, peintre ! »",
            'objectives' => "Monnayer ce que tu as entendu… ou le dire au bon moment.\nNe pas mettre ton oncle en difficulté.\nJouer jusqu’à l’aube.",
            'outfit' => "Tenue de musicien : chemise à lacets, gilet, luth ou guitare.",
            'outfit_colors' => "Couleurs gaies, rubans, masque simple.",
            'outfit_simple' => "Une chemise à lacets ou à col ouvert, et un instrument si tu en as un.",
        ],
        [
            'name' => 'Isotta Grimani',
            'essential' => false,
            'killer' => false,
            'presentation' => "Agent masqué du Conseil des Dix, la redoutable police secrète de Venise. Officiellement, tu es une simple invitée.",
            'backstory' => "Le Conseil enquête sur un faux tableau vendu à une grande famille. Une lettre anonyme accusait Bartolomeo de connaître le faussaire.",
            'relationships' => "Tout le monde, sans que personne le sache.\nAlvise Corradin : tu surveilles ses dettes pour le Conseil.",
            'secrets' => "Tu es là pour démasquer le faussaire, pas l’assassin… à moins que ce soit le même.\nLa lettre anonyme était signée « B. » : Bartolomeo comptait dénoncer quelqu’un ce soir même.",
            'objectives' => "Découvrir l’identité du faussaire.\nNe révéler ta fonction qu’en dernier recours.\nRamener un coupable au Conseil avant l’aube.",
            'outfit' => "Tenue noire élégante, masque intégral blanc (bauta) ou loup noir, cape.",
            'outfit_colors' => "Noir intégral, un seul bijou rouge.",
            'outfit_simple' => "Une tenue toute noire et un masque.",
        ],
    ],
];
