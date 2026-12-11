# Murder party

Site pour organiser des murder parties, autant que tu veux :

- **organisateurs** : chacun crée son compte sur le site, puis ses murder parties. Pour chaque soirée, il écrit les fiches personnages, attribue les rôles et envoie à chaque joueur sa fiche par e-mail ;
- **joueurs** : ils s’inscrivent sans compte (prénom + e-mail) via le lien d’inscription de la soirée.

Un organisateur ne voit que ses propres soirées. Le lien d’inscription contient un identifiant aléatoire et n’affiche que le nom, le pitch, la date, l’heure et le lieu.

**Technique** : PHP 8.1+ sans framework (extensions `pdo_pgsql`, `curl`, `intl`), HTML, CSS, JavaScript, PostgreSQL 13+. Les e-mails partent par l’API [Resend](https://resend.com). Aucune dépendance PHP ou JS à installer. Node.js et Playwright servent uniquement aux tests.

## Lancer le site en local (Mac)

1. Crée la base (PostgreSQL déjà installé avec `brew install postgresql@16`) :

   ```bash
   psql postgres -c "CREATE ROLE murderparty LOGIN PASSWORD 'murderparty';"
   ```

   ```bash
   createdb -O murderparty murderparty && createdb -O murderparty murderparty_test
   ```

2. Copie la configuration, puis adapte `.env` :

   ```bash
   cp .env.example .env
   ```

3. Crée les tables :

   ```bash
   php bin/migrate.php
   ```

4. Lance le serveur :

   ```bash
   php -S localhost:8000 -t public
   ```

Ouvre http://localhost:8000, puis clique sur **Créer un compte organisateur**.

## Comptes organisateur

- **Depuis le site** : `/organisateur/creer-compte.php` (e-mail + mot de passe de 6 caractères minimum).
- **Code d’invitation** : si `ORGANIZER_SIGNUP_CODE` est rempli dans `.env`, il faut ce code pour créer un compte. C’est conseillé en ligne : sans code, n’importe qui pourrait créer un compte et envoyer des e-mails depuis ton domaine.
- **En ligne de commande**, utile aussi pour changer un mot de passe oublié :

  ```bash
  php bin/create-organizer.php toi@example.fr
  ```

## Codes d’accès payants (Stripe)

Le compte organisateur est gratuit ; **chaque murder party se crée avec un code d’accès** (9,90 € par défaut, `PARTY_PRICE_CENTS`).

1. L’acheteur paie sur `/acheter.php` (Stripe Checkout : carte, Apple Pay, Google Pay).
2. Son code (`MP-XXXX-XXXX`) s’affiche sur `/merci.php` et part par e-mail. Le webhook `/stripe-webhook.php` le crée aussi si la page est fermée trop tôt : un seul code et un seul e-mail par paiement.
3. Dans « Mes murder parties », il saisit le code dans « Codes d’accès » : 1 soirée de plus à créer. Créer une soirée (vide ou depuis un scénario) consomme un code ; supprimer la soirée ne le rend pas.

Réglages dans `deploy.env` : `STRIPE_SECRET_KEY` et `STRIPE_WEBHOOK_SECRET` (webhook vers `https://TON-SITE/stripe-webhook.php`, événement `checkout.session.completed`). Sans clé, l’achat affiche « pas encore ouvert ».

- Offrir des codes : `php bin/create-codes.php 3` (sur le serveur, dans `~/murder-party`).
- Compte sans limite (toi) : `php bin/create-codes.php --unlimited ton@email.fr`.

## Configurer l’envoi des e-mails (Resend)

1. Crée un compte sur https://resend.com et ajoute ton domaine dans **Domains** (enregistrements DNS à ajouter chez ton hébergeur de domaine).
2. Crée une clé dans **API Keys**, avec l’autorisation *Sending access*.
3. Dans `.env` :

   ```
   MAIL_TRANSPORT=resend
   RESEND_API_KEY=re_…
   MAIL_FROM="Murder party <murder@ton-domaine.fr>"
   ```

   `MAIL_FROM` doit utiliser le domaine vérifié. `MAIL_REPLY_TO` (facultatif) reçoit les réponses des joueurs. `MAIL_DAILY_LIMIT` limite le nombre d’e-mails par organisateur sur 24 h (300 par défaut).

Pour essayer sans rien envoyer : `MAIL_TRANSPORT=outbox`. Chaque e-mail est alors écrit en JSON dans `storage/outbox/`.

## Webapp

Le site s’installe sur l’écran d’accueil d’un téléphone (« Ajouter à l’écran d’accueil ») avec son icône (`public/icons/`, régénérées par `node tests/render-icons.mjs public/icons`). Sans connexion, une page claire s’affiche ; les pages privées ne sont jamais mises en cache.

## Scénarios prêts à jouer

Sur **Mes murder parties**, « Créer avec ce scénario » crée une soirée complète : nom, pitch, 10 fiches personnages, déroulé et solution.

| Thème | Titre | Cadre |
|---|---|---|
| Médiéval | Le Banquet de Haute-Roche | Un château enneigé, en 1350 |
| Renaissance | Le Dernier Carnaval des Moretti | Un bal masqué à Venise, en 1526 |
| Pirates | La Dernière Nuit de l’Albatros | Un navire pirate dans les Caraïbes, en 1720 |
| Western | Règlement de comptes à Silver Creek | Un saloon du Nevada, en 1882 |
| Années folles | Minuit au Lys Pourpre | Un cabaret de Montmartre, en 1926 |
| Polar années 50 | Coupez ! à l’hôtel Bellerive | Un palace de la Riviera, en 1955 |
| Contemporain | Dernière cuvée au Domaine des Saules | Un domaine viticole de Bourgogne, un soir d’orage |
| Futur | Silence sur Méridienne | Une station de recherche en orbite de Mars, en 2187 |

Chaque scénario a une **image de couverture** (`public/covers/`), affichée sur la page d’inscription et dans la liste de l’organisateur, et chaque personnage une **illustration de sa tenue** (`public/avatars/`), envoyée avec sa fiche. Pour une soirée créée avant l’arrivée des avatars : `php bin/attach-avatars.php`.

Chaque scénario se joue **de 4 à 10 joueurs**, et l’un d’eux est le tueur :

- **4 personnages indispensables** (le tueur et les témoins clés) suffisent pour résoudre l’enquête. Ils sont en tête de liste, avec un badge.
- **6 personnages en plus**, à ajouter dans l’ordre : fausses pistes et intrigues secondaires.
- **Notes de l’organisateur** (page Soirée) : déroulé conseillé et révélations à annoncer, sans spoiler.
- **Solution** : cachée par défaut, à n’ouvrir qu’à la fin.

Tout reste modifiable. `php tests/scenarios.php` vérifie la cohérence des scénarios : un seul tueur, parmi les indispensables, et toutes les rubriques remplies.

## L’organisateur peut jouer

1. Sur la page **Inscrits**, « Je joue aussi » t’inscrit avec l’adresse de ton compte.
2. « Attribuer au hasard » donne un rôle à chaque inscrit sans que personne ne choisisse. Les rôles indispensables partent en premier.
3. Tant que tu joues dans la soirée, les fiches sont masquées. Il faut cliquer sur « Afficher la fiche quand même » pour en lire une.
4. Pendant la partie, lis les annonces du déroulé sans ouvrir la solution. À la fin, laisse un autre joueur lire la solution.

## Déroulé pour une soirée

1. **Nouvelle murder party** : nom, pitch sans spoiler, date, heure, lieu. La page **Soirée** donne le lien d’inscription à partager.
2. **Personnages** : une fiche par rôle. Toutes les rubriques sont facultatives sauf le nom.
3. **Inscrits** : choisis un personnage pour chaque inscrit. Un personnage ne peut être attribué qu’à une seule personne, et seulement dans sa soirée.
4. **Envoyer la fiche** : un écran récapitule le prénom, l’adresse et le personnage avant l’envoi. L’envoi est bloqué tant que la date, l’heure et le lieu manquent.
   - En cas d’échec, l’erreur s’affiche avec un bouton « Réessayer l’envoi ».
   - Après un envoi réussi, la date s’affiche avec un bouton « Renvoyer la fiche ».
   - Si tu changes le personnage d’un inscrit, son état revient à « Prêt à envoyer ».
5. **Supprimer une murder party** (page Soirée) : recopie son nom pour confirmer. Ses inscrits et ses fiches sont supprimés aussi.

Une même adresse e-mail peut s’inscrire à plusieurs soirées, mais une seule fois par soirée.

## Sécurité

- Les clés (base, Resend, Stripe) restent dans `deploy.env` sur ton ordinateur et dans `.env` sur le serveur (lisible par ton compte seul), jamais dans Git. La racine web est `public/` : `src/`, `bin/`, `migrations/` et `.env` ne sont pas accessibles depuis le navigateur.
- Chaque page organisateur vérifie que la soirée appartient au compte connecté. La base refuse d’attribuer un personnage d’une autre soirée.
- Mots de passe hashés (`password_hash`), session régénérée à la connexion, déconnexion après 8 h d’inactivité.
- Limites de tentatives :
  - connexion : bloquée après 5 erreurs en 15 minutes ;
  - création de compte : 5 par heure et par adresse IP ;
  - inscription de joueurs : 20 par heure et par adresse IP, plus un piège anti-robot.
- Jeton CSRF sur tous les formulaires. En-têtes de sécurité stricts (CSP, pas d’iframe).

## Mise en ligne (`./deploy.sh`)

Depuis ton ordinateur, à la racine du projet :

```bash
./deploy.sh
```

1. Lance les tests de bout en bout. S’ils échouent, rien n’est mis en ligne.
2. Envoie le dernier commit au serveur par SSH. Les modifications non commitées ne partent pas : le script le signale.
3. Écrit le `.env` du serveur à partir de `deploy.env` : base, clé Resend, clés Stripe, code d’invitation.
4. Applique les migrations, puis remplace l’ancienne version d’un coup. Si une étape échoue, l’ancienne version reste en ligne.
5. Vérifie que `SITE_URL` sert bien la nouvelle version.

**La première fois :**

1. Copie les réglages, puis complète `deploy.env`. Ce fichier reste sur ton ordinateur et n’est pas versionné.

   ```bash
   cp deploy.env.example deploy.env
   ```

2. Dans l’admin alwaysdata (*Web > Sites*), crée un site PHP dont le répertoire racine est `/murder-party/public/`.
3. Pour ne plus taper le mot de passe SSH (une seule fois) :

   ```bash
   ./deploy.sh --cle
   ```

`./deploy.sh --sans-tests` saute les tests (déconseillé).

## Tests

```bash
npm install && npm run test:e2e
```

Le test vérifie d’abord les scénarios, puis **vide la base** `murderparty_test` et vérifie 62 points dans le navigateur :

- création de compte depuis le site, connexion ;
- deux soirées, deux personnages, deux inscriptions, doublon d’e-mail refusé dans une même soirée ;
- **isolement** : un autre organisateur ne voit ni ne modifie rien ;
- attribution unique, dans la bonne soirée ;
- échec d’envoi puis nouvel essai, renvoi, suppression d’une soirée ;
- soirée créée depuis un scénario, organisateur qui joue, attribution au hasard des 4 rôles indispensables ;
- **contenu de chaque e-mail** : bon destinataire, sa fiche complète, aucune information de l’autre personnage.
