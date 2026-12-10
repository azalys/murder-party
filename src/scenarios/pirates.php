<?php
declare(strict_types=1);

/*
 * Scénario pirates : « La Dernière Nuit de l’Albatros ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Pirates',
    'players' => '4 à 10 joueurs',
    'name'    => 'La Dernière Nuit de l’Albatros',
    'pitch'   => "Mer des Caraïbes, 1720. Le navire pirate l’Albatros mouille dans une crique secrète. L’équipage fête la prise d’un galion chargé d’or : rhum, chansons et partage du butin. Au matin, le capitaine Barnabé Lerouge est retrouvé mort dans sa cabine, étranglé avec un cordage. La carte du trésor a disparu. Personne n’a quitté le navire.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : le capitaine Barnabé Lerouge, dit « Main-de-Fer », 50 ans. Craint, rusé, il commande l’Albatros depuis quinze ans. Retrouvé étranglé dans sa cabine. La carte du trésor de l’île aux Ossements a disparu de son coffre.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il dormait ivre dans la cale : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : chants de marins, bougies, pièces d’or en chocolat, jus de fruits en guise de rhum.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage. Le maître de jeu lit le pitch, puis annonce la mort du capitaine.
2. Premier tour d’enquête (40 min) : discussions libres.
3. Révélation (5 min) : le chirurgien du bord annonce : « Le capitaine a été étranglé vers minuit avec un cordage. Le nœud serré autour de son cou est un nœud rare, que peu de marins savent faire. Il s’est débattu : son tueur doit avoir des griffures aux bras. »
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : dans le double fond du coffre du capitaine, une lettre du gouverneur de la Jamaïque : une grâce royale pour Lerouge seul, en échange de l’équipage livré à la marine anglaise dans trois jours.
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les deux révélations au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

La tueuse : Salomé Kerjean, la seconde du capitaine.

Le mobile : Salomé a découvert ce soir la trahison du capitaine : il allait livrer tout l’équipage à la marine anglaise en échange de sa grâce. Elle l’a tué pour sauver l’équipage… et pour prendre la carte du trésor et le commandement du navire.

Le moyen :
- 23h30 : Salomé lit en cachette la lettre du gouverneur dans la cabine du capitaine.
- Minuit : elle l’étrangle avec un cordage, noué avec le « nœud de la vipère », un nœud qu’elle a inventé. Il la griffe aux avant-bras.
- 0h15 : elle sort de la cabine avec la carte roulée dans un étui, et la cache dans la grand-voile.
- Ce soir, elle porte des manches longues pour cacher les griffures.

Les preuves (connues des personnages indispensables) :
- Gros Louis : le nœud autour du cou est le « nœud de la vipère ». Seule Salomé le fait ; elle l’a appris à quelques marins, mais lui n’a jamais su.
- Jacquot : a vu Salomé sortir de la cabine à 0h15 avec un étui à carte sous le bras.
- Isaac Mendès : a soigné le capitaine à 23h ; en soignant Salomé hier, il n’a vu aucune griffure, mais ce soir elle refuse de retrousser ses manches.
- Révélations : le nœud rare et les griffures, la lettre de trahison.

Les fausses pistes : Gros Louis (dispute sur le partage), Lady Catherine (otage qui veut fuir), Diego (capitaine rival), Marie-Galante (prophétie de mort), Ned (espion de la marine), Rosalie (dettes du capitaine).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Salomé Kerjean',
            'essential' => true,
            'killer' => true,
            'presentation' => "Seconde de l’Albatros. Bretonne, intrépide, respectée par l’équipage. Tu rêves de commander ton propre navire.",
            'backstory' => "Le capitaine t’a recueillie à quinze ans, quand tu t’es enfuie d’un couvent de Saint-Malo. Tu lui devais tout. Ce soir, tu as découvert qu’il allait vous trahir tous.",
            'relationships' => "Gros Louis : le maître d’équipage. Tu lui as appris à naviguer, pas à faire tes nœuds.\nJacquot : le mousse, il te suit partout comme un chiot.\nIsaac Mendès : le chirurgien, il remarque tout.\nDiego Alvarado (si présent) : un capitaine espagnol rival, qui te fait des propositions.",
            'secrets' => "C’est toi qui as tué le capitaine Lerouge.\n- 23h30 : dans sa cabine, tu as lu en cachette une lettre du gouverneur de la Jamaïque. Il allait livrer tout l’équipage à la marine anglaise contre sa grâce.\n- Minuit : tu l’as étranglé avec un cordage, noué avec le « nœud de la vipère », le nœud que tu as inventé. Il t’a griffé les avant-bras.\n- 0h15 : tu es sortie avec la carte du trésor dans un étui, et tu l’as cachée dans la grand-voile.\n- Tu portes des manches longues pour cacher les griffures.",
            'objectives' => "Ne pas être démasquée.\nPrendre le commandement de l’Albatros.\nFaire accuser Gros Louis (il s’est disputé avec le capitaine) ou Ned.\nSi tu es découverte : révéler la trahison du capitaine pour retourner l’équipage.",
            'outfit' => "Chemise ample à manches longues, gilet, pantalon dans des bottes, bandeau ou tricorne.",
            'outfit_colors' => "Noir et rouge sang, ceinture large, sabre (en carton), boucles d’oreilles.",
            'outfit_simple' => "Une chemise blanche à manches longues, un pantalon noir et un foulard rouge sur la tête.",
        ],
        [
            'name' => 'Gros Louis',
            'essential' => true,
            'killer' => false,
            'presentation' => "Maître d’équipage de l’Albatros. Énorme, bruyant, le cœur sur la main et le poing facile.",
            'backstory' => "Tu navigues avec le capitaine depuis dix ans. Ce soir, vous vous êtes battus pour le partage : il voulait garder la moitié de l’or.",
            'relationships' => "Salomé Kerjean : la seconde, tu l’admires.\nJacquot : le mousse, ton protégé.\nIsaac Mendès : le chirurgien, il t’a recousu cent fois.\nRosalie Tavernier (si présente) : tu lui dois de l’argent.",
            'secrets' => "Pendant la dispute, tu as crié au capitaine : « Je vais t’étrangler de mes mains ! » Tout l’équipage l’a entendu.\nEn découvrant le corps au matin, tu as reconnu le nœud autour de son cou : c’est le « nœud de la vipère », celui que Salomé a inventé. Elle l’a montré à quelques marins, mais toi, tu n’as jamais réussi à le faire.\nTu as caché trois lingots d’or dans ton hamac.",
            'objectives' => "Ne pas être pendu à la vergue à cause de tes menaces.\nComprendre ce que ce nœud fait autour du cou du capitaine.\nGarder tes lingots.",
            'outfit' => "Marinière, gilet ouvert, pantalon court, foulard sur la tête.",
            'outfit_colors' => "Rayures bleues et blanches, ceinture de corde, tatouages au feutre.",
            'outfit_simple' => "Une marinière ou un tee-shirt rayé et un foulard noué sur la tête.",
        ],
        [
            'name' => 'Jacquot',
            'essential' => true,
            'killer' => false,
            'presentation' => "Mousse de l’Albatros, quatorze ans. Agile, curieux, tu grimpes partout et tu entends tout.",
            'backstory' => "Orphelin du port de Nantes, tu t’es caché à bord il y a deux ans. Le capitaine t’a gardé. Tu rêves de devenir pirate comme Salomé.",
            'relationships' => "Salomé Kerjean : ton héroïne.\nGros Louis : il te protège des autres marins.\nIsaac Mendès : il t’apprend à lire.\nMarie-Galante (si présente) : elle t’a prédit un grand destin.",
            'secrets' => "À 0h15, perché dans les haubans pour regarder les étoiles, tu as vu Salomé sortir de la cabine du capitaine, un étui à carte sous le bras. Elle a regardé autour d’elle, puis elle est montée vers la grand-voile.\nTu as volé une pièce d’or dans le butin.",
            'objectives' => "Décider si tu dénonces ton héroïne.\nNe pas être fouetté pour la pièce volée.\nDevenir un vrai membre de l’équipage.",
            'outfit' => "Chemise trop grande, pantalon court déchiré, pieds nus ou espadrilles.",
            'outfit_colors' => "Beige et brun, foulard autour du cou, une longue-vue.",
            'outfit_simple' => "Une chemise trop grande, un pantacourt et un foulard.",
        ],
        [
            'name' => 'Isaac Mendès',
            'essential' => true,
            'killer' => false,
            'presentation' => "Chirurgien de l’Albatros, ancien médecin de Lisbonne. Calme, cultivé, tu préfères recoudre que te battre.",
            'backstory' => "Tu as fui l’Inquisition au Portugal. Les pirates sont les seuls à t’avoir accueilli sans poser de questions.",
            'relationships' => "Salomé Kerjean : la seconde. Tu l’as soignée hier d’une entaille à la main.\nGros Louis : ton patient le plus fréquent.\nJacquot : ton élève.\nLady Catherine (si présente) : l’otage. Tu la soignes avec plaisir.",
            'secrets' => "À 23h, tu as soigné la main du capitaine : il était nerveux et répétait « Dans trois jours, tout sera réglé ».\nHier, en soignant Salomé, tu as vu ses bras : aucune marque. Ce soir, elle refuse de retrousser ses manches malgré la chaleur.\nTu caches ta vraie religion à l’équipage.",
            'objectives' => "Trouver le tueur grâce à tes observations.\nRester neutre pour ne pas être jeté par-dessus bord.\nCacher ton passé.",
            'outfit' => "Redingote usée, chemise à jabot, lunettes, trousse de chirurgien.",
            'outfit_colors' => "Noir et gris, tablier taché, flacons à la ceinture.",
            'outfit_simple' => "Une chemise blanche, un gilet sombre et des lunettes.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Lady Catherine Ashford',
            'essential' => false,
            'killer' => false,
            'presentation' => "Fille d’un gouverneur anglais, capturée sur le galion. Fière, maligne, tu fais semblant d’être terrifiée.",
            'backstory' => "Le capitaine comptait demander une rançon pour toi. Tu prépares ton évasion.",
            'relationships' => "Isaac Mendès : le seul gentilhomme à bord.\nNed Harlow : tu as reconnu un officier de la marine anglaise.",
            'secrets' => "Tu as reconnu Ned Harlow : c’est un lieutenant de la marine anglaise déguisé.\nÀ minuit, enfermée dans la cabine voisine, tu as entendu un bruit de lutte et une voix de femme murmurer : « Traître. »",
            'objectives' => "T’évader.\nTe servir des secrets des pirates pour négocier.\nNe pas être accusée.",
            'outfit' => "Robe de cour abîmée, corset, cheveux défaits.",
            'outfit_colors' => "Bleu pâle et dentelle blanche, collier de perles, éventail.",
            'outfit_simple' => "Une robe longue claire et un éventail.",
        ],
        [
            'name' => 'Capitaine Diego Alvarado',
            'essential' => false,
            'killer' => false,
            'presentation' => "Capitaine pirate espagnol, invité pour l’alliance. Élégant, beau parleur, dangereux.",
            'backstory' => "Le capitaine Lerouge t’avait promis la moitié du trésor. Tu ne crois pas à cette promesse.",
            'relationships' => "Salomé Kerjean : tu voudrais en faire ta seconde, ou plus.\nMarie-Galante : ta vieille amie de Tortuga.",
            'secrets' => "Tu comptais voler la carte toi-même cette nuit, à 1h. À 0h50, tu as trouvé le coffre déjà vide.",
            'objectives' => "Récupérer la carte du trésor.\nRallier l’équipage à toi.\nSéduire Salomé.",
            'outfit' => "Veste brodée, chemise à jabot, grand chapeau à plume, bottes.",
            'outfit_colors' => "Bordeaux et or, bijoux, moustache, rapière.",
            'outfit_simple' => "Une chemise ample, une veste sombre et un chapeau à plume.",
        ],
        [
            'name' => 'Marie-Galante',
            'essential' => false,
            'killer' => false,
            'presentation' => "Cartomancienne et guérisseuse venue de Tortuga. Énigmatique, tu lis l’avenir dans les cartes et les coquillages.",
            'backstory' => "Le capitaine te consultait avant chaque abordage. Hier, tu lui as prédit la mort.",
            'relationships' => "Jacquot : tu lui as prédit un grand destin.\nDiego Alvarado : ton vieil ami.",
            'secrets' => "Hier, tes cartes ont montré au capitaine « une vipère dans son propre nid ». Il a ri.\nTu as vu Salomé jeter un cordage coupé par-dessus bord à l’aube.",
            'objectives' => "Prouver que ta prophétie était juste.\nNe pas être accusée de sorcellerie.\nAider Jacquot.",
            'outfit' => "Jupe longue colorée, châle, foulard noué, bijoux de coquillages.",
            'outfit_colors' => "Turquoise, orange, colliers de coquillages, jeu de cartes.",
            'outfit_simple' => "Une jupe colorée, un châle et un jeu de cartes.",
        ],
        [
            'name' => 'Ned Harlow',
            'essential' => false,
            'killer' => false,
            'presentation' => "Matelot anglais engagé il y a un mois. Discret, travailleur, un peu trop poli pour un pirate.",
            'backstory' => "Tu es un lieutenant de la marine anglaise infiltré. Tu sais que le capitaine négociait avec le gouverneur.",
            'relationships' => "Lady Catherine : elle t’a reconnu, tu en es sûr.\nGros Louis : il te prend pour un bon gars.",
            'secrets' => "Tu es un espion. Avec la mort du capitaine, la trahison prévue tombe à l’eau.\nTu sais que la marine attendra l’Albatros dans trois jours, au cap des Ossements.",
            'objectives' => "Ne pas être démasqué : on te pendrait.\nFaire échouer l’Albatros au rendez-vous de la marine.\nProtéger Lady Catherine.",
            'outfit' => "Tenue de matelot propre, chemise boutonnée jusqu’en haut, bonnet.",
            'outfit_colors' => "Bleu marine et blanc, un bouton doré de la marine caché dans la poche.",
            'outfit_simple' => "Un pull bleu marine et un bonnet.",
        ],
        [
            'name' => 'Rosalie Tavernier',
            'essential' => false,
            'killer' => false,
            'presentation' => "Tavernière de Tortuga, montée à bord pour vendre son rhum. Gouailleuse, rusée, tu connais tous les pirates des Caraïbes.",
            'backstory' => "Le capitaine te devait une fortune en rhum et en dettes de jeu.",
            'relationships' => "Gros Louis : il te doit aussi de l’argent.\nDiego Alvarado : un client fidèle.",
            'secrets' => "Le capitaine t’avait promis de te payer sur le trésor. Tu as vu Salomé le soir, au bar, lire une lettre en tremblant de colère à 23h40.",
            'objectives' => "Te faire rembourser, par n’importe qui.\nSavoir où est la carte.\nVendre tout ton rhum.",
            'outfit' => "Corset, jupe retroussée, tablier, bandana.",
            'outfit_colors' => "Vert et brun, bouteilles (vides) à la ceinture, grosses boucles d’oreilles.",
            'outfit_simple' => "Une jupe, un tablier et un bandana.",
        ],
        [
            'name' => 'Le Cuistot Bouche-Cousue',
            'essential' => false,
            'killer' => false,
            'presentation' => "Cuisinier de l’Albatros, unijambiste (jambe de bois) et peu bavard. Tu cuisines le meilleur ragoût des sept mers.",
            'backstory' => "Le capitaine t’a sauvé d’un naufrage. Tu étais le seul à qui il faisait confiance… croyais-tu.",
            'relationships' => "Jacquot : ton apprenti aux fourneaux.\nIsaac Mendès : il t’a amputé, tu lui en veux encore un peu.",
            'secrets' => "À 23h50, en apportant un grog au capitaine, tu as trouvé la porte fermée et entendu deux voix : la sienne, furieuse, et celle d’une femme.",
            'objectives' => "Venger le capitaine.\nNe parler qu’au moment le plus utile.\nGarder ta place à bord.",
            'outfit' => "Tablier taché, chemise, bandeau sur un œil, louche à la main.",
            'outfit_colors' => "Blanc sale et brun, cuillère en bois, bandeau noir.",
            'outfit_simple' => "Un tablier de cuisine, un bandeau sur l’œil et une louche.",
        ],
    ],
];
