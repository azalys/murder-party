<?php
declare(strict_types=1);

/*
 * Scénario western : « Règlement de comptes à Silver Creek ».
 * 4 à 10 joueurs. Les 4 premiers personnages sont indispensables (dont le tueur).
 */

return [
    'theme'   => 'Western',
    'players' => '4 à 10 joueurs',
    'name'    => 'Règlement de comptes à Silver Creek',
    'pitch'   => "Nevada, 1882. La petite ville minière de Silver Creek fête au saloon la découverte d’un nouveau filon d’argent. Whisky, piano mécanique et danses endiablées. À 22h45, on retrouve Jebediah Stone, le propriétaire de la mine, poignardé dans l’arrière-salle. Une tempête de sable bloque la route : le tueur est encore parmi vous.",

    'notes' => <<<'TXT'
NOTES DE L’ORGANISATEUR (sans spoiler)

La victime (non jouée) : Jebediah Stone, 60 ans, propriétaire de la mine de Silver Creek. Riche, dur, il a bâti sa fortune sur des terres achetées… ou volées. Retrouvé mort à 22h45 dans l’arrière-salle du saloon.

Avant la partie
- Attribue d’abord les 4 personnages indispensables (ou utilise « Attribuer au hasard »), puis les suivants dans l’ordre de la liste.
- Si un personnage n’est pas joué, annonce au début qu’il est parti chercher du bétail : les liens qui le concernent ne comptent plus.
- Tous les rôles peuvent être joués par n’importe qui : adapte librement prénoms et accords.
- Ambiance : musique country, chapeaux, cartes à jouer, jus de pomme en guise de whisky.

Déroulé conseillé (2 h 30 environ)
1. Accueil (20 min) : chacun se présente en personnage. Le maître de jeu lit le pitch, puis annonce la mort de Stone.
2. Premier tour d’enquête (40 min) : discussions libres.
3. Révélation (5 min) : le docteur annonce : « Stone a été poignardé vers 22h30 avec un couteau Bowie, retrouvé sous la table. Le manche porte les initiales C.M. »
4. Deuxième tour d’enquête (40 min).
5. Révélation (5 min) : dans le poing serré de Stone, un morceau de papier déchiré : un vieux titre de propriété de la mine, daté de 1874, au nom d’un certain Thomas Byrne.
6. Dernier tour (20 min), puis accusations écrites.
7. Le tueur se dévoile, ou le maître de jeu lit la solution.

Si tu joues aussi : lis les deux révélations au bon moment sans ouvrir la solution, et laisse un autre joueur lire la solution à la fin.
TXT,

    'solution' => <<<'TXT'
SOLUTION (spoiler)

La tueuse : Ruth Callahan, la patronne du saloon.

Le mobile : Ruth s’appelait autrefois Ruth Byrne. En 1874, son mari Thomas a découvert la mine. Stone l’a tué dans le désert et s’est approprié la mine avec un faux titre. Ruth a changé de nom et a ouvert le saloon pour se venger. Ce soir, Stone l’a reconnue et l’a menacée.

Le moyen :
- 21h : Cole pose son couteau Bowie sur le comptoir. Ruth le prend discrètement.
- 22h20 : Ruth donne rendez-vous à Stone dans l’arrière-salle, avec le vrai titre de propriété de 1874 pour le faire avouer.
- 22h30 : Stone arrache le papier, Ruth le poignarde avec le couteau de Cole. Un morceau du titre reste dans le poing de Stone.
- 22h40 : Ruth brûle son tablier taché de sang dans le poêle de la blanchisserie.

Les preuves (connues des personnages indispensables) :
- Cole Maddox : il a posé son couteau sur le comptoir à 21h, et il a disparu juste après le passage de Ruth.
- Shérif Amos Pike : Stone lui a dit hier : « La veuve Byrne est revenue en ville, je l’ai reconnue. »
- Mei Lin Chow : a vu Ruth brûler un tablier taché de sang dans le poêle de la blanchisserie à 22h40.
- Révélations : le couteau aux initiales C.M., le titre au nom de Thomas Byrne.

Les fausses pistes : Cole (le couteau est le sien), Abigail (la veuve héritière), Kid (le pistolero), le révérend (la dîme volée), Belle (la chanteuse), Doc Hollis (l’ivrogne).
TXT,

    'characters' => [
        // ---------------------------------------------------------------- Indispensables
        [
            'name' => 'Ruth Callahan',
            'essential' => true,
            'killer' => true,
            'presentation' => "Patronne du saloon de Silver Creek. Généreuse, rieuse, tu sers le whisky et tu règles les bagarres d’un seul regard.",
            'backstory' => "Ton vrai nom est Ruth Byrne. En 1874, ton mari Thomas a découvert la mine. Stone l’a tué dans le désert et a volé la mine avec un faux titre. Tu as changé de nom et ouvert ce saloon pour attendre ton heure. Ce soir, Stone t’a reconnue.",
            'relationships' => "Cole Maddox : le contremaître de la mine, un bon client.\nShérif Amos Pike : un vieil ami, honnête mais lent.\nMei Lin Chow : la blanchisseuse, ta voisine.\nAbigail Stone (si présente) : la femme de Stone. Tu as pitié d’elle.",
            'secrets' => "C’est toi qui as tué Jebediah Stone.\n- 21h : tu as pris discrètement le couteau Bowie que Cole avait posé sur le comptoir.\n- 22h20 : tu as donné rendez-vous à Stone dans l’arrière-salle, avec le vrai titre de propriété de 1874, pour le faire avouer.\n- 22h30 : il a arraché le papier, tu l’as poignardé avec le couteau de Cole. Un morceau du titre est resté dans son poing.\n- 22h40 : tu as brûlé ton tablier taché de sang dans le poêle de la blanchisserie.",
            'objectives' => "Ne pas être démasquée.\nFaire accuser Cole : c’est son couteau.\nQue la mine revienne un jour à la famille Byrne.\nQue personne ne découvre ton vrai nom.",
            'outfit' => "Robe longue à corset, châle, tablier de bar, cheveux relevés.",
            'outfit_colors' => "Bordeaux et noir, plume dans les cheveux, torchon sur l’épaule.",
            'outfit_simple' => "Une jupe longue, un chemisier et un tablier noué à la taille.",
        ],
        [
            'name' => 'Cole Maddox',
            'essential' => true,
            'killer' => false,
            'presentation' => "Contremaître de la mine. Bourru, loyal envers ses hommes, tu as la bagarre facile.",
            'backstory' => "Stone voulait vendre la mine à une compagnie de l’Est et licencier tous les mineurs. Ce soir, tu l’as menacé au bar.",
            'relationships' => "Ruth Callahan : la patronne du saloon, une femme bien.\nShérif Amos Pike : il t’a déjà enfermé pour bagarre.\nMei Lin Chow : elle lave tes chemises et te donne des conseils.\nKid Rawlins (si présent) : un gamin qui se croit pistolero.",
            'secrets' => "Pendant la dispute, tu as dit à Stone : « Vous ne verrez pas la fin de la semaine. »\nÀ 21h, tu as posé ton couteau Bowie, gravé C.M., sur le comptoir pour couper du tabac. Il a disparu juste après le passage de Ruth au bout du bar. Tu ne l’as pas revu.\nTu voles un peu d’argent brut à la mine pour aider les familles de mineurs.",
            'objectives' => "Ne pas être pendu pour un crime que tu n’as pas commis.\nRetrouver qui a pris ton couteau.\nSauver les emplois des mineurs.",
            'outfit' => "Chemise à carreaux, gilet de cuir, chapeau de cow-boy, bandana.",
            'outfit_colors' => "Rouge et brun, ceinturon, bottes, traces de poussière.",
            'outfit_simple' => "Une chemise à carreaux, un jean et un bandana autour du cou.",
        ],
        [
            'name' => 'Shérif Amos Pike',
            'essential' => true,
            'killer' => false,
            'presentation' => "Shérif de Silver Creek depuis vingt ans. Lent, têtu, honnête, tu ne lâches jamais une piste.",
            'backstory' => "Stone a financé ta dernière élection. Tu lui dois ton étoile, et tu détestes ça.",
            'relationships' => "Ruth Callahan : une vieille amie, la patronne du saloon.\nCole Maddox : un bagarreur, mais pas un tueur… du moins tu le crois.\nMei Lin Chow : la blanchisseuse, la plus fine observatrice de la ville.\nRévérend Whitlock (si présent) : il te fait la morale.",
            'secrets' => "Hier, Stone t’a dit, nerveux : « La veuve Byrne est revenue en ville. Je l’ai reconnue. Si elle fait des histoires, tu sais ce que tu as à faire. » Tu n’as pas compris de qui il parlait.\nTu as accepté de l’argent de Stone pour fermer les yeux sur ses affaires.",
            'objectives' => "Trouver le coupable avant que la foule ne pende quelqu’un au hasard.\nDécouvrir qui est « la veuve Byrne ».\nCacher l’argent de Stone.",
            'outfit' => "Gilet, étoile de shérif, chapeau, moustache, ceinturon.",
            'outfit_colors' => "Noir et brun, étoile dorée, menottes en jouet.",
            'outfit_simple' => "Une chemise, un gilet et une étoile en papier doré.",
        ],
        [
            'name' => 'Mei Lin Chow',
            'essential' => true,
            'killer' => false,
            'presentation' => "Blanchisseuse et herboriste de Silver Creek. Calme, maligne, tu remarques chaque tache sur chaque chemise.",
            'backstory' => "Venue de Californie avec les ouvriers du chemin de fer, tu as ouvert la blanchisserie avec tes économies. Stone voulait t’expulser pour agrandir la mine.",
            'relationships' => "Ruth Callahan : ta voisine, elle t’a aidée à t’installer.\nCole Maddox : un client bourru et gentil.\nShérif Amos Pike : il t’écoute, contrairement aux autres.\nDoc Hollis (si présent) : tu lui fournis des plantes médicinales.",
            'secrets' => "À 22h40, en revenant à la blanchisserie, tu as vu Ruth jeter un tablier dans ton poêle. Avant qu’il brûle, tu as vu qu’il était taché de sang.\nRuth t’a souri et a dit : « Du sang de poulet. » Tu n’as rien répondu.\nStone t’avait donné une semaine pour quitter ta boutique.",
            'objectives' => "Décider si tu dis ce que tu as vu, alors que Ruth t’a toujours aidée.\nNe pas être accusée : Stone voulait t’expulser.\nGarder ta boutique.",
            'outfit' => "Tunique à col montant, pantalon ample, tablier de blanchisseuse.",
            'outfit_colors' => "Bleu indigo et blanc, panier à linge, sachets d’herbes.",
            'outfit_simple' => "Une chemise boutonnée, un pantalon ample et un panier à linge.",
        ],
        // ---------------------------------------------------------------- À ajouter dans l'ordre (5 à 10 joueurs)
        [
            'name' => 'Abigail Stone',
            'essential' => false,
            'killer' => false,
            'presentation' => "Épouse de Jebediah Stone, venue de Boston. Distinguée, malheureuse, tu détestes cette ville poussiéreuse.",
            'backstory' => "Ton mari te traitait comme un meuble. Mort, il te laisse la mine.",
            'relationships' => "Révérend Whitlock : ton confident.\nKid Rawlins : il te fait la cour, ça te flatte.",
            'secrets' => "Tu comptais t’enfuir demain avec l’argent du coffre.\nÀ 22h15, tu as vu Ruth parler à ton mari à voix basse au bout du bar. Il est devenu tout pâle.",
            'objectives' => "Hériter de la mine et repartir à Boston.\nCacher ton projet de fuite.\nQue personne ne te soupçonne.",
            'outfit' => "Robe de ville à tournure, chapeau à fleurs, ombrelle.",
            'outfit_colors' => "Bleu pâle et blanc, gants, camée au cou.",
            'outfit_simple' => "Une robe claire, un chapeau et un parapluie comme ombrelle.",
        ],
        [
            'name' => 'Kid Rawlins',
            'essential' => false,
            'killer' => false,
            'presentation' => "Jeune pistolero, dix-neuf ans. Vantard, rapide, tu veux devenir une légende.",
            'backstory' => "Stone t’a engagé comme garde du corps la semaine dernière. Tu as échoué ta première mission.",
            'relationships' => "Abigail Stone : la femme de ton patron. Tu l’admires un peu trop.\nCole Maddox : il se moque de toi.",
            'secrets' => "Tu devais garder la porte de l’arrière-salle. À 22h25, tu l’as quittée pour jouer aux cartes.\nTu n’as jamais tué personne.",
            'objectives' => "Cacher que tu as quitté ton poste.\nProuver que tu es un vrai pistolero.\nProtéger Abigail.",
            'outfit' => "Chemise, gilet, chapeau trop grand, deux étuis à pistolet.",
            'outfit_colors' => "Noir et argent, éperons, foulard.",
            'outfit_simple' => "Une chemise noire, un jean et un chapeau.",
        ],
        [
            'name' => 'Révérend Josiah Whitlock',
            'essential' => false,
            'killer' => false,
            'presentation' => "Prédicateur de Silver Creek. Tonitruant, moralisateur, tu tonnes contre le whisky… et tu en bois.",
            'backstory' => "Tu as volé l’argent de la quête pour rembourser des dettes de jeu.",
            'relationships' => "Abigail Stone : ta paroissienne fidèle.\nBelle Fontaine : une pécheresse que tu veux sauver.",
            'secrets' => "Tes vols dans la quête.\nÀ 22h35, tu as vu Ruth sortir de l’arrière-salle en s’essuyant les mains.",
            'objectives' => "Cacher tes vols.\nFaire un sermon sur le châtiment des pécheurs.\nTrouver le coupable pour le salut de la ville.",
            'outfit' => "Redingote noire, col blanc, chapeau plat, bible.",
            'outfit_colors' => "Noir et blanc, croix, flasque cachée.",
            'outfit_simple' => "Une chemise noire, un col blanc en papier et un gros livre.",
        ],
        [
            'name' => 'Belle Fontaine',
            'essential' => false,
            'killer' => false,
            'presentation' => "Chanteuse du saloon, venue de La Nouvelle-Orléans. Charmeuse, drôle, tu sais tout ce qui se dit au bar.",
            'backstory' => "Stone te devait des mois de cachets. Il riait quand tu les réclamais.",
            'relationships' => "Ruth Callahan : ta patronne, comme une grande sœur.\nRévérend Whitlock : il te sermonne… et te regarde chanter.",
            'secrets' => "Tu as menacé Stone de révéler qu’il trichait aux cartes.\nÀ 22h10, Ruth t’a demandé de chanter plus fort pendant le prochain quart d’heure. Tu as trouvé ça bizarre.",
            'objectives' => "Récupérer ton argent.\nProtéger Ruth.\nQuitter Silver Creek pour San Francisco.",
            'outfit' => "Robe de saloon à volants, plume dans les cheveux, éventail.",
            'outfit_colors' => "Rouge et noir, bas résille, ruban au cou.",
            'outfit_simple' => "Une jupe à volants, un haut noir et une plume dans les cheveux.",
        ],
        [
            'name' => 'Doc Hollis',
            'essential' => false,
            'killer' => false,
            'presentation' => "Médecin de Silver Creek. Ivrogne, cynique, mais le meilleur chirurgien à cent miles.",
            'backstory' => "Tu as perdu ta licence à Chicago après une opération ratée.",
            'relationships' => "Mei Lin Chow : elle te fournit des plantes.\nShérif Amos Pike : il te réveille toujours trop tôt.",
            'secrets' => "Ta licence perdue.\nEn examinant le corps, tu as vu que le coup venait d’en bas : le tueur est plus petit que Stone. Cole est bien plus grand que lui.",
            'objectives' => "Rester assez sobre pour aider l’enquête.\nCacher ton passé.\nNe pas laisser pendre un innocent.",
            'outfit' => "Costume froissé, chapeau melon, sacoche de médecin, lunettes.",
            'outfit_colors' => "Gris et brun, flasque, stéthoscope.",
            'outfit_simple' => "Une vieille veste, un chapeau et une petite valise.",
        ],
        [
            'name' => 'Gideon Marsh',
            'essential' => false,
            'killer' => false,
            'presentation' => "Agent de la compagnie de chemin de fer, venu de l’Est. Poli, calculateur, tu achètes des terres pour la future ligne.",
            'backstory' => "Tu devais racheter la mine à Stone demain. Le contrat n’est pas signé.",
            'relationships' => "Cole Maddox : il déteste ta compagnie.\nAbigail Stone : la nouvelle propriétaire de la mine, peut-être.",
            'secrets' => "Tu sais que le titre de propriété de Stone était faux : les registres de la ville parlent d’un premier propriétaire en 1874.",
            'objectives' => "Racheter la mine, quel que soit son propriétaire.\nDécouvrir à qui elle appartient vraiment.\nNe pas te faire lyncher par les mineurs.",
            'outfit' => "Costume trois-pièces de citadin, chapeau melon, montre à gousset.",
            'outfit_colors' => "Gris perle, mallette, lunettes rondes.",
            'outfit_simple' => "Une chemise, un gilet et une mallette.",
        ],
    ],
];
