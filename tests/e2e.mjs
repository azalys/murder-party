// Parcours complet : soirée, 2 personnages, 2 inscriptions, attribution,
// échec puis réussite d'envoi, et contrôle du contenu de chaque e-mail.
import { chromium } from 'playwright';
import { readdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';
import assert from 'node:assert/strict';

const BASE = process.env.BASE_URL;
const FAIL = process.env.FAIL_URL;
const OUTBOX = process.env.OUTBOX;
const SHOTS = process.env.SHOTS;

let passed = 0;
async function check(label, fn) {
  try {
    await fn();
    passed++;
    console.log(`  ✓ ${label}`);
  } catch (error) {
    console.error(`  ✗ ${label}\n    ${error.message}`);
    process.exitCode = 1;
    throw error;
  }
}

const outbox = () => {
  try {
    return readdirSync(OUTBOX).sort().map((f) => JSON.parse(readFileSync(join(OUTBOX, f), 'utf8')));
  } catch {
    return [];
  }
};

const IRENE = {
  name: 'Comtesse Irène Delaunay',
  presentation: 'Veuve élégante, reine des salons parisiens.',
  backstory: 'Ruinée en secret, elle vient pour obtenir un prêt.',
  relationships: 'Docteur Victor Morel : ton médecin, il en sait trop.',
  secrets: 'SECRET-IRENE : tu as vendu les bijoux de famille.',
  objectives: 'Obtenir le prêt.\nGarder ton secret.',
  outfit: 'Robe longue noire et gants.',
  outfit_colors: 'Noir et argent, un collier de perles.',
  outfit_simple: 'Une tenue noire et un foulard.',
};
const VICTOR = {
  name: 'Docteur Victor Morel',
  presentation: 'Médecin de famille respecté.',
  backstory: 'Il a été invité par la comtesse.',
  relationships: 'Comtesse Irène Delaunay : ta patiente.',
  secrets: 'SECRET-VICTOR : tu as falsifié un certificat de décès.',
  objectives: 'Faire disparaître le certificat.',
  outfit: 'Costume trois pièces.',
  outfit_colors: 'Gris, avec une sacoche de médecin.',
  outfit_simple: 'Chemise blanche et pantalon sombre.',
};

const browser = await chromium.launch();
const jsErrors = [];
const watch = (page) => {
  page.on('pageerror', (e) => jsErrors.push(e.message));
  page.on('console', (m) => m.type() === 'error' && jsErrors.push(m.text()));
  page.on('dialog', (d) => d.accept());
};

try {
  // Organisateur sur téléphone.
  const orgaCtx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
  const orga = await orgaCtx.newPage();
  watch(orga);

  console.log('Espace organisateur');
  await check('accès refusé sans connexion', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    assert.match(orga.url(), /connexion\.php$/);
    await orga.goto(`${BASE}/organisateur/personnages.php`);
    assert.match(orga.url(), /connexion\.php$/);
  });

  await check('mauvais mot de passe refusé', async () => {
    await orga.fill('#email', 'orga@example.test');
    await orga.fill('#password', 'pas-le-bon-mot-de-passe');
    await orga.click('button[type=submit]');
    await orga.getByText('E-mail ou mot de passe incorrect.').waitFor();
  });

  await check('connexion', async () => {
    await orga.fill('#password', 'mot-de-passe-de-test');
    await orga.click('button[type=submit]');
    await orga.waitForURL(`${BASE}/organisateur/`);
    await orga.getByRole('heading', { name: /Inscrits/ }).waitFor();
  });

  await check('envoi bloqué tant que la soirée est incomplète (message affiché)', async () => {
    await orga.getByText('Renseigne la date, l’heure et le lieu').waitFor();
  });

  await check('informations de la soirée', async () => {
    await orga.goto(`${BASE}/organisateur/soiree.php`);
    await orga.fill('#name', 'Le Dernier Toast');
    await orga.fill('#pitch', 'Un dîner chic, un toast de trop.');
    await orga.fill('#event_date', '2027-02-13');
    await orga.fill('#event_time', '20:30');
    await orga.fill('#location', 'Manoir des Ifs, 12 rue des Lilas, Lyon');
    await orga.click('form.card button[type=submit]');
    await orga.getByText('Informations de la soirée enregistrées.').waitFor();
  });

  for (const c of [IRENE, VICTOR]) {
    await check(`création de la fiche « ${c.name} »`, async () => {
      await orga.goto(`${BASE}/organisateur/personnage.php`);
      await orga.fill('#name', c.name);
      for (const [field, value] of Object.entries(c)) {
        if (field !== 'name') await orga.fill(`#${field}`, value);
      }
      await orga.click('form.card button[type=submit]');
      await orga.getByText(`Fiche « ${c.name} » enregistrée.`).waitFor();
    });
  }

  await check('modification d’une fiche', async () => {
    await orga.goto(`${BASE}/organisateur/personnages.php`);
    await orga.getByRole('link', { name: VICTOR.name }).first().click();
    await orga.fill('#presentation', VICTOR.presentation + ' Toujours ponctuel.');
    VICTOR.presentation += ' Toujours ponctuel.';
    await orga.click('form.card button[type=submit]');
    await orga.getByText(`Fiche « ${VICTOR.name} » enregistrée.`).waitFor();
    assert.equal(await orga.inputValue('#presentation'), VICTOR.presentation);
  });

  // Visiteurs : nouveau navigateur, sans session.
  console.log('Page publique');
  const pubCtx = await browser.newContext({ viewport: { width: 375, height: 812 }, isMobile: true, hasTouch: true });
  const pub = await pubCtx.newPage();
  watch(pub);

  await check('infos de la soirée visibles, aucun personnage', async () => {
    await pub.goto(BASE + '/');
    const html = await pub.content();
    assert.match(html, /Le Dernier Toast/);
    assert.match(html, /Samedi 13 février 2027/);
    assert.match(html, /20h30/);
    assert.match(html, /Manoir des Ifs/);
    for (const secret of [IRENE.name, VICTOR.name, 'SECRET-IRENE', 'SECRET-VICTOR']) {
      assert.ok(!html.includes(secret), `la page publique contient « ${secret} »`);
    }
    await pub.screenshot({ path: join(SHOTS, '1-public.png'), fullPage: true });
  });

  await check('champs obligatoires', async () => {
    await pub.click('button[type=submit]');
    await pub.getByText('Indique ton prénom.').waitFor();
    await pub.getByText('Indique ton adresse e-mail.').waitFor();
  });

  const confirmation = 'Ton inscription est enregistrée. Tu recevras ta fiche personnage par e-mail dès que ton rôle aura été attribué.';
  for (const [name, email] of [['Alice', 'alice@example.test'], ['Bob', 'Bob@Example.test']]) {
    await check(`inscription de ${name}`, async () => {
      await pub.goto(BASE + '/');
      await pub.fill('#first_name', name);
      await pub.fill('#email', email);
      await pub.click('button[type=submit]');
      await pub.getByText(confirmation).waitFor();
    });
  }
  await pub.screenshot({ path: join(SHOTS, '2-public-ok.png'), fullPage: true });

  await check('une seule inscription par e-mail (casse ignorée)', async () => {
    await pub.goto(BASE + '/');
    await pub.fill('#first_name', 'Robert');
    await pub.fill('#email', 'bob@example.TEST');
    await pub.click('button[type=submit]');
    await pub.getByText('Cette adresse e-mail est déjà inscrite pour cette soirée.').waitFor();
  });

  await check('un visiteur ne peut pas lire l’espace organisateur', async () => {
    const res = await pub.request.get(`${BASE}/organisateur/personnage.php?id=1`, { maxRedirects: 0 });
    assert.equal(res.status(), 303);
    const text = await res.text();
    assert.ok(!text.includes('SECRET-IRENE'));
  });

  console.log('Attribution');
  const card = (name) => orga.locator('li.participant', { has: orga.getByRole('heading', { name, exact: true }) });

  await check('2 inscrits « À attribuer »', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    assert.equal(await orga.locator('li.participant').count(), 2);
    assert.equal(await card('Alice').locator('.badge').innerText(), 'À attribuer');
    assert.equal(await card('Bob').locator('.badge').innerText(), 'À attribuer');
    assert.match(await card('Bob').innerText(), /bob@example\.test/);
  });

  await check('attribution de la comtesse à Alice', async () => {
    await card('Alice').locator('select').selectOption({ label: IRENE.name });
    await card('Alice').getByRole('button', { name: 'Attribuer' }).click();
    await orga.getByText(`Alice jouera ${IRENE.name}.`).waitFor();
    assert.equal(await card('Alice').locator('.badge').innerText(), 'Prêt à envoyer');
  });

  await check('un personnage attribué n’est plus proposé aux autres', async () => {
    const options = await card('Bob').locator('select option').allInnerTexts();
    assert.ok(!options.includes(IRENE.name), options.join(', '));
    assert.ok(options.includes(VICTOR.name));
  });

  await check('le serveur refuse d’attribuer deux fois le même personnage', async () => {
    const form = card('Bob').locator('form.assign');
    const csrf = await form.locator('input[name=csrf]').inputValue();
    const participantId = await form.locator('input[name=participant_id]').inputValue();
    const ireneId = await card('Alice').locator('select').inputValue();
    const res = await orga.request.post(`${BASE}/organisateur/`, {
      form: { csrf, action: 'assign', participant_id: participantId, character_id: ireneId },
      maxRedirects: 0,
    });
    assert.equal(res.status(), 303);
    await orga.goto(`${BASE}/organisateur/`);
    await orga.getByText('Ce personnage est déjà attribué à Alice.').waitFor();
    assert.equal(await card('Bob').locator('.badge').innerText(), 'À attribuer');
  });

  await check('attribution du docteur à Bob', async () => {
    await card('Bob').locator('select').selectOption({ label: VICTOR.name });
    await card('Bob').getByRole('button', { name: 'Attribuer' }).click();
    await orga.getByText(`Bob jouera ${VICTOR.name}.`).waitFor();
  });

  console.log('Envoi');
  await check('confirmation avant envoi : prénom, adresse, personnage', async () => {
    await card('Alice').getByRole('link', { name: 'Envoyer la fiche' }).click();
    const recap = await orga.locator('.recap').innerText();
    assert.match(recap, /Alice/);
    assert.match(recap, /alice@example\.test/);
    assert.match(recap, new RegExp(IRENE.name));
    assert.equal(outbox().length, 0, 'aucun e-mail ne doit partir avant confirmation');
    await orga.screenshot({ path: join(SHOTS, '3-confirmation.png'), fullPage: true });
  });

  await check('échec d’envoi : état « Échec » et erreur affichée', async () => {
    const id = new URL(orga.url()).searchParams.get('id');
    await orga.goto(`${FAIL}/organisateur/envoyer.php?id=${id}`);
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.waitForURL(/\/organisateur\/#p/);
    await orga.getByText(/L’envoi à Alice a échoué : Impossible de joindre Resend/).waitFor();
    const alice = card('Alice');
    assert.equal(await alice.locator('.badge').innerText(), 'Échec');
    assert.match(await alice.locator('.send-error').innerText(), /Échec du dernier envoi/);
    await alice.getByRole('link', { name: 'Réessayer l’envoi' }).waitFor();
    await orga.screenshot({ path: join(SHOTS, '4-echec.png'), fullPage: true });
  });

  await check('nouvel essai réussi pour Alice', async () => {
    const href = await card('Alice').getByRole('link', { name: 'Réessayer l’envoi' }).getAttribute('href');
    await orga.goto(BASE + href);
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.getByText(`Fiche « ${IRENE.name} » envoyée à Alice (alice@example.test).`).waitFor();
    assert.equal(await card('Alice').locator('.badge').innerText(), 'Envoyé');
    assert.match(await card('Alice').innerText(), /Dernier envoi : \d/);
    await card('Alice').getByRole('link', { name: 'Renvoyer la fiche' }).waitFor();
  });

  await check('envoi réussi pour Bob', async () => {
    await card('Bob').getByRole('link', { name: 'Envoyer la fiche' }).click();
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.getByText(`Fiche « ${VICTOR.name} » envoyée à Bob (bob@example.test).`).waitFor();
    assert.equal(await card('Bob').locator('.badge').innerText(), 'Envoyé');
    await orga.screenshot({ path: join(SHOTS, '5-envoyes.png'), fullPage: true });
  });

  console.log('Contenu des e-mails');
  const mails = outbox();
  await check('exactement 2 e-mails, un par participant', async () => {
    assert.equal(mails.length, 2);
    assert.deepEqual(mails.map((m) => m.to).sort(), ['alice@example.test', 'bob@example.test']);
  });

  const expectations = [
    ['alice@example.test', 'Alice', IRENE, VICTOR],
    ['bob@example.test', 'Bob', VICTOR, IRENE],
  ];
  for (const [to, firstName, mine, other] of expectations) {
    const mail = mails.find((m) => m.to === to);
    await check(`e-mail de ${firstName} : objet, salutation, rappel, fin`, async () => {
      assert.equal(mail.subject, 'Ta fiche personnage pour Le Dernier Toast');
      assert.ok(mail.text.startsWith(`Salut ${firstName}, tu joueras ${mine.name} !`), mail.text.slice(0, 80));
      assert.match(mail.html, new RegExp(`Salut ${firstName}, tu joueras ${mine.name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')} !`));
      for (const body of [mail.text, mail.html]) {
        assert.match(body, /Samedi 13 février 2027 à 20h30/);
        assert.match(body, /Manoir des Ifs, 12 rue des Lilas, Lyon/);
        assert.match(body, /Garde cette fiche pour toi jusqu’à la soirée\./);
      }
      assert.ok(mail.text.trim().endsWith('Garde cette fiche pour toi jusqu’à la soirée.'));
    });
    await check(`e-mail de ${firstName} : toute SA fiche, rien de l’autre`, async () => {
      for (const [field, value] of Object.entries(mine)) {
        for (const line of value.split('\n')) {
          assert.ok(mail.text.includes(line), `texte : manque ${field}`);
        }
      }
      assert.match(mail.html, /Comment t’habiller/);
      assert.match(mail.text, /COMMENT T’HABILLER/);
      assert.ok(mail.html.includes(mine.secrets.split(' : ')[0]));
      for (const field of ['secrets', 'backstory', 'objectives', 'outfit', 'outfit_simple']) {
        assert.ok(!mail.text.includes(other[field]) && !mail.html.includes(other[field]), `contient ${field} de l’autre personnage`);
      }
    });
  }

  await check('renvoi explicite : confirmation puis 3ᵉ e-mail à Bob', async () => {
    await card('Bob').getByRole('link', { name: 'Renvoyer la fiche' }).click();
    await orga.getByText(/Cette fiche a déjà été envoyée le/).waitFor();
    await orga.getByRole('button', { name: 'Confirmer le renvoi' }).click();
    await orga.getByText(`Fiche « ${VICTOR.name} » envoyée à Bob (bob@example.test).`).waitFor();
    const all = outbox();
    assert.equal(all.length, 3);
    assert.equal(all.filter((m) => m.to === 'bob@example.test').length, 2);
  });

  await check('changer de personnage remet l’envoi à faire', async () => {
    await card('Bob').locator('select').selectOption({ label: '— Aucun —' });
    await card('Bob').getByRole('button', { name: 'Attribuer' }).click();
    await orga.getByText('Personnage retiré à Bob.').waitFor();
    assert.equal(await card('Bob').locator('.badge').innerText(), 'À attribuer');
    await card('Bob').locator('select').selectOption({ label: VICTOR.name });
    await card('Bob').getByRole('button', { name: 'Attribuer' }).click();
    assert.equal(await card('Bob').locator('.badge').innerText(), 'Prêt à envoyer');
    await card('Bob').getByRole('link', { name: 'Envoyer la fiche' }).waitFor();
  });

  await check('jeton CSRF obligatoire', async () => {
    const res = await orga.request.post(`${BASE}/organisateur/`, {
      form: { action: 'delete', participant_id: '1' },
    });
    assert.equal(res.status(), 403);
    await orga.goto(`${BASE}/organisateur/`);
    assert.equal(await orga.locator('li.participant').count(), 2);
  });

  await check('déconnexion', async () => {
    await orga.getByRole('button', { name: 'Déconnexion' }).click();
    await orga.waitForURL(/connexion\.php$/);
    await orga.goto(`${BASE}/organisateur/`);
    assert.match(orga.url(), /connexion\.php$/);
  });

  await check('aucune erreur JavaScript', async () => {
    assert.deepEqual(jsErrors, []);
  });

  console.log(`\n${passed} vérifications réussies.`);
} finally {
  await browser.close();
}
