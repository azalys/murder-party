<?php
declare(strict_types=1);

/*
 * Scénario Années folles : « Minuit au Lys Pourpre ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Années folles',
    'players' => '4 à 10 joueurs',
    'name'    => 'Minuit au Lys Pourpre',
    'pitch'   => "Paris, 1926. Le Lys Pourpre, cabaret de Montmartre, fête ses dix ans : jazz, champagne et robes à franges. À 23h30, pendant le grand solo de batterie, Gaston Mercier, le propriétaire, est abattu d’une balle dans son bureau. Personne n’a rien entendu. La police a bouclé le quartier : aucun invité ne sortira avant l’aube.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : Gaston Mercier, 50 ans, propriétaire du Lys Pourpre. Charmeur, généreux en public, maître chanteur en privé. Retrouvé mort à 23h40 dans son bureau, à l’étage, une balle dans le cœur.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il est parti avant le drame : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : jazz des années 20, plumes, perles, coupes de champagne (ou de jus pétillant).

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage. Le maître de jeu lit le pitch, puis annonce la mort de Gaston.
2. Premier tour d’enquête (40 min) : discussions libres.
3. Révélation (5 min) : le commissaire annonce : « Le coup de feu a été tiré à 23h30, pendant le solo de batterie qui couvrait tout. L’arme est un petit revolver de dame, à crosse de nacre. Il a disparu. »
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : on ouvre le coffre de Gaston : un carnet de chantage. Chaque page porte des initiales et une somme. La dernière page a été arrachée.
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les deux révélations au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

La tueuse : Odette Valmont, la chanteuse vedette du Lys Pourpre.

Le mobile : Odette s’appelle en réalité Marthe Brun. En 1919, à Lyon, elle a volé les bijoux d’une riche famille et s’est enfuie à Paris sous un faux nom. Gaston l’a découvert et la faisait chanter depuis deux ans. Ce soir, il exigeait le double, ou il la livrait à la police.

Le moyen :
- 23h25 : pendant le solo de batterie, Odette quitte la scène, monte au bureau.
- 23h30 : elle tire avec son petit revolver à crosse de nacre, couvert par la batterie. Elle arrache la dernière page du carnet de chantage (« M.B. — Lyon 1919 »).
- 23h33 : elle cache le revolver dans la malle à costumes et remonte sur scène pour la fin du morceau.

Les preuves (connues des personnages indispensables) :
- Jules Barral : Odette a quitté la scène à 23h25 pendant le solo, et elle est revenue essoufflée à 23h34.
- Colette Marchand : le revolver à crosse de nacre caché dans la malle à costumes, enveloppé dans un gant d’Odette.
- Henri Delcourt : Gaston tenait un carnet de chantage, et lui a dit ce soir qu’une page « M.B. — Lyon 1919 » allait « lui rapporter le double ».
- Révélations : le revolver de dame, le carnet avec la page arrachée.

Les fausses pistes : Henri (associé menacé en public), Irina (bijoux volés), Max (dettes de jeu), Jo (photos compromettantes), Lili (amoureuse de Gaston), Victor (gigolo ruiné).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Odette Valmont',
            'essential' => true,
            'killer' => true,
            'presentation' => "Chanteuse vedette du Lys Pourpre, la voix la plus célèbre de Montmartre. Élégante, mystérieuse, adulée.",
            'backstory' => "Ton vrai nom est Marthe Brun. En 1919, à Lyon, tu as volé les bijoux de la famille qui t’employait comme femme de chambre, puis tu t’es enfuie à Paris sous un faux nom. Gaston l’a découvert. Depuis deux ans, il te fait chanter.",
            'relationships' => "Jules Barral : ton pianiste et ami fidèle. Il te suit des yeux pendant tout le spectacle.\nColette Marchand : ta costumière. Elle range ta loge et tes malles.\nHenri Delcourt : l’associé de Gaston. Il sait peut-être des choses.\nIrina Volkova (si présente) : elle porte des bijoux qui ressemblent à ceux que tu as volés.",
            'secrets' => "C’est toi qui as tué Gaston.\n- Ce soir, il exigeait le double, ou il te livrait à la police.\n- 23h25 : pendant le solo de batterie, tu as quitté la scène et tu es montée à son bureau.\n- 23h30 : tu as tiré avec ton petit revolver à crosse de nacre, couvert par la batterie. Tu as arraché la dernière page de son carnet de chantage : « M.B. — Lyon 1919 ». Elle est dans ton sac.\n- 23h33 : tu as caché le revolver dans la malle à costumes, enveloppé dans un de tes gants, puis tu es remontée sur scène.",
            'objectives' => "Ne pas être démasquée.\nRécupérer le revolver dans la malle avant qu’on le trouve.\nFaire accuser Henri (il a menacé Gaston devant tout le monde) ou Irina.\nGarder ton vrai nom secret.",
            'outfit' => "Robe de soirée à franges ou à paillettes, longs gants, bandeau à plume dans les cheveux.",
            'outfit_colors' => "Noir et argent, long collier de perles, fume-cigarette (sans cigarette), rouge à lèvres foncé.",
            'outfit_simple' => "Une robe noire, un collier de perles fantaisie et un bandeau dans les cheveux.",
        ],
        [
            'name' => 'Jules Barral',
            'essential' => true,
            'killer' => false,
            'presentation' => "Pianiste de l’orchestre du Lys Pourpre. Doux, rêveur, tu joues comme personne.",
            'backstory' => "Tu es secrètement amoureux d’Odette depuis le premier jour. Gaston te payait mal et menaçait de te remplacer par un pianiste américain.",
            'relationships' => "Odette Valmont : la chanteuse. Tu l’aimes sans le lui avoir dit.\nColette Marchand : ta meilleure amie, la costumière.\nHenri Delcourt : l’associé de Gaston. Il te doit trois mois de salaire.\nMax Lambert (si présent) : le videur, un brave type.",
            'secrets' => "À 23h25, pendant le solo de batterie, Odette a quitté la scène par l’escalier de service. Elle n’est revenue qu’à 23h34, essoufflée, juste avant son couplet.\nTu n’as rien dit : tu ne veux pas lui faire de tort.\nTu joues aux courses avec l’argent de la caisse de l’orchestre.",
            'objectives' => "Protéger Odette… tant que tu peux.\nDécouvrir la vérité, même si elle te brise le cœur.\nCacher l’argent de la caisse.",
            'outfit' => "Smoking ou costume trois-pièces, nœud papillon, cheveux gominés.",
            'outfit_colors' => "Noir et blanc, une fleur à la boutonnière, des partitions sous le bras.",
            'outfit_simple' => "Une chemise blanche, un pantalon noir et un nœud papillon.",
        ],
        [
            'name' => 'Colette Marchand',
            'essential' => true,
            'killer' => false,
            'presentation' => "Costumière du Lys Pourpre. Bavarde, maligne, des épingles plein la bouche, tu sais tout des coulisses.",
            'backstory' => "Tu rêves d’ouvrir ta propre maison de couture. Gaston t’avait promis de t’aider à te lancer. Il ne l’a jamais fait.",
            'relationships' => "Odette Valmont : la vedette, capricieuse mais généreuse.\nJules Barral : ton meilleur ami, le pianiste.\nHenri Delcourt : l’associé de Gaston, il te fait peur.\nLili Rose (si présente) : la vendeuse de cigarettes, ta protégée.",
            'secrets' => "À 23h50, en rangeant la malle à costumes, tu as trouvé un petit revolver à crosse de nacre, enveloppé dans un long gant noir. Tu reconnais ce gant : c’est l’un de ceux d’Odette.\nTu as caché le revolver dans ton panier à couture, sans savoir quoi en faire.\nTu as « emprunté » des tissus de luxe au cabaret pour tes propres créations.",
            'objectives' => "Comprendre qui a mis le revolver dans la malle.\nNe pas être accusée en le gardant.\nCacher tes emprunts de tissus.",
            'outfit' => "Robe droite simple, mètre ruban autour du cou, pelote d’épingles au poignet.",
            'outfit_colors' => "Bordeaux ou bleu marine, un béret, des ciseaux de couture à la ceinture.",
            'outfit_simple' => "Une robe ou une jupe simple, un mètre ruban autour du cou et un béret.",
        ],
        [
            'name' => 'Henri Delcourt',
            'essential' => true,
            'killer' => false,
            'presentation' => "Associé de Gaston, bootlegger et homme d’affaires. Costaud, brutal, toujours un cigare aux lèvres.",
            'backstory' => "Tu fournis le cabaret en alcool de contrebande. Gaston voulait te racheter tes parts pour une bouchée de pain. Ce soir, vous vous êtes disputés devant tout le monde.",
            'relationships' => "Odette Valmont : la vedette, la poule aux œufs d’or du cabaret.\nJules Barral : le pianiste, tu lui dois de l’argent.\nColette Marchand : la costumière, elle fouine partout.\nMax Lambert (si présent) : ton homme de main.",
            'secrets' => "Pendant la dispute, tu as crié : « Un de ces soirs, quelqu’un va te faire taire ! »\nÀ 22h, Gaston t’a montré son carnet de chantage en riant. Il a tapoté une page marquée « M.B. — Lyon 1919 » et il a dit : « Celle-là, ce soir, va me rapporter le double. »\nTon secret : tu caches dix caisses de whisky de contrebande dans la cave.",
            'objectives' => "Ne pas être accusé à cause de la dispute.\nRécupérer les parts de Gaston.\nComprendre qui se cache derrière « M.B. ».\nQue la police ne descende pas à la cave.",
            'outfit' => "Costume rayé, chapeau mou (fedora), bretelles, chaussures bicolores.",
            'outfit_colors' => "Gris anthracite et blanc, chaîne de montre, gros cigare.",
            'outfit_simple' => "Un costume ou une veste sombre, des bretelles et un chapeau.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Comtesse Irina Volkova',
            'essential' => false,
            'killer' => false,
            'presentation' => "Aristocrate russe en exil, habituée du Lys Pourpre. Hautaine, nostalgique, couverte de bijoux.",
            'backstory' => "Ruinée par la révolution, tu vends tes bijoux un à un. Certains sont faux. Gaston le savait.",
            'relationships' => "Odette Valmont : elle regarde toujours tes bijoux bizarrement.\nVictor Saint-Clair : ton chevalier servant.",
            'secrets' => "La moitié de tes bijoux sont des copies.\nGaston te faisait payer son silence : tes initiales sont dans son carnet.\nÀ 23h28, depuis le balcon, tu as vu une silhouette en robe noire à franges monter l’escalier de service.",
            'objectives' => "Que personne ne découvre tes faux bijoux.\nRetrouver le carnet de Gaston.\nGarder ton rang.",
            'outfit' => "Robe longue de velours, étole de fourrure (fausse), diadème.",
            'outfit_colors' => "Vert émeraude et or, beaucoup de bijoux, gants longs.",
            'outfit_simple' => "Une robe habillée, une écharpe duveteuse et beaucoup de bijoux fantaisie.",
        ],
        [
            'name' => 'Max Lambert',
            'essential' => false,
            'killer' => false,
            'presentation' => "Ancien boxeur, videur du Lys Pourpre. Grand cœur, gros poings, peu de mots.",
            'backstory' => "Tu as perdu un combat truqué il y a cinq ans. Tu dois encore de l’argent aux parieurs.",
            'relationships' => "Henri Delcourt : ton patron officieux.\nLili Rose : tu la protèges comme une petite sœur.",
            'secrets' => "Tes dettes de jeu : tu en as parlé à Gaston, qui a refusé de t’aider.\nÀ 23h30, tu étais devant la porte d’entrée : personne n’est entré ni sorti du cabaret. Le tueur est forcément encore à l’intérieur.",
            'objectives' => "Trouver de l’argent pour payer tes dettes.\nProtéger Lili.\nProuver que tu n’as pas quitté la porte.",
            'outfit' => "Gilet sans manches, chemise aux manches retroussées, casquette gavroche.",
            'outfit_colors' => "Gris et brun, bretelles, un nez de boxeur (maquillage).",
            'outfit_simple' => "Une chemise, des bretelles et une casquette plate.",
        ],
        [
            'name' => 'Jo Duval',
            'essential' => false,
            'killer' => false,
            'presentation' => "Photographe des nuits parisiennes. Curieux, insolent, ton appareil ne te quitte jamais.",
            'backstory' => "Tu vends des photos compromettantes aux journaux à scandale. Gaston t’en achetait parfois pour faire chanter ses clients.",
            'relationships' => "Victor Saint-Clair : tu as des photos de lui avec plusieurs dames.\nIrina Volkova : tu la soupçonnes de porter du faux.",
            'secrets' => "Tu travaillais avec Gaston pour le chantage.\nSur une photo prise à 23h26, on voit le rideau de scène bouger et une main gantée de noir disparaître dans les coulisses. Tu ne l’as pas encore développée.",
            'objectives' => "Développer ta photo et la vendre au plus offrant.\nNe pas être accusé de complicité de chantage.\nAvoir le scoop de l’année.",
            'outfit' => "Costume trop grand, casquette, appareil photo à soufflet autour du cou.",
            'outfit_colors' => "Beige et brun, carte de presse au chapeau, flash (une lampe torche).",
            'outfit_simple' => "Une veste, une casquette et un vieil appareil photo autour du cou.",
        ],
        [
            'name' => 'Lili Rose',
            'essential' => false,
            'killer' => false,
            'presentation' => "Vendeuse de cigarettes du Lys Pourpre. Pétillante, naïve, tu rêves de monter sur scène.",
            'backstory' => "Gaston t’avait promis un rôle dans la nouvelle revue. Tu croyais qu’il t’aimait.",
            'relationships' => "Max Lambert : ton grand frère de cœur.\nColette Marchand : elle t’a cousu ta première robe de scène.",
            'secrets' => "Tu avais une liaison avec Gaston. Ce soir, il t’a quittée en riant.\nÀ 23h35, en allant pleurer dans les toilettes, tu as entendu quelqu’un ouvrir la malle à costumes dans le couloir.",
            'objectives' => "Cacher ta liaison avec Gaston.\nObtenir enfin ton rôle sur scène.\nSavoir qui a ouvert la malle.",
            'outfit' => "Petite robe courte, plateau à cigarettes autour du cou, chapeau rond.",
            'outfit_colors' => "Rouge et noir, gants courts, nœud dans les cheveux.",
            'outfit_simple' => "Une robe courte, un plateau en carton autour du cou et un nœud dans les cheveux.",
        ],
        [
            'name' => 'Victor Saint-Clair',
            'essential' => false,
            'killer' => false,
            'presentation' => "Dandy, poète et danseur mondain. Charmant, futile, tu vis aux crochets de riches dames.",
            'backstory' => "Tu es ruiné. Gaston te prêtait de l’argent à des taux énormes.",
            'relationships' => "Irina Volkova : ta protectrice actuelle.\nJo Duval : il a des photos de toi qui pourraient te perdre.",
            'secrets' => "Tu dois une fortune à Gaston.\nÀ 23h20, tu as vu Odette mettre quelque chose de lourd dans son sac à main de scène, avec un air grave.",
            'objectives' => "Faire disparaître la reconnaissance de dette chez Gaston.\nRécupérer les photos de Jo.\nSéduire quelqu’un de riche ce soir.",
            'outfit' => "Smoking élégant, écharpe de soie, canne à pommeau.",
            'outfit_colors' => "Noir et blanc, fleur à la boutonnière, cheveux gominés, moustache fine.",
            'outfit_simple' => "Une chemise blanche, une veste sombre et une écharpe blanche.",
        ],
        [
            'name' => 'Docteur Armand Picot',
            'essential' => false,
            'killer' => false,
            'presentation' => "Médecin mondain, client fidèle du Lys Pourpre. Distingué, nerveux, toujours une petite fiole sur toi.",
            'backstory' => "Tu fournis des « remèdes » douteux aux artistes de Montmartre. Gaston le savait.",
            'relationships' => "Odette Valmont : ta patiente, elle dort mal depuis deux ans.\nVictor Saint-Clair : il te doit aussi de l’argent.",
            'secrets' => "Ton commerce de remèdes douteux.\nEn examinant le corps à 23h45, tu as vu un minuscule éclat de nacre sur le tapis, près du bureau.",
            'objectives' => "Ne pas être radié de l’ordre des médecins.\nAider l’enquête… sans parler de ton commerce.\nRetrouver ton carnet de clients.",
            'outfit' => "Costume trois-pièces, lunettes rondes, sacoche de médecin.",
            'outfit_colors' => "Brun et crème, montre à gousset, stéthoscope.",
            'outfit_simple' => "Une chemise, un gilet, des lunettes et un sac à main en cuir comme sacoche.",
        ],
    ],
];
