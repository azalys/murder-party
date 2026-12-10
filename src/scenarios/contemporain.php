<?php
declare(strict_types=1);

/*
 * Scénario contemporain : « Dernière cuvée au Domaine des Saules ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Contemporain',
    'players' => '4 à 10 joueurs',
    'name'    => 'Dernière cuvée au Domaine des Saules',
    'pitch'   => "Bourgogne, un samedi d’orage. Édouard Vasseur, propriétaire du Domaine des Saules, fête ses 60 ans et réunit ses proches pour une annonce qui doit tout changer. Au dessert, il lève son verre de la mythique cuvée 1974… et s’effondre. La route est coupée, la police n’arrivera qu’au matin. Le coupable est parmi vous.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : Édouard Vasseur, 60 ans, propriétaire du Domaine des Saules, un vignoble de Bourgogne. Il a annoncé ce soir, à 20h30, qu’il vendait le domaine. À 22h, il a porté un toast avec la cuvée 1974, puis il a fait un malaise. Il est mort à 22h45. L’orage a coupé la route : les secours arriveront demain matin.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce simplement au début qu’il était absent ce soir-là : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage, sans dévoiler ses secrets. Le maître de jeu lit le pitch, puis annonce la mort d’Édouard.
2. Premier tour d’enquête (40 min) : discussions libres, en petits groupes. Chacun cherche à atteindre ses objectifs.
3. Révélation (5 min) : le maître de jeu annonce que l’analyse rapide d’un ami médecin, joint par téléphone, parle d’un empoisonnement par un médicament pour le cœur.
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : on retrouve le verre gravé « É.V. » d’Édouard. Seul son verre contenait le poison : la bouteille était saine, tout le monde en a bu.
6. Dernier tour (20 min), puis accusations : chacun écrit sur un papier qui est le coupable et pourquoi.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les annonces ci-dessus au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

Le tueur : Sacha Delorme, maître de chai du domaine.

Le mobile : en 1998, Édouard a racheté pour presque rien les vignes du père de Sacha, ruiné par une dette qu’Édouard avait lui-même provoquée. Le père de Sacha ne s’en est jamais remis. Sacha est entré au domaine pour comprendre, et l’a appris il y a un mois en trouvant de vieux papiers. Ce soir, la vente annoncée signait en plus son renvoi : le contrat prévoit de remplacer toute l’équipe.

Le moyen : la digitaline, le médicament pour le cœur d’Édouard.
- 18h : Sacha entre dans le bureau d’Édouard et prend une dizaine de comprimés dans son pilulier. Alex le voit sortir du bureau.
- 21h40 : seul à la cave, Sacha prépare la cuvée 1974 et dissout les comprimés écrasés dans le verre gravé « É.V. », le seul dans lequel Édouard boit. Morgan, qui cherchait les toilettes, le voit penché sur un plateau de verres.
- 22h : Sacha raconte à tous que la bouteille vient d’être ouverte devant eux. C’est un mensonge : il l’a carafée à 21h40.

Les preuves (connues des personnages indispensables) :
- Alex : 10 comprimés manquent dans le pilulier, et Sacha sortait du bureau à 18h.
- Morgan : a vu Sacha seul à la cave à 21h40, devant les verres.
- Dominique (notaire) : le contrat de vente prévoit le renvoi du maître de chai, et l’acte de 1998 montre que les vignes Delorme ont été rachetées par Édouard.
- La révélation 2 (seul le verre gravé était empoisonné) désigne celui qui a préparé les verres.

Les fausses pistes : Alex (dettes, héritage), Claude (liaison), Eden (gère les médicaments), Maxime (rancune d’associé), Lou (couteau et dispute), Charlie (vidéo effacée).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Sacha Delorme',
            'essential' => true,
            'killer' => true,
            'presentation' => "Maître de chai du Domaine des Saules depuis douze ans. Discret, respecté, on dit que tu « entends » le vin vieillir. C’est toi qui as choisi et préparé la cuvée 1974 pour le toast.",
            'backstory' => "Ton père possédait les vignes voisines, les vignes Delorme. En 1998, ruiné par une dette, il a dû les vendre à Édouard Vasseur pour presque rien, et il ne s’en est jamais remis. Tu es entré au domaine pour rester près de ces vignes. Il y a un mois, en rangeant les archives, tu as découvert que la dette avait été organisée par Édouard lui-même. Ce soir, il a annoncé la vente du domaine : tu sais que le contrat prévoit de remplacer toute l’équipe.",
            'relationships' => "Alex Vasseur : l’enfant d’Édouard. Tu l’aimes bien, et ses dettes font de lui un coupable idéal.\nDominique Ferrand : le notaire de la famille. Il a les papiers de la vente… et ceux de 1998.\nMorgan Lacroix : l’acheteur. Tu l’as croisé à la cave ce soir, au pire moment.\nEden Marchal (si présent) : l’infirmier d’Édouard, qui gère ses médicaments. Pratique pour détourner les soupçons.",
            'secrets' => "C’est toi qui as tué Édouard.\n- 18h : tu es entré dans son bureau et tu as pris une dizaine de comprimés de digitaline, son médicament pour le cœur, dans son pilulier. En sortant, tu as croisé Alex dans le couloir.\n- 21h40 : seul à la cave, tu as carafé la cuvée 1974 et dissous les comprimés écrasés dans le verre gravé « É.V. », le seul où Édouard boit. Morgan est entré à ce moment-là, en cherchant les toilettes.\n- 22h : tu as dit à tout le monde que la bouteille venait d’être ouverte devant eux. C’est faux : tu l’avais carafée à 21h40.",
            'objectives' => "Ne pas être démasqué.\nFaire porter les soupçons sur Alex (ses dettes, l’héritage) ou sur Eden (il gère les médicaments).\nExpliquer ta présence à la cave (« je vérifiais la température ») et minimiser ce que Morgan a vu.\nSi tu le peux, récupérer auprès de Dominique l’acte de 1998.",
            'outfit' => "Tenue de travail élégante : chemise, gilet ou tablier de cave en cuir.",
            'outfit_colors' => "Bordeaux, brun, bois. Un tastevin (petite coupelle) au cou ou un tire-bouchon dans la poche.",
            'outfit_simple' => "Une chemise sombre et un tablier de cuisine foncé.",
        ],
        [
            'name' => 'Alex Vasseur',
            'essential' => true,
            'killer' => false,
            'presentation' => "L’unique enfant d’Édouard. Charmant, pressé, toujours au téléphone. Tu vis à Paris et tu ne viens au domaine que pour les grandes occasions.",
            'backstory' => "Tu as lancé une start-up de livraison de vin qui a fait faillite. Tu dois 80 000 € à des gens peu patients. Tu comptais demander de l’aide à ton père ce soir, mais il a annoncé la vente du domaine sans t’en parler, et tu as compris que tu n’hériterais que d’une part d’argent, pas des vignes.",
            'relationships' => "Sacha Delorme : le maître de chai, presque un grand frère quand tu étais enfant.\nDominique Ferrand : le notaire. Tu veux savoir ce que contient le testament.\nMorgan Lacroix : l’acheteur, qui « vole » ton héritage. Tu ne l’aimes pas.\nClaude Vasseur (si présent) : le conjoint de ton père. Vous vous tolérez.",
            'secrets' => "Tes dettes : 80 000 €. Tu as eu une violente dispute avec ton père à 19h, que d’autres ont pu entendre.\nÀ 18h, tu cherchais de l’argent liquide dans le bureau de ton père. En arrivant, tu as croisé Sacha qui en sortait, l’air pressé.\nTu connais le pilulier de ton père : ce matin il était plein. À 19h, tu as remarqué qu’il manquait une dizaine de comprimés de digitaline, mais tu n’as rien dit, pour ne pas avouer que tu fouillais le bureau.",
            'objectives' => "Cacher tes dettes et ta fouille du bureau le plus longtemps possible.\nSavoir ce que prévoit le testament (Dominique).\nDécouvrir qui a tué ton père : tu ne le pleures pas beaucoup, mais tu ne veux pas être accusé à tort.",
            'outfit' => "Style parisien chic : veste ou blazer, chemise ouverte, baskets blanches.",
            'outfit_colors' => "Bleu marine, blanc. Montre connectée, téléphone toujours à la main.",
            'outfit_simple' => "Un jean, une chemise blanche et une veste.",
        ],
        [
            'name' => 'Dominique Ferrand',
            'essential' => true,
            'killer' => false,
            'presentation' => "Notaire de la famille Vasseur depuis trente ans. Précis, prudent, tu ne dis jamais rien sans peser chaque mot.",
            'backstory' => "Tu as préparé le contrat de vente du domaine à Morgan Lacroix, qui devait être signé demain. Tu as aussi rédigé, il y a vingt ans, l’acte par lequel Édouard a racheté les vignes Delorme. À l’époque, tu as fermé les yeux sur la façon dont il s’y était pris.",
            'relationships' => "Alex Vasseur : l’héritier. Il va te harceler pour connaître le testament.\nSacha Delorme : le fils de l’ancien propriétaire des vignes Delorme. Tu te sens un peu coupable envers lui.\nMorgan Lacroix : ton client de demain, et peut-être ton client de demain tout court.\nMaxime Roux (si présent) : l’ancien associé d’Édouard. Tu connais leur brouille.",
            'secrets' => "Le contrat de vente contient une clause : « remplacement de l’ensemble du personnel d’exploitation, maître de chai compris ». Seuls Édouard, Morgan et toi la connaissiez… sauf si quelqu’un a lu le contrat sur le bureau d’Édouard.\nTu as dans ta mallette l’acte de 1998 : les vignes Delorme rachetées par Édouard pour un dixième de leur valeur, juste après une dette qu’Édouard avait lui-même provoquée.\nLe testament : Alex hérite de l’argent de la vente, Claude (si présent) de la maison.",
            'objectives' => "Rester digne et ne pas être mêlé à un scandale.\nNe révéler la clause de renvoi et l’acte de 1998 que si l’enquête l’exige.\nProtéger le secret professionnel… jusqu’à un certain point.",
            'outfit' => "Costume ou tailleur classique, cravate ou foulard sobre, mallette en cuir.",
            'outfit_colors' => "Gris, noir, une touche de vert sombre. Lunettes, stylo plume.",
            'outfit_simple' => "Une tenue sombre et sobre, avec un dossier sous le bras.",
        ],
        [
            'name' => 'Morgan Lacroix',
            'essential' => true,
            'killer' => false,
            'presentation' => "Investisseur dans le vin, à la tête d’un fonds qui rachète des domaines prestigieux. Sûr de toi, poli, pressé de signer.",
            'backstory' => "Tu négocies le rachat du Domaine des Saules depuis six mois. La signature était prévue demain matin. Édouard mort, tout est remis en question : tu avais intérêt à ce qu’il vive.",
            'relationships' => "Dominique Ferrand : le notaire de la vente.\nAlex Vasseur : l’héritier. Il pourrait refuser de vendre… ou vouloir vendre plus cher.\nSacha Delorme : le maître de chai. Ton contrat prévoit de le remplacer, mais il ne le sait pas (crois-tu).\nCharlie Benoît (si présent) : un critique de vin qui t’a déjà démoli dans un article.",
            'secrets' => "Vers 21h40, en cherchant les toilettes, tu es descendu par erreur à la cave. Sacha y était seul, penché sur un plateau de verres, avec la carafe de la cuvée 1974 déjà pleine. Il a sursauté et t’a dit sèchement de remonter.\nÀ 22h, Sacha a pourtant dit à tous que la bouteille venait d’être ouverte : tu as trouvé ça bizarre.\nTon fonds a des soucis : si la vente échoue, tu perds ta place.",
            'objectives' => "Sauver la vente : convaincre Alex de signer quand même.\nComprendre ce qui s’est passé à la cave.\nCacher les difficultés de ton fonds.",
            'outfit' => "Costume bien coupé sans cravate, ou ensemble pantalon élégant.",
            'outfit_colors' => "Bleu nuit, blanc cassé. Montre de luxe, boutons de manchette.",
            'outfit_simple' => "Un pantalon foncé, une chemise claire et une veste.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Claude Vasseur',
            'essential' => false,
            'killer' => false,
            'presentation' => "Conjoint d’Édouard depuis dix ans, de quinze ans son cadet. Élégant, drôle, et très attaché à la maison du domaine.",
            'backstory' => "Ton mariage avec Édouard est devenu une habitude froide. Depuis un an, tu as une liaison avec Maxime Roux, l’ancien associé d’Édouard. Tu ignorais tout du projet de vente jusqu’à ce soir.",
            'relationships' => "Alex Vasseur : l’enfant d’Édouard. Il ne t’a jamais accepté.\nMaxime Roux : ton amant, si vous êtes tous les deux là ce soir.\nEden Marchal : l’infirmier d’Édouard, ton confident.",
            'secrets' => "Ta liaison avec Maxime. Édouard l’avait découverte la semaine dernière et menaçait de divorcer.\nÀ 21h, tu as eu une dispute avec Édouard dans le jardin. Tu as crié « Tu ne mérites pas de vivre », et quelqu’un a pu l’entendre.",
            'objectives' => "Garder la maison : savoir ce que dit le testament.\nCacher ta liaison.\nProtéger Maxime, que tu crois capable d’un coup de folie.",
            'outfit' => "Tenue de soirée raffinée : robe longue ou costume de velours.",
            'outfit_colors' => "Vert émeraude ou noir, bijoux dorés, parfum capiteux.",
            'outfit_simple' => "Une tenue noire avec un bijou ou une pochette colorée.",
        ],
        [
            'name' => 'Lou Garnier',
            'essential' => false,
            'killer' => false,
            'presentation' => "Chef cuisinier d’un restaurant étoilé du village, engagé pour le dîner d’anniversaire. Tempérament de feu, cœur tendre.",
            'backstory' => "Édouard t’a prêté l’argent pour ouvrir ton restaurant. Ce soir, il t’a demandé de tout rembourser d’ici un mois, à cause de la vente. Tu en es incapable.",
            'relationships' => "Sacha Delorme : vous choisissez ensemble les accords mets et vins. Tu l’estimes beaucoup.\nCharlie Benoît (si présent) : le critique qui pourrait faire ou défaire ta réputation.",
            'secrets' => "À 20h45, en cuisine, tu as menacé Édouard avec ton couteau de chef, sous le coup de la colère. Tu ne l’aurais jamais utilisé.\nVers 21h45, tu as vu Sacha remonter de la cave avec un plateau de verres. Il était très pâle, mais tu as pensé à la fatigue.",
            'objectives' => "Que personne n’apprenne la scène du couteau.\nTrouver un moyen de ne pas rembourser ta dette.\nFaire goûter ton dessert à tout le monde, même ce soir.",
            'outfit' => "Veste de cuisinier blanche, tablier, torchon sur l’épaule.",
            'outfit_colors' => "Blanc, avec un foulard ou un bandana de couleur.",
            'outfit_simple' => "Un t-shirt blanc et un tablier.",
        ],
        [
            'name' => 'Charlie Benoît',
            'essential' => false,
            'killer' => false,
            'presentation' => "Critique de vin et influenceur aux 200 000 abonnés. Tu filmes tout, tout le temps.",
            'backstory' => "Édouard t’a invité pour qu’un article flatteur accompagne la vente. Tu prépares en secret une enquête sur des étiquettes trafiquées au domaine.",
            'relationships' => "Morgan Lacroix : tu as écrit un article assassin sur son fonds l’an dernier.\nLou Garnier : tu dois noter son restaurant le mois prochain.",
            'secrets' => "Tu as filmé le toast de 22h. On y voit Sacha servir Édouard en premier, dans un verre différent des autres.\nTu as effacé une partie de ta vidéo de 21h : on t’y voit fouiller le bureau d’Édouard pour ton enquête.",
            'objectives' => "Obtenir le scoop de la soirée.\nCacher que tu as fouillé le bureau.\nNe pas te faire confisquer ton téléphone.",
            'outfit' => "Look tendance : veste colorée, lunettes rondes, téléphone sur perche à selfie.",
            'outfit_colors' => "Couleurs vives, un accessoire remarquable (chapeau, nœud papillon).",
            'outfit_simple' => "Une tenue colorée et ton téléphone toujours à la main.",
        ],
        [
            'name' => 'Eden Marchal',
            'essential' => false,
            'killer' => false,
            'presentation' => "Infirmier particulier d’Édouard depuis son infarctus, il y a deux ans. Calme, attentif, tu connais tous les secrets de santé de la maison.",
            'backstory' => "Tu prépares chaque semaine le pilulier d’Édouard. Tu as aussi emprunté discrètement de l’argent dans sa caisse pour payer les soins de ta mère.",
            'relationships' => "Claude Vasseur : ton confident, tu connais sa liaison.\nAlex Vasseur : il t’a demandé ce matin si son père « était fragile du cœur ». La question t’a glacé.",
            'secrets' => "Tu sais qu’une forte dose de digitaline provoque nausées et arrêt cardiaque : les symptômes d’Édouard ce soir.\nTu as pris 300 € dans la caisse du bureau la semaine dernière.\nÀ 19h, tu as vu que le pilulier n’était pas à sa place habituelle.",
            'objectives' => "Comprendre si un médicament a tué Édouard, sans être accusé.\nCacher l’argent emprunté.\nAider la vérité à éclater.",
            'outfit' => "Tenue simple et propre : pantalon clair, polo, montre à gousset ou d’infirmier.",
            'outfit_colors' => "Bleu ciel, blanc. Une trousse de secours à la main.",
            'outfit_simple' => "Une tenue claire et une petite trousse.",
        ],
        [
            'name' => 'Maxime Roux',
            'essential' => false,
            'killer' => false,
            'presentation' => "Ancien associé d’Édouard, viticulteur bourru et rieur. Tu as quitté le domaine il y a cinq ans, fâché.",
            'backstory' => "Édouard t’a évincé de l’affaire en rachetant tes parts à bas prix. Depuis, tu cultives quelques vignes de l’autre côté de la colline. Tu as une liaison avec Claude.",
            'relationships' => "Claude Vasseur : ton amour secret, si vous êtes tous les deux là.\nDominique Ferrand : le notaire qui a validé ton éviction.",
            'secrets' => "Tu es venu ce soir pour demander à Édouard de te revendre une parcelle avant la vente. Il t’a ri au nez.\nTu connais l’histoire des vignes Delorme : Édouard s’en vantait, saoul, il y a dix ans.",
            'objectives' => "Protéger Claude.\nRécupérer ta parcelle d’une façon ou d’une autre.\nFaire payer à quelqu’un l’arrogance d’Édouard, au moins en paroles.",
            'outfit' => "Vêtements de campagne : chemise à carreaux, gilet, bottes.",
            'outfit_colors' => "Vert olive, marron. Un vieux chapeau de feutre.",
            'outfit_simple' => "Une chemise à carreaux et un pull.",
        ],
        [
            'name' => 'Noa Vasseur',
            'essential' => false,
            'killer' => false,
            'presentation' => "Neveu ou nièce d’Édouard, étudiant en informatique, un peu à part dans la famille. Tu observes plus que tu ne parles.",
            'backstory' => "Édouard te paie tes études. En échange, tu gères le site internet et les e-mails du domaine. Tu as accès à beaucoup de choses.",
            'relationships' => "Alex Vasseur : ton cousin. Tu l’admires et tu t’inquiètes pour lui.\nCharlie Benoît : tu le suis sur les réseaux.",
            'secrets' => "En gérant les e-mails, tu as vu que quelqu’un a imprimé le contrat de vente depuis l’ordinateur du bureau, il y a trois jours, à 6h du matin. À cette heure-là, seul le personnel de la cave est levé.\nTu as lu les messages de relance des créanciers d’Alex.",
            'objectives' => "Aider Alex sans trahir ses dettes.\nComprendre qui a imprimé le contrat.\nGarder ton accès aux e-mails secret.",
            'outfit' => "Sweat à capuche, baskets, sac à dos plein de câbles.",
            'outfit_colors' => "Noir et gris, un détail fluo. Casque audio autour du cou.",
            'outfit_simple' => "Un sweat à capuche et un casque autour du cou.",
        ],
    ],
];
