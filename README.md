# Murder party

Site pour **une** soirée de murder party :

- une page publique d’inscription (prénom + e-mail, sans compte) ;
- un espace organisateur protégé (`/organisateur/`) pour gérer la soirée, les fiches personnages, l’attribution des rôles et l’envoi de chaque fiche par e-mail.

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

Page publique : http://localhost:8000. Espace organisateur : http://localhost:8000/organisateur/

## Créer le compte organisateur

```bash
php bin/create-organizer.php toi@example.fr
```

Le mot de passe est demandé au clavier (12 caractères minimum). Relancer la même commande change le mot de passe. Il n’y a pas d’inscription organisateur sur le site.

## Configurer l’envoi des e-mails (Resend)

1. Crée un compte sur https://resend.com et ajoute ton domaine dans **Domains** (enregistrements DNS à ajouter chez ton hébergeur de domaine).
2. Crée une clé dans **API Keys**, avec l’autorisation *Sending access*.
3. Dans `.env` :

   ```
   MAIL_TRANSPORT=resend
   RESEND_API_KEY=re_…
   MAIL_FROM="Murder party <murder@ton-domaine.fr>"
   ```

   `MAIL_FROM` doit utiliser le domaine vérifié. `MAIL_REPLY_TO` (facultatif) reçoit les réponses des joueurs.

Pour essayer sans rien envoyer : `MAIL_TRANSPORT=outbox`. Chaque e-mail est alors écrit en JSON dans `storage/outbox/`.

## Déroulé

1. **Soirée** : nom, pitch sans spoiler, date, heure, lieu. L’envoi des fiches est bloqué tant que la date, l’heure et le lieu manquent.
2. **Personnages** : une fiche par rôle. Toutes les rubriques sont facultatives sauf le nom.
3. **Inscrits** : choisis un personnage pour chaque inscrit. Un personnage ne peut être attribué qu’à une seule personne.
4. **Envoyer la fiche** : un écran récapitule le prénom, l’adresse et le personnage avant l’envoi. En cas d’échec, l’erreur s’affiche avec un bouton « Réessayer l’envoi ». Après un envoi réussi, la date s’affiche avec un bouton « Renvoyer la fiche ». Si tu changes le personnage d’un inscrit, son état revient à « Prêt à envoyer ».

## Sécurité

- Les clés (base, Resend) restent dans `.env`, côté serveur. La racine web est `public/` : `src/`, `bin/`, `migrations/` et `.env` ne sont pas accessibles depuis le navigateur.
- Les pages organisateur vérifient la session à chaque requête. Les fiches et la liste des inscrits n’apparaissent nulle part ailleurs.
- Mots de passe hashés (`password_hash`), session régénérée à la connexion, déconnexion après 8 h d’inactivité. Au-delà de 5 erreurs de mot de passe en 15 minutes, la connexion est bloquée.
- Jeton CSRF sur tous les formulaires. En-têtes de sécurité stricts (CSP, pas d’iframe).
- Inscription : un piège anti-robot et 20 inscriptions par heure au maximum depuis une même adresse IP.

## Mise en ligne

Hébergement PHP avec PostgreSQL et HTTPS (par exemple alwaysdata) :

1. Fais pointer la racine web sur `public/`.
2. Crée `.env` à la racine du projet avec `APP_ENV=production`.
3. Lance `php bin/migrate.php`, puis `php bin/create-organizer.php`.

## Tests

```bash
npm install && npm run test:e2e
```

Le test **vide la base** `murderparty_test` puis vérifie 33 points :

- soirée, deux personnages, deux inscriptions, doublon d’e-mail refusé ;
- attribution unique ;
- échec d’envoi puis nouvel essai, renvoi ;
- protection de l’espace organisateur et CSRF ;
- **contenu de chaque e-mail** : bon destinataire, sa fiche complète, aucune information de l’autre personnage.
