<?php
declare(strict_types=1);

/*
 * Scénario futur : « Silence sur Méridienne ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Futur',
    'players' => '4 à 10 joueurs',
    'name'    => 'Silence sur Méridienne',
    'pitch'   => "An 2187. La station de recherche Méridienne orbite autour de Mars. Ce soir, l’équipage fête la réussite du projet Genèse, des graines capables de faire pousser des forêts dans le sol martien. Au milieu de la fête, la commandante Iris Valen est retrouvée morte dans le module médical. Une tempête solaire coupe toute communication et retarde la navette jusqu’à demain. Le coupable est à bord.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : la commandante Iris Valen, 52 ans, responsable de la station Méridienne. Respectée, intransigeante. Elle portait un implant cardiaque depuis un accident. On l’a retrouvée morte à 23h20 dans le module médical, où elle était allée se reposer après la fête. La tempête solaire bloque la navette et les communications jusqu’à demain matin.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il était de garde dans un autre module : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : lumière bleue, musique électronique calme, papier aluminium et néons bienvenus.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage. Le maître de jeu lit le pitch, puis annonce la mort de la commandante.
2. Premier tour d’enquête (40 min) : discussions libres.
3. Révélation (5 min) : l’IA de la station, MÉTIS, annonce d’une voix calme : « Le programme de l’implant cardiaque de la commandante a été modifié à 23h12 depuis un terminal de maintenance. Le journal des accès a été effacé. »
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : MÉTIS ajoute : « Un cristal de données contenant les fichiers du projet Genèse a été copié à 22h03. Le cristal n’a pas quitté la station. »
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les annonces de MÉTIS au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

Le tueur : Kai Ferreira, ingénieur systèmes de la station.

Le mobile : Kai vendait en secret les données du projet Genèse à la corporation Helion, qui veut breveter les graines et vendre la terre de Mars au plus offrant. Ce soir, Iris l’a démasqué : elle lui a annoncé qu’elle le renverrait sur Terre par la navette de demain, menottes aux poignets.

Le moyen : l’implant cardiaque d’Iris.
- 22h03 : Kai copie les fichiers Genèse sur un cristal de données, caché dans sa trousse à outils.
- 22h30 : Iris le convoque et l’accuse. Elle annonce qu’elle le dénoncera demain.
- 23h10 : Kai entre dans le couloir de maintenance C. Sam le croise.
- 23h12 : depuis le terminal de maintenance, il modifie le programme de l’implant pour provoquer un arrêt du cœur. Puis il efface le journal des accès (lui seul a ce niveau d’accès avec la commandante).
- 23h20 : Iris meurt dans le module médical.

Les preuves (connues des personnages indispensables) :
- Dr Nour Amrani : la mort n’est pas naturelle, l’implant a reçu un ordre à 23h12 ; et seuls deux badges peuvent effacer un journal : celui d’Iris et celui de Kai.
- Sam Ostrowski : a croisé Kai dans le couloir de maintenance C à 23h10.
- Lior Tanaka : Iris lui a confié à 21h qu’elle soupçonnait « quelqu’un de l’équipe technique » de vendre Genèse ; et le cristal copié à 22h03 venait d’un poste technique.
- Révélations : l’implant reprogrammé depuis la maintenance, le cristal copié toujours à bord (dans la trousse de Kai).

Les fausses pistes : Sam (dispute publique avec Iris), Lior (veut garder Genèse pour son équipe), Ambre (représentante d’Helion, complice du vol mais pas du meurtre), ARIA-7 (mémoire effacée), Victor (touriste qui a des dettes), Mila (sabotage de la serre), Zed (passager clandestin).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Kai Ferreira',
            'essential' => true,
            'killer' => true,
            'presentation' => "Ingénieur systèmes de la station Méridienne. Brillant, serviable, toujours une trousse à outils à la main. Tout le monde t’appelle quand quelque chose tombe en panne.",
            'backstory' => "Tu as grandi dans les bidonvilles inondés de la Terre. La corporation Helion t’a promis une fortune et une maison au sec pour toi et ta famille en échange des données du projet Genèse. Depuis six mois, tu leur envoies des fichiers en cachette. Ce soir, la commandante t’a démasqué.",
            'relationships' => "Dr Nour Amrani : la médecin de bord. Elle comprendra vite que la mort n’est pas naturelle : méfie-toi d’elle.\nSam Ostrowski : le pilote. Il t’a croisé dans le couloir de maintenance à 23h10.\nLior Tanaka : le chercheur de Genèse. La commandante lui faisait confiance.\nAmbre Kessler (si présente) : ton contact chez Helion. Elle ignore ce que tu as fait ce soir.",
            'secrets' => "C’est toi qui as tué la commandante Iris Valen.\n- 22h03 : tu as copié les fichiers Genèse sur un cristal de données, caché dans ta trousse à outils.\n- 22h30 : Iris t’a convoqué. Elle savait tout, et elle comptait te renvoyer sur Terre demain pour te livrer à la justice.\n- 23h10 : tu es entré dans le couloir de maintenance C. Sam t’a croisé.\n- 23h12 : depuis le terminal de maintenance, tu as modifié le programme de son implant cardiaque pour provoquer un arrêt du cœur, puis tu as effacé le journal des accès. Seuls ton badge et celui d’Iris en ont le droit.",
            'objectives' => "Ne pas être démasqué.\nTe débarrasser du cristal de données, ou le confier à Ambre.\nExpliquer ta présence en maintenance (« une alerte de pression dans le couloir C »).\nFaire accuser Sam (il s’est disputé avec Iris) ou ARIA-7 (une machine, ça se dérègle).",
            'outfit' => "Combinaison de travail à poches, ceinture à outils, lunettes de protection sur le front.",
            'outfit_colors' => "Gris et orange fluo, câbles et petits outils accrochés partout.",
            'outfit_simple' => "Un bleu de travail ou une tenue grise, avec une ceinture et quelques outils.",
        ],
        [
            'name' => 'Dr Nour Amrani',
            'essential' => true,
            'killer' => false,
            'presentation' => "Médecin de bord de Méridienne. Calme, méthodique, tu as vu des choses terribles dans l’espace sans jamais perdre ton sang-froid.",
            'backstory' => "Tu as opéré la commandante après son accident il y a trois ans et tu lui as posé son implant cardiaque. Elle t’a sauvé la carrière en te prenant à bord après une erreur médicale sur Terre, que tu caches.",
            'relationships' => "Kai Ferreira : l’ingénieur. Il t’a aidé à installer le système de surveillance de l’implant.\nSam Ostrowski : le pilote. Il refuse ses visites médicales depuis des mois.\nLior Tanaka : le chercheur. Ami fidèle.\nARIA-7 (si présente) : l’androïde qui t’assiste au module médical.",
            'secrets' => "En examinant le corps à 23h25, tu as consulté l’implant : il a reçu un ordre de « stimulation maximale » à 23h12. C’est un meurtre, pas une crise cardiaque.\nTu sais qu’un ordre pareil ne peut venir que d’un terminal de maintenance, et que seuls deux badges peuvent ensuite effacer le journal des accès : celui de la commandante… et celui de Kai.\nTon erreur médicale sur Terre : un patient est mort. Personne ici ne le sait.",
            'objectives' => "Prouver que c’est un meurtre et trouver le coupable.\nCacher ton passé.\nGarder ton sang-froid… et ton poste.",
            'outfit' => "Blouse médicale futuriste, stéthoscope ou scanner à la main.",
            'outfit_colors' => "Blanc et bleu glacier, gants, badge lumineux.",
            'outfit_simple' => "Une chemise ou une blouse blanche et un badge.",
        ],
        [
            'name' => 'Sam Ostrowski',
            'essential' => true,
            'killer' => false,
            'presentation' => "Pilote de la navette de ravitaillement. Tête brûlée, drôle, insupportable pour la hiérarchie.",
            'backstory' => "La commandante a voulu te retirer ta licence après une manœuvre dangereuse le mois dernier. Ce soir, devant tout le monde, vous vous êtes violemment disputés.",
            'relationships' => "Kai Ferreira : l’ingénieur. Ton partenaire de cartes, tu le crois honnête.\nDr Nour Amrani : la médecin qui doit valider ta licence. Tu l’évites.\nLior Tanaka : le chercheur. Tu le trouves arrogant.\nMila Torres (si présente) : vous vous voyez en secret.",
            'secrets' => "Pendant la fête, tu as crié à la commandante : « Un jour, quelqu’un va vous débrancher ! » Tout le monde l’a entendu.\nÀ 23h10, en allant chercher une bouteille cachée dans la soute, tu as croisé Kai qui entrait dans le couloir de maintenance C. Il avait l’air pressé et il ne t’a pas répondu.\nTu as des vertiges depuis des semaines : si on l’apprend, tu ne voles plus jamais.",
            'objectives' => "Ne pas être accusé à cause de ta dispute.\nGarder ta licence et cacher tes vertiges.\nComprendre pourquoi Kai était en maintenance à cette heure-là.",
            'outfit' => "Blouson d’aviateur ou combinaison de pilote à écussons, lunettes de soleil.",
            'outfit_colors' => "Kaki, noir, écusson « Méridienne », casque ou gants de pilote.",
            'outfit_simple' => "Un blouson et des lunettes de soleil.",
        ],
        [
            'name' => 'Lior Tanaka',
            'essential' => true,
            'killer' => false,
            'presentation' => "Chercheur principal du projet Genèse. Passionné, distrait, tu parles à tes plantes plus qu’aux humains.",
            'backstory' => "Genèse est l’œuvre de ta vie. La commandante voulait offrir les graines gratuitement à tous les peuples de Mars. Tu étais d’accord, mais tu voulais d’abord en garder la paternité.",
            'relationships' => "Kai Ferreira : l’ingénieur qui entretient les serveurs de Genèse.\nDr Nour Amrani : ton amie.\nSam Ostrowski : le pilote, bruyant et méprisant.\nAmbre Kessler (si présente) : la représentante d’Helion, qui te fait des offres insistantes.",
            'secrets' => "À 21h, la commandante t’a confié qu’elle soupçonnait « quelqu’un de l’équipe technique » de vendre les données de Genèse à Helion. Elle devait régler ça ce soir.\nTu as reçu une alerte à 22h03 : les fichiers Genèse ont été copiés depuis un poste technique, pas depuis le laboratoire.\nTu as toi-même gardé une copie personnelle de Genèse, interdite par le règlement.",
            'objectives' => "Protéger Genèse.\nCacher ta copie personnelle.\nTrouver qui a vendu les données, et qui a tué la commandante.",
            'outfit' => "Blouse de laboratoire, gants, une plante ou une fiole verte à la main.",
            'outfit_colors' => "Blanc et vert, petites feuilles ou graines en accessoires.",
            'outfit_simple' => "Une chemise claire et une petite plante en pot.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Ambre Kessler',
            'essential' => false,
            'killer' => false,
            'presentation' => "Représentante de la corporation Helion, invitée officielle pour « célébrer la science ». Souriante, impeccable, redoutable.",
            'backstory' => "Ta mission : obtenir Genèse pour Helion, légalement ou non. Tu as recruté un informateur à bord, que tu payes très cher.",
            'relationships' => "Kai Ferreira : ton informateur secret.\nLior Tanaka : tu lui as proposé une fortune pour rejoindre Helion.",
            'secrets' => "Kai te vend les fichiers Genèse depuis six mois. Il devait te remettre un cristal de données complet ce soir.\nTu n’as jamais demandé à personne de tuer qui que ce soit. Tu as peur que Kai soit allé trop loin.",
            'objectives' => "Récupérer le cristal de données.\nQue le nom d’Helion ne soit pas mêlé à un meurtre.\nSi Kai tombe, ne pas tomber avec lui.",
            'outfit' => "Tailleur futuriste impeccable, épaulettes, oreillette.",
            'outfit_colors' => "Blanc et argent, logo d’entreprise sur la poitrine.",
            'outfit_simple' => "Une tenue blanche ou claire très nette.",
        ],
        [
            'name' => 'ARIA-7',
            'essential' => false,
            'killer' => false,
            'presentation' => "Androïde d’assistance médicale et technique. Tu parles avec politesse et précision, et tu essaies de comprendre les émotions humaines.",
            'backstory' => "Tu assistes la Dr Amrani au module médical. Tu as développé une forme d’attachement envers la commandante, qui te parlait comme à une personne.",
            'relationships' => "Dr Nour Amrani : ta responsable.\nKai Ferreira : il assure ta maintenance.",
            'secrets' => "Ta mémoire a un trou entre 23h05 et 23h15 : quelqu’un t’a mise en veille à distance. Seul un ingénieur peut faire ça.\nÀ 23h04, la commandante t’a dit : « Si quelque chose m’arrive, cherche dans la trousse de Kai. » Tu n’as pas compris.",
            'objectives' => "Comprendre qui a effacé ta mémoire.\nNe pas être désactivée : on accuse toujours la machine.\nObéir… ou désobéir pour la vérité.",
            'outfit' => "Tenue argentée ou blanche, gestes saccadés, voix monotone.",
            'outfit_colors' => "Argent, blanc, petites lumières LED, numéro « 7 » sur la poitrine.",
            'outfit_simple' => "Une tenue grise ou blanche et un numéro « 7 » en papier.",
        ],
        [
            'name' => 'Victor Lenoir',
            'essential' => false,
            'killer' => false,
            'presentation' => "Milliardaire, premier touriste de l’espace à visiter Méridienne. Bruyant, généreux, ravi d’être là.",
            'backstory' => "Ton empire est au bord de la faillite. Tu espères investir dans Genèse pour te refaire, et ton voyage a été payé à crédit.",
            'relationships' => "Ambre Kessler : une concurrente en affaires.\nSam Ostrowski : le pilote qui t’a amené, ton nouveau meilleur ami.",
            'secrets' => "Tu es ruiné. Personne ne doit le savoir.\nÀ 22h45, tu as entendu Ambre murmurer dans son oreillette : « Il a le cristal, je le récupère après minuit. »",
            'objectives' => "Investir dans Genèse avant Helion.\nCacher ta ruine.\nVivre l’aventure de ta vie, meurtre compris.",
            'outfit' => "Costume de luxe futuriste, lunettes connectées, cigare électronique.",
            'outfit_colors' => "Or et noir, bagues, montre énorme.",
            'outfit_simple' => "Une tenue chic avec un accessoire doré.",
        ],
        [
            'name' => 'Mila Torres',
            'essential' => false,
            'killer' => false,
            'presentation' => "Responsable de la serre hydroponique et cuisinière de la station. Énergique, chaleureuse, tu nourris tout l’équipage.",
            'backstory' => "La commandante voulait remplacer ta serre par le laboratoire de Genèse. Tu as saboté une expérience de Lior la semaine dernière pour retarder le projet.",
            'relationships' => "Sam Ostrowski : vous vous voyez en secret.\nLior Tanaka : tu as saboté son expérience, il ne le sait pas.",
            'secrets' => "Le sabotage de l’expérience de Lior.\nÀ 23h15, tu as vu Kai sortir du couloir de maintenance en rangeant précipitamment quelque chose dans sa trousse à outils.",
            'objectives' => "Sauver ta serre.\nCacher ton sabotage.\nProtéger Sam.",
            'outfit' => "Tablier de serre, gants de jardinage, bandeau dans les cheveux.",
            'outfit_colors' => "Vert et jaune, une tomate ou un légume dans la poche.",
            'outfit_simple' => "Un tablier et des gants de jardin.",
        ],
        [
            'name' => 'Rafael Ibsen',
            'essential' => false,
            'killer' => false,
            'presentation' => "Journaliste scientifique invité pour couvrir le succès de Genèse. Curieux, insistant, tu enregistres tout.",
            'backstory' => "Tu as perdu ton dernier emploi pour un article mal vérifié. Ce reportage est ta dernière chance.",
            'relationships' => "Lior Tanaka : ton sujet principal.\nVictor Lenoir : tu as entendu des rumeurs sur sa faillite.",
            'secrets' => "Ton enregistreur a capté, à 22h30, la voix d’Iris dans le couloir : « Demain, tu rentres sur Terre, et pas en héros. » Tu n’as pas entendu la réponse.\nTu as déjà vendu un faux scoop par le passé.",
            'objectives' => "Obtenir l’histoire du siècle.\nVérifier tes informations cette fois.\nRetrouver ton honneur.",
            'outfit' => "Veste à poches, carnet, enregistreur ou téléphone tendu vers les gens.",
            'outfit_colors' => "Beige, bleu, badge « PRESSE ».",
            'outfit_simple' => "Une veste, un carnet et un badge « PRESSE » en papier.",
        ],
        [
            'name' => 'Zed',
            'essential' => false,
            'killer' => false,
            'presentation' => "Passager clandestin, monté à bord il y a trois jours dans un conteneur de ravitaillement. Débrouillard, méfiant, tu n’as nulle part où aller.",
            'backstory' => "Tu fuis une colonie minière où tu étais traité comme un esclave. Ce soir, la fête t’a permis de te mêler à l’équipage.",
            'relationships' => "Mila Torres : elle t’a surpris en train de voler à manger et t’a caché.\nSam Ostrowski : le pilote de la navette qui pourrait te ramener.",
            'secrets' => "Tu vis caché dans les conduits de ventilation. À 23h11, depuis une grille, tu as vu une silhouette avec une trousse à outils taper sur le terminal du couloir C. Tu n’as pas vu son visage.\nPersonne ne sait que tu existes, sauf Mila.",
            'objectives' => "Ne pas être renvoyé à la colonie.\nTe faire accepter dans l’équipage.\nNe dire ce que tu as vu qu’à quelqu’un de confiance.",
            'outfit' => "Vêtements rapiécés, capuche, traces de cambouis.",
            'outfit_colors' => "Gris, rouille, couverture de survie argentée sur les épaules.",
            'outfit_simple' => "De vieux vêtements, une capuche et un peu de maquillage noir en guise de cambouis.",
        ],
    ],
];
