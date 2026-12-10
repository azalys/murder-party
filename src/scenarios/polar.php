<?php
declare(strict_types=1);

/*
 * Scénario polar années 50 : « Coupez ! à l’hôtel Bellerive ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Polar années 50',
    'players' => '4 à 10 joueurs',
    'name'    => 'Coupez ! à l’hôtel Bellerive',
    'pitch'   => "Riviera, 1955. À l’hôtel Bellerive, l’équipe du film « Le Fil d’Ariane » fête son prix au festival. Smokings, robes de cocktail et flashs des photographes. Vers minuit, le célèbre producteur Raymond Garnier est retrouvé mort au bord de la piscine, la tête fracassée. Un orage a coupé la route de la corniche : personne ne quittera l’hôtel cette nuit.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : Raymond Garnier, 58 ans, producteur de cinéma redouté. Il fait et défait les carrières. Retrouvé mort à 0h15 près du pavillon de la piscine.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il est rentré à Paris : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : jazz cool, cocktails, lunettes de soleil la nuit, flashs d’appareil photo.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage. Le maître de jeu lit le pitch, puis annonce la mort de Garnier.
2. Premier tour d’enquête (40 min) : discussions libres.
3. Révélation (5 min) : l’inspecteur annonce : « Garnier a été frappé à la tête vers minuit, dans le pavillon de la piscine. L’arme, un lourd trophée de cristal, a été retrouvée au fond de l’eau. »
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : dans la mallette de Garnier, un contrat signé hier avec un studio d’Hollywood : il vend « Le Fil d’Ariane » sous son seul nom, avec une suite déjà écrite. Le manuscrit de la suite a disparu.
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les deux révélations au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

La tueuse : Hélène Ricard, la scénariste du film.

Le mobile : Garnier a volé le scénario du « Fil d’Ariane » à Hélène et l’a signé de son nom. Ce soir, elle a découvert qu’il vendait le film et sa suite, qu’elle avait aussi écrite, à Hollywood, sans jamais la citer.

Le moyen :
- 23h40 : Hélène suit Garnier au pavillon de la piscine pour le supplier de la créditer. Il lui rit au nez.
- Minuit : elle le frappe avec le trophée de cristal remis ce soir à l’équipe, puis jette le trophée dans la piscine. Elle reprend le manuscrit de la suite dans la mallette.
- 0h10 : elle remonte par l’escalier de service, l’ourlet de sa robe trempé.

Les preuves (connues des personnages indispensables) :
- Lino Bertolli : a vu Hélène remonter de la piscine à 0h10, l’ourlet de sa robe trempé, serrant une liasse de papiers.
- Simone Darcy : Hélène a emporté le trophée dans sa main en quittant le salon à 23h35 « pour le montrer à Raymond ».
- Marc Aubry : le scénario original déposé en 1953 porte le nom d’Hélène, pas celui de Garnier.
- Révélations : le trophée dans la piscine, le contrat d’Hollywood et le manuscrit disparu (caché dans la valise d’Hélène).

Les fausses pistes : Simone (dispute publique), Odile (l’épouse et l’héritage), Kurt (le financier), Gigi (la starlette évincée), Teddy (l’agent américain), Sylvain (le paparazzi).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Hélène Ricard',
            'essential' => true,
            'killer' => true,
            'presentation' => "Scénariste discrète et brillante. Lunettes, cigarette, carnet toujours ouvert : tu observes tout le monde comme des personnages.",
            'backstory' => "Tu as écrit « Le Fil d’Ariane » seule, pendant deux ans. Garnier l’a signé de son nom en te promettant que ton tour viendrait. Ce soir, tu as découvert qu’il vendait le film et sa suite, que tu as aussi écrite, à Hollywood.",
            'relationships' => "Lino Bertolli : le chauffeur de Garnier. Il traîne partout.\nSimone Darcy : la vedette du film, ton amie depuis le lycée.\nMarc Aubry : l’assistant de Garnier. Il connaît tous les papiers.\nOdile Garnier (si présente) : la femme de Raymond, elle te déteste.",
            'secrets' => "C’est toi qui as tué Raymond Garnier.\n- 23h35 : tu as quitté le salon avec le trophée de cristal, « pour le montrer à Raymond ».\n- 23h40 : au pavillon de la piscine, tu l’as supplié de te créditer. Il t’a ri au nez.\n- Minuit : tu l’as frappé avec le trophée, puis tu l’as jeté dans la piscine. Tu as repris le manuscrit de la suite dans sa mallette : il est caché dans ta valise.\n- 0h10 : tu es remontée par l’escalier de service, l’ourlet de ta robe trempé.",
            'objectives' => "Ne pas être démasquée.\nFaire reconnaître que tu es l’autrice du film… sans avouer le meurtre.\nFaire accuser Simone (elle s’est disputée avec Garnier) ou Odile (l’héritage).",
            'outfit' => "Robe de cocktail sobre, tailleur ajusté ou pantalon cigarette, lunettes papillon, carnet.",
            'outfit_colors' => "Bleu nuit et noir, foulard noué au cou, stylo plume.",
            'outfit_simple' => "Une tenue sombre et élégante, des lunettes et un carnet à la main.",
        ],
        [
            'name' => 'Lino Bertolli',
            'essential' => true,
            'killer' => false,
            'presentation' => "Chauffeur et homme à tout faire de Garnier. Italien, charmeur, discret, tu vois tout depuis l’ombre.",
            'backstory' => "Garnier te payait aussi pour suivre ses ennemis et lui rapporter leurs secrets. Tu en as assez.",
            'relationships' => "Hélène Ricard : la scénariste, polie avec toi, contrairement aux autres.\nSimone Darcy : tu as conduit la vedette en secret à des rendez-vous.\nMarc Aubry : l’assistant, ton complice de cartes.\nGigi Lamarre (si présente) : tu l’as séduite pour le compte de Garnier.",
            'secrets' => "À 0h10, en fumant près de l’escalier de service, tu as vu Hélène remonter de la piscine. L’ourlet de sa robe était trempé et elle serrait une liasse de papiers contre elle.\nGarnier te payait pour espionner les invités : tu as un carnet plein de leurs secrets.",
            'objectives' => "Ne pas être accusé : tu étais seul, sans témoin.\nDécider si tu protèges Hélène ou si tu dis ce que tu as vu.\nFaire disparaître ton carnet d’espion.",
            'outfit' => "Uniforme de chauffeur ou costume sombre, casquette, gants de conduite.",
            'outfit_colors' => "Noir ou gris, lunettes de soleil, cheveux gominés.",
            'outfit_simple' => "Une chemise sombre, une casquette et des gants.",
        ],
        [
            'name' => 'Simone Darcy',
            'essential' => true,
            'killer' => false,
            'presentation' => "Star du « Fil d’Ariane », l’actrice dont toute la France parle. Glamour, capricieuse, plus fragile qu’elle n’en a l’air.",
            'backstory' => "Garnier voulait te remplacer par une starlette américaine pour la suite. Ce soir, vous vous êtes disputés au bar, devant tout le monde.",
            'relationships' => "Hélène Ricard : ton amie de lycée, la scénariste.\nLino Bertolli : le chauffeur, il connaît tes rendez-vous secrets.\nMarc Aubry : l’assistant, toujours collé à Garnier.\nTeddy Brooks (si présent) : l’agent américain qui veut t’emmener à Hollywood.",
            'secrets' => "Pendant la dispute, tu as jeté ton verre au visage de Garnier en criant : « Je vous tuerai ! »\nÀ 23h35, Hélène a quitté le salon en emportant le trophée de cristal. Elle a dit : « Je vais le montrer à Raymond. » Tu as trouvé ça étrange : elle le déteste.\nTu as un amant secret : Teddy Brooks.",
            'objectives' => "Ne pas être accusée à cause de la dispute.\nGarder ton rôle dans la suite.\nProtéger Hélène… si elle le mérite.",
            'outfit' => "Robe de soirée bustier à jupe ample, étole, gants longs.",
            'outfit_colors' => "Rouge glamour, collier brillant, cheveux ondulés, rouge à lèvres rouge.",
            'outfit_simple' => "Une robe rouge, des lunettes de soleil et un foulard.",
        ],
        [
            'name' => 'Marc Aubry',
            'essential' => true,
            'killer' => false,
            'presentation' => "Assistant personnel de Garnier. Nerveux, méticuleux, tu gères ses contrats, ses rendez-vous et ses colères.",
            'backstory' => "Tu as détourné de l’argent du film pour éponger tes dettes. Garnier allait vérifier les comptes la semaine prochaine.",
            'relationships' => "Hélène Ricard : la scénariste, tu l’admires en silence.\nLino Bertolli : le chauffeur, ton partenaire de cartes.\nSimone Darcy : la vedette, épuisante.\nKurt von Haller (si présent) : le financier du film.",
            'secrets' => "Tu classes tous les papiers de Garnier : le scénario original du « Fil d’Ariane », déposé en 1953, porte le nom d’Hélène Ricard, pas celui de Garnier.\nGarnier t’a demandé hier de « faire disparaître » ce dépôt.\nTu as détourné de l’argent du film.",
            'objectives' => "Cacher tes détournements.\nDécider si tu révèles la vérité sur le scénario.\nRécupérer la mallette de Garnier avant la police.",
            'outfit' => "Costume étriqué, nœud papillon, lunettes, porte-documents.",
            'outfit_colors' => "Gris et beige, stylo derrière l’oreille, agenda.",
            'outfit_simple' => "Une chemise, une cravate fine et un classeur sous le bras.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Odile Garnier',
            'essential' => false,
            'killer' => false,
            'presentation' => "Épouse de Raymond. Élégante, glaciale, tu supportes ses infidélités depuis vingt ans.",
            'backstory' => "Tu as demandé le divorce la semaine dernière. Mort, Raymond te laisse tout.",
            'relationships' => "Hélène Ricard : tu la soupçonnes d’être la maîtresse de ton mari.\nGigi Lamarre : la vraie maîtresse de ton mari.",
            'secrets' => "Tu héritais de tout seulement s’il mourait avant la fin du divorce.\nÀ 23h45, de ta fenêtre, tu as vu deux silhouettes au pavillon de la piscine : un homme et une femme en robe longue.",
            'objectives' => "Que personne ne parle de l’héritage.\nFaire accuser Gigi.\nGarder ta dignité.",
            'outfit' => "Tailleur de luxe, chapeau à voilette, perles.",
            'outfit_colors' => "Noir et blanc cassé, gants courts, sac rigide.",
            'outfit_simple' => "Une tenue noire chic et un collier de perles.",
        ],
        [
            'name' => 'Baron Kurt von Haller',
            'essential' => false,
            'killer' => false,
            'presentation' => "Financier autrichien du film. Courtois, froid, d’une fortune à l’origine douteuse.",
            'backstory' => "L’argent que tu as investi dans le film vient de trafics d’après-guerre. Garnier menaçait de le révéler.",
            'relationships' => "Marc Aubry : il tient les comptes du film.\nTeddy Brooks : ton concurrent pour le contrat américain.",
            'secrets' => "L’origine de ta fortune.\nÀ 23h50, tu as entendu au loin une femme crier « Voleur ! » du côté de la piscine.",
            'objectives' => "Que ton passé reste enterré.\nRécupérer ton argent avant le scandale.\nÉcarter Teddy Brooks.",
            'outfit' => "Smoking blanc, monocle, porte-cigarette.",
            'outfit_colors' => "Blanc et noir, chevalière, cheveux plaqués.",
            'outfit_simple' => "Une veste claire, une chemise noire et une montre ancienne.",
        ],
        [
            'name' => 'Gigi Lamarre',
            'essential' => false,
            'killer' => false,
            'presentation' => "Starlette montante, dix-neuf ans. Pétillante, ambitieuse, prête à tout pour un premier rôle.",
            'backstory' => "Garnier t’avait promis le premier rôle de la suite, à la place de Simone. Il t’a promis beaucoup de choses.",
            'relationships' => "Simone Darcy : ta rivale.\nOdile Garnier : la femme de ton amant.",
            'secrets' => "Ta liaison avec Garnier.\nÀ 23h40, tu attendais Garnier au bar de la piscine. Tu as vu Hélène passer devant toi avec un objet brillant à la main.",
            'objectives' => "Obtenir le premier rôle de la suite.\nCacher ta liaison.\nTe faire remarquer par Teddy Brooks.",
            'outfit' => "Robe à pois ou robe fourreau, queue-de-cheval, lunettes œil-de-chat.",
            'outfit_colors' => "Rose et blanc, foulard dans les cheveux, ballerines.",
            'outfit_simple' => "Une robe à pois ou rose et un foulard dans les cheveux.",
        ],
        [
            'name' => 'Teddy Brooks',
            'essential' => false,
            'killer' => false,
            'presentation' => "Agent artistique américain, venu de Hollywood. Bruyant, enthousiaste, il parle moitié anglais moitié français.",
            'backstory' => "Tu as négocié le contrat d’Hollywood avec Garnier. Tu sais que le scénario n’était pas de lui, mais l’affaire était trop belle.",
            'relationships' => "Simone Darcy : ta maîtresse secrète.\nKurt von Haller : un financier gênant.",
            'secrets' => "Tu savais que Garnier n’était pas l’auteur du scénario.\nLe contrat tombe à l’eau avec sa mort… sauf si tu trouves le véritable auteur.",
            'objectives' => "Sauver le contrat d’Hollywood.\nTrouver qui a vraiment écrit le film.\nProtéger Simone.",
            'outfit' => "Costume clair à larges épaules, cravate voyante, chapeau.",
            'outfit_colors' => "Crème et rouge, chewing-gum, lunettes de soleil.",
            'outfit_simple' => "Une veste claire, une cravate voyante et des lunettes de soleil.",
        ],
        [
            'name' => 'Sylvain Roche',
            'essential' => false,
            'killer' => false,
            'presentation' => "Paparazzi de la Riviera. Rusé, insolent, tu vends les secrets des stars aux magazines.",
            'backstory' => "Garnier t’a fait casser ton appareil photo par Lino le mois dernier. Tu le détestais.",
            'relationships' => "Lino Bertolli : il t’a frappé sur ordre de Garnier.\nGigi Lamarre : tu as des photos d’elle avec Garnier.",
            'secrets' => "À 23h58, depuis un buisson, tu as photographié le pavillon de la piscine. Dans la pellicule : une silhouette féminine en robe longue, de dos, qui lève un objet brillant.",
            'objectives' => "Vendre ta photo au plus offrant.\nNe pas être accusé : tu rôdais près de la piscine.\nTe venger de Lino.",
            'outfit' => "Imperméable, chapeau, appareil photo à flash.",
            'outfit_colors' => "Beige et gris, cigarette derrière l’oreille, carnet de notes.",
            'outfit_simple' => "Un imperméable ou une veste longue et un appareil photo.",
        ],
        [
            'name' => 'Docteur Fontaine',
            'essential' => false,
            'killer' => false,
            'presentation' => "Médecin des stars de la Côte d’Azur. Rassurant, mondain, toujours une ordonnance prête.",
            'backstory' => "Tu prescris des calmants en quantité à la moitié des invités. Garnier en faisait partie.",
            'relationships' => "Simone Darcy : ta patiente, épuisée.\nOdile Garnier : elle t’a demandé hier un somnifère puissant.",
            'secrets' => "Tes ordonnances de complaisance.\nEn examinant le corps à 0h20, tu as vu des éclats de cristal dans les cheveux de Garnier et une trace de rouge à lèvres sur sa joue.",
            'objectives' => "Aider l’enquête sans perdre ta clientèle.\nCacher tes ordonnances.\nComprendre l’histoire du rouge à lèvres.",
            'outfit' => "Costume trois-pièces, lunettes, petite sacoche médicale.",
            'outfit_colors' => "Bleu marine, pochette blanche, stéthoscope.",
            'outfit_simple' => "Une chemise, un pull sans manches et un stéthoscope en jouet.",
        ],
    ],
];
