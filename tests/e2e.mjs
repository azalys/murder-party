// Parcours complet : création de compte organisateur sur le site, plusieurs
// murder parties, 2 personnages, 2 inscriptions, attribution, échec puis
// réussite d'envoi, contenu de chaque e-mail, isolement entre organisateurs.
import { chromium } from 'playwright';
import { readdirSync, readFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { createHmac } from 'node:crypto';
import { join } from 'node:path';
import assert from 'node:assert/strict';

const BASE = process.env.BASE_URL;
const FAIL = process.env.FAIL_URL;
const OUTBOX = process.env.OUTBOX;
const SHOTS = process.env.SHOTS;
const STRIPE = process.env.STRIPE_URL;
const PASSWORD = 'mot-de-passe-de-test';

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

// E-mails écrits par le site ; sans `codes`, seulement les fiches (pas les e-mails de code d'accès).
const outbox = (codes = false) => {
  try {
    return readdirSync(OUTBOX).sort().map((f) => JSON.parse(readFileSync(join(OUTBOX, f), 'utf8')))
      .filter((m) => m.to !== 'vente@example.test' && codes !== m.subject.startsWith('Ta fiche personnage'));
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

const realBrowser = await chromium.launch();
// Les tests répondent « Refuser » au bandeau cookies d'avance (sauf le test dédié).
const browser = {
  close: () => realBrowser.close(),
  newContext: async (options = {}) => {
    const context = await realBrowser.newContext(options);
    await context.addInitScript(() => { try { localStorage.setItem('mp-cookies', 'no'); } catch {} });
    return context;
  },
};
const jsErrors = [];
const phone = () => browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
const watch = (page, { expect404 = false } = {}) => {
  page.on('pageerror', (e) => jsErrors.push(e.message));
  page.on('console', (m) => {
    // Les pages 404 voulues (lien inconnu, soirée supprimée) sont vérifiées à part.
    if (expect404 && /status of 404/.test(m.text())) return;
    if (m.type() === 'error') jsErrors.push(m.text());
  });
  // Confirmations : acceptées, sauf si un test pose page.nextDialog = 'dismiss'.
  page.on('dialog', (d) => {
    page.lastDialog = d.message();
    const answer = page.nextDialog || 'accept';
    page.nextDialog = null;
    return answer === 'dismiss' ? d.dismiss() : d.accept();
  });
  return page;
};
const partyIdOf = (url) => new URL(url).searchParams.get('soiree');

try {
  const orga = watch(await (await phone()).newPage());
  let partyA; // id de la soirée principale
  let publicUrl;

  console.log('Compte organisateur');
  await check('accès refusé sans connexion', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    assert.match(orga.url(), /connexion\.php$/);
  });

  await check('accueil : scénarios, prix, lien vers la création de compte', async () => {
    await orga.goto(BASE + '/');
    assert.equal(await orga.locator('.dossier-grid li').count(), 8);
    await orga.getByText('9,90 €').first().waitFor();
    await orga.getByRole('link', { name: 'Choisir mon enquête' }).first().waitFor();
    await orga.locator('.masthead').getByRole('link', { name: 'Se connecter' }).waitFor();
    await orga.goto(`${BASE}/organisateur/creer-compte.php`);
  });

  await check('création de compte : mot de passe trop court, puis différent', async () => {
    await orga.fill('#email', 'Orga@Example.test');
    await orga.fill('#password', 'court');
    await orga.fill('#confirm', 'court');
    await orga.click('form button[type=submit]');
    await orga.getByText('Choisis un mot de passe d’au moins 6 caractères.').waitFor();
    await orga.fill('#password', PASSWORD);
    await orga.fill('#confirm', PASSWORD + 'x');
    await orga.click('form button[type=submit]');
    await orga.getByText('Les deux mots de passe ne correspondent pas.').waitFor();
  });

  await check('création de compte depuis le site', async () => {
    await orga.fill('#password', PASSWORD);
    await orga.fill('#confirm', PASSWORD);
    await orga.click('form button[type=submit]');
    await orga.waitForURL(`${BASE}/organisateur/`);
    await orga.getByText('Ton compte est créé.').waitFor();
    await orga.getByRole('heading', { name: /Les murder parties de la Tanière Geek/ }).waitFor();
    await orga.getByText('orga@example.test').waitFor();
  });

  await check('une seule fois par adresse e-mail', async () => {
    const other = watch(await (await browser.newContext()).newPage());
    await other.goto(`${BASE}/organisateur/creer-compte.php`);
    await other.fill('#email', 'orga@example.test');
    await other.fill('#password', PASSWORD);
    await other.fill('#confirm', PASSWORD);
    await other.click('form button[type=submit]');
    await other.getByText('Un compte existe déjà avec cette adresse.').waitFor();
    await other.context().close();
  });

  await check('un mot de passe de 6 caractères suffit', async () => {
    const six = watch(await (await browser.newContext()).newPage());
    await six.goto(`${BASE}/organisateur/creer-compte.php`);
    await six.fill('#email', 'six@example.test');
    await six.fill('#password', 'abc123');
    await six.fill('#confirm', 'abc123');
    await six.click('form button[type=submit]');
    await six.waitForURL(`${BASE}/organisateur/`);
    await six.getByText('Ton compte est créé.').waitFor();
    await six.context().close();
  });

  await check('déconnexion, mauvais mot de passe, reconnexion', async () => {
    await orga.getByRole('button', { name: 'Déconnexion' }).click();
    await orga.waitForURL(`${BASE}/`);
    await orga.getByText('Tu es déconnecté·e.').waitFor();
    await orga.locator('.masthead').getByRole('link', { name: 'Se connecter' }).click();
    await orga.waitForURL(/connexion\.php$/);
    await orga.fill('#email', 'orga@example.test');
    await orga.fill('#password', 'pas-le-bon-mot-de-passe');
    await orga.click('form button[type=submit]');
    await orga.getByText('E-mail ou mot de passe incorrect.').waitFor();
    await orga.fill('#password', PASSWORD);
    await orga.click('form button[type=submit]');
    await orga.waitForURL(`${BASE}/organisateur/`);
  });

  console.log('Achat d’un scénario (Stripe)');
  const NO_CREDIT = 'Il te faut un code d’accès pour créer une murder party';
  const credits = async () => (await orga.locator('#codes .credits strong').count()) ? Number(await orga.locator('#codes .credits strong').textContent()) : 0;
  await check('sans code, impossible de créer une soirée : chaque scénario se paie', async () => {
    assert.equal(await credits(), 0);
    await orga.getByRole('link', { name: 'Nouvelle murder party' }).click();
    await orga.waitForURL(`${BASE}/organisateur/#codes`);
    await orga.getByText(NO_CREDIT).waitFor();
    const card = orga.locator('li.scenario').first();
    assert.equal(await card.getByRole('button', { name: 'Créer avec ce scénario' }).count(), 0);
    assert.equal(await card.getByRole('link', { name: 'Choisir ce scénario · 9,90 €' }).getAttribute('href'), '/acheter.php?scenario=medieval');
    const csrf = await orga.locator('input[name=csrf]').first().inputValue();
    await orga.request.post(`${BASE}/organisateur/scenario.php`, { form: { csrf, scenario: 'medieval' } });
    await orga.goto(`${BASE}/organisateur/`);
    assert.equal(await orga.locator('li.item').count(), 0);
  });

  const buyer = watch(await (await phone()).newPage());
  let boughtCode;
  await check('parcours acheteur : scénario choisi, compte créé, paiement, soirée prête', async () => {
    await buyer.goto(BASE + '/');
    await buyer.locator('.dossier', { hasText: 'La Dernière Nuit de l’Albatros' }).getByRole('link').click();
    await buyer.waitForURL(`${BASE}/acheter.php?scenario=pirates`);
    assert.match(await buyer.locator('script[type="application/ld+json"]').first().textContent(), /"price":"9.90"/);
    await buyer.getByRole('button', { name: 'Payer 9,90 €' }).click();
    await buyer.waitForURL(/creer-compte\.php$/);
    await buyer.getByText('tu paieras « La Dernière Nuit de l’Albatros » juste après').waitFor();
    await buyer.fill('#email', 'acheteur@example.test');
    await buyer.fill('#password', PASSWORD);
    await buyer.fill('#confirm', PASSWORD);
    await buyer.click('form button[type=submit]');
    await buyer.waitForURL(`${BASE}/acheter.php?scenario=pirates`);
    await buyer.getByRole('heading', { name: 'La Dernière Nuit de l’Albatros' }).waitFor();
    const before = outbox(true).length;
    await buyer.getByRole('button', { name: 'Payer 9,90 €' }).click();
    await buyer.waitForURL(/\/merci\.php\?session_id=cs_test_/);
    await buyer.getByText('Ta murder party « La Dernière Nuit de l’Albatros » est prête.').waitFor();
    await buyer.reload();
    assert.equal(outbox(true).length, before + 1, 'un seul e-mail par paiement');
    const sales = readdirSync(OUTBOX).map((f) => JSON.parse(readFileSync(join(OUTBOX, f), 'utf8'))).filter((m) => m.to === 'vente@example.test');
    assert.equal(sales.length, 1, 'une seule alerte de vente par paiement');
    assert.equal(sales[0].subject, 'Vente : La Dernière Nuit de l’Albatros — 9,90 €');
    assert.match(sales[0].text, /Acheteur : acheteur@example\.test/);
    const mail = outbox(true).find((m) => m.to === 'acheteur@example.test');
    assert.equal(mail.subject, 'Ta murder party « La Dernière Nuit de l’Albatros » est prête');
    boughtCode = mail.text.match(/MP-[2-9A-Z]{4}-[2-9A-Z]{4}/)[0];
    await buyer.getByRole('link', { name: 'Ouvrir ma soirée' }).click();
    assert.match(await buyer.inputValue('#solution'), /Salomé Kerjean/);
    await buyer.goto(`${BASE}/organisateur/`);
    assert.equal(await buyer.locator('li.item').count(), 1);
    assert.equal(await buyer.locator('li.scenario button', { hasText: 'Créer avec ce scénario' }).count(), 0, 'les autres scénarios restent à acheter');
  });

  await check('code réservé à un scénario : la soirée est créée à la saisie', async () => {
    const [code] = execFileSync('php', ['bin/create-codes.php', '1', 'western'], { encoding: 'utf8' }).trim().split('\n');
    await buyer.fill('#code', code);
    await buyer.getByRole('button', { name: 'Ajouter le code' }).click();
    await buyer.getByText('Code validé : ta murder party est créée.').waitFor();
    assert.equal(await buyer.inputValue('#name'), 'Règlement de comptes à Silver Creek');
  });

  await check('un code déjà utilisé ou inconnu est refusé', async () => {
    await orga.fill('#code', boughtCode);
    await orga.getByRole('button', { name: 'Ajouter le code' }).click();
    await orga.getByText('Ce code a déjà été utilisé.').waitFor();
    await orga.fill('#code', 'MP-2222-2222');
    await orga.getByRole('button', { name: 'Ajouter le code' }).click();
    await orga.getByText('Ce code n’existe pas.').waitFor();
    assert.equal(await credits(), 0);
  });

  await check('webhook Stripe : signature vérifiée, code envoyé une seule fois', async () => {
    const created = await orga.request.post(`${STRIPE}/v1/checkout/sessions`, {
      headers: { Authorization: 'Basic ' + Buffer.from('sk_test_fake:').toString('base64') },
      form: { 'line_items[0][price_data][unit_amount]': '990', 'line_items[0][price_data][currency]': 'eur', success_url: BASE + '/merci.php?session_id={CHECKOUT_SESSION_ID}', cancel_url: BASE },
    });
    const session = await (await orga.request.get(`${STRIPE}/pay/${(await created.json()).id}?noredirect=1&email=webhook@example.test`)).json();
    const payload = JSON.stringify({ type: 'checkout.session.completed', data: { object: session } });
    const sign = (secret) => { const t = Math.floor(Date.now() / 1000); return `t=${t},v1=${createHmac('sha256', secret).update(`${t}.${payload}`).digest('hex')}`; };
    const post = (signature) => orga.request.post(`${BASE}/stripe-webhook.php`, { data: payload, headers: { 'Content-Type': 'application/json', 'Stripe-Signature': signature } });
    assert.equal((await post(sign('whsec_faux'))).status(), 400);
    const before = outbox(true).length;
    assert.equal((await post(sign('whsec_test'))).status(), 200);
    assert.equal((await post(sign('whsec_test'))).status(), 200);
    assert.equal(outbox(true).length, before + 1);
    const mails = outbox(true).filter((m) => m.to === 'webhook@example.test');
    assert.equal(mails.length, 1);
    assert.match(mails[0].text, /MP-[2-9A-Z]{4}-[2-9A-Z]{4}/);
  });

  await check('codes libres offerts (ligne de commande), saisis sans tirets ni majuscules', async () => {
    const codes = execFileSync('php', ['bin/create-codes.php', '3'], { encoding: 'utf8' }).trim().split('\n');
    assert.equal(codes.length, 3);
    for (const code of codes) {
      await orga.fill('#code', code.replaceAll('-', ' ').toLowerCase());
      await orga.getByRole('button', { name: 'Ajouter le code' }).click();
      await orga.getByText('Code ajouté').waitFor();
    }
    assert.equal(await credits(), 3);
  });

  console.log('Murder parties');
  await check('création d’une murder party (nom seul)', async () => {
    await orga.getByRole('link', { name: 'Nouvelle murder party' }).click();
    await orga.fill('#name', 'Le Dernier Toast');
    await orga.getByRole('button', { name: 'Créer la murder party' }).click();
    await orga.getByText('Murder party « Le Dernier Toast » créée.').waitFor();
    partyA = partyIdOf(orga.url());
    assert.ok(partyA);
    publicUrl = await orga.inputValue('#share-link');
    assert.match(publicUrl, /\/soiree\.php\?s=[a-z0-9]{12}$/);
  });

  await check('envoi bloqué tant que date, heure et lieu manquent', async () => {
    await orga.getByRole('link', { name: 'Inscrits', exact: true }).click();
    await orga.getByText('Renseigne la date, l’heure et le lieu').waitFor();
  });

  await check('informations de la soirée', async () => {
    await orga.getByRole('link', { name: 'Soirée', exact: true }).click();
    await orga.fill('#pitch', 'Un dîner chic, un toast de trop.');
    await orga.fill('#event_date', '2027-02-13');
    await orga.fill('#event_time', '20:30');
    await orga.fill('#location', 'Manoir des Ifs, 12 rue des Lilas, Lyon');
    await orga.getByRole('button', { name: 'Enregistrer' }).click();
    await orga.getByText('Informations de la soirée enregistrées.').waitFor();
    const wa = decodeURIComponent((await orga.getByRole('link', { name: 'WhatsApp' }).getAttribute('href')).replace('https://wa.me/?text=', ''));
    assert.equal(wa, `Tu es invité·e à ma murder party « Le Dernier Toast », samedi 13 février 2027 à 20h30 ! Inscris-toi ici pour recevoir ton personnage : ${publicUrl}`);
    const mailto = await orga.getByRole('link', { name: 'E-mail', exact: true }).getAttribute('href');
    assert.ok(mailto.startsWith('mailto:?subject=') && decodeURIComponent(mailto).includes(publicUrl));
    await orga.screenshot({ path: join(SHOTS, '0-reglages.png'), fullPage: true });
  });

  for (const c of [IRENE, VICTOR]) {
    await check(`création de la fiche « ${c.name} »`, async () => {
      await orga.getByRole('link', { name: 'Personnages', exact: true }).click();
      await orga.getByRole('link', { name: 'Nouveau personnage' }).click();
      await orga.fill('#name', c.name);
      for (const [field, value] of Object.entries(c)) {
        if (field !== 'name') await orga.fill(`#${field}`, value);
      }
      await orga.click('form.card button[type=submit]');
      await orga.getByText(`Fiche « ${c.name} » enregistrée.`).waitFor();
    });
  }

  await check('modification d’une fiche', async () => {
    await orga.getByRole('link', { name: 'Personnages', exact: true }).click();
    await orga.getByRole('link', { name: VICTOR.name }).first().click();
    VICTOR.presentation += ' Toujours ponctuel.';
    await orga.fill('#presentation', VICTOR.presentation);
    await orga.click('form.card button[type=submit]');
    await orga.getByText(`Fiche « ${VICTOR.name} » enregistrée.`).waitFor();
    assert.equal(await orga.inputValue('#presentation'), VICTOR.presentation);
  });

  let partyB;
  let publicUrlB;
  await check('deuxième murder party pour le même organisateur', async () => {
    await orga.goto(`${BASE}/organisateur/reglages.php`);
    await orga.fill('#name', 'Meurtre au Grand Hôtel');
    await orga.getByRole('button', { name: 'Créer la murder party' }).click();
    await orga.getByText('Murder party « Meurtre au Grand Hôtel » créée.').waitFor();
    partyB = partyIdOf(orga.url());
    publicUrlB = await orga.inputValue('#share-link');
    assert.notEqual(partyB, partyA);
    assert.notEqual(publicUrlB, publicUrl);
    await orga.getByRole('link', { name: 'Les murder parties de la Tanière Geek' }).click();
    assert.equal(await orga.locator('li.item').count(), 2);
  });

  // Joueurs : nouveau navigateur, sans session.
  console.log('Page publique');
  const pub = watch(await (await phone()).newPage(), { expect404: true });

  await check('lien inconnu : page introuvable', async () => {
    const res = await pub.goto(`${BASE}/soiree.php?s=inexistant99`);
    assert.equal(res.status(), 404);
    await pub.getByText('Murder party introuvable').first().waitFor();
  });

  await check('infos de la soirée visibles, aucun personnage', async () => {
    await pub.goto(publicUrl);
    const html = await pub.content();
    assert.match(html, /Le Dernier Toast/);
    assert.match(html, /Samedi 13 février 2027/);
    assert.match(html, /20h30/);
    assert.match(html, /Manoir des Ifs/);
    for (const secret of [IRENE.name, VICTOR.name, 'SECRET-IRENE', 'SECRET-VICTOR', 'Meurtre au Grand Hôtel']) {
      assert.ok(!html.includes(secret), `la page publique contient « ${secret} »`);
    }
    await pub.screenshot({ path: join(SHOTS, '1-public.png'), fullPage: true });
  });

  await check('champs obligatoires', async () => {
    await pub.click('form button[type=submit]');
    await pub.getByText('Indique ton prénom.').waitFor();
    await pub.getByText('Indique ton adresse e-mail.').waitFor();
  });

  const confirmation = 'Ton inscription est enregistrée. Tu recevras ta fiche personnage par e-mail dès que ton rôle aura été attribué.';
  const register = async (url, name, email) => {
    await pub.goto(url);
    await pub.fill('#first_name', name);
    await pub.fill('#email', email);
    await pub.click('form button[type=submit]');
  };
  for (const [name, email] of [['Alice', 'alice@example.test'], ['Bob', 'Bob@Example.test']]) {
    await check(`inscription de ${name}`, async () => {
      await register(publicUrl, name, email);
      await pub.getByText(confirmation).waitFor();
    });
  }

  await check('une seule inscription par e-mail et par soirée (casse ignorée)', async () => {
    await register(publicUrl, 'Robert', 'bob@example.TEST');
    await pub.getByText('Cette adresse e-mail est déjà inscrite pour cette soirée.').waitFor();
  });

  await check('la même adresse peut s’inscrire à une autre soirée', async () => {
    await register(publicUrlB, 'Bob', 'bob@example.test');
    await pub.getByText(confirmation).waitFor();
  });

  await check('un joueur ne peut pas lire l’espace organisateur', async () => {
    const res = await pub.request.get(`${BASE}/organisateur/personnage.php?soiree=${partyA}&id=1`, { maxRedirects: 0 });
    assert.equal(res.status(), 303);
    assert.ok(!(await res.text()).includes('SECRET-IRENE'));
  });

  console.log('Isolement entre organisateurs');
  const other = watch(await (await phone()).newPage());
  await check('un autre organisateur ne voit pas ces soirées', async () => {
    await other.goto(`${BASE}/organisateur/connexion.php`);
    await other.fill('#email', 'autre@example.test');
    await other.fill('#password', 'autre-mot-de-passe');
    await other.click('form button[type=submit]');
    await other.waitForURL(`${BASE}/organisateur/`);
    assert.equal(await other.locator('li.item').count(), 0);
    for (const page of ['inscrits.php', 'personnages.php', 'reglages.php', 'personnage.php?id=1&', 'envoyer.php?id=1&']) {
      const url = page.includes('?') ? `${BASE}/organisateur/${page}soiree=${partyA}` : `${BASE}/organisateur/${page}?soiree=${partyA}`;
      await other.goto(url);
      assert.equal(other.url(), `${BASE}/organisateur/`, page);
      await other.getByText('Cette murder party est introuvable.').waitFor();
      const html = await other.content();
      assert.ok(!html.includes('Le Dernier Toast') && !html.includes('alice@example.test'), page);
    }
  });

  await check('un autre organisateur ne peut rien modifier', async () => {
    const csrf = await other.locator('input[name=csrf]').first().inputValue();
    const res = await other.request.post(`${BASE}/organisateur/reglages.php?soiree=${partyA}`, {
      form: { csrf, action: 'delete', confirm_name: 'Le Dernier Toast' },
      maxRedirects: 0,
    });
    assert.equal(res.status(), 303);
    await orga.goto(`${BASE}/organisateur/`);
    assert.equal(await orga.locator('li.item').count(), 2, 'la soirée a été supprimée par un autre compte');
  });

  console.log('Attribution');
  const card = (name) => orga.locator('li.participant', { has: orga.getByRole('heading', { name, exact: true }) });
  const listA = `${BASE}/organisateur/inscrits.php?soiree=${partyA}`;

  await check('2 inscrits « À attribuer » dans la bonne soirée', async () => {
    await orga.goto(listA);
    assert.equal(await orga.locator('li.participant').count(), 2);
    assert.equal(await card('Alice').locator('.badge').textContent(), 'À attribuer');
    assert.equal(await card('Bob').locator('.badge').textContent(), 'À attribuer');
    assert.match(await card('Bob').innerText(), /bob@example\.test/);
  });

  await check('la deuxième soirée a ses propres inscrits et aucun personnage', async () => {
    await orga.goto(`${BASE}/organisateur/inscrits.php?soiree=${partyB}`);
    assert.equal(await orga.locator('li.participant').count(), 1);
    const options = await orga.locator('li.participant select option').allInnerTexts();
    assert.deepEqual(options, ['— Aucun —']);
  });

  await check('attribution de la comtesse à Alice', async () => {
    await orga.goto(listA);
    await card('Alice').locator('select').selectOption({ label: IRENE.name });
    await card('Alice').getByRole('button', { name: 'Attribuer' }).click();
    await orga.getByText(`Alice jouera ${IRENE.name}.`).waitFor();
    assert.equal(await card('Alice').locator('.badge').textContent(), 'Prêt à envoyer');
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
    const res = await orga.request.post(listA, {
      form: { csrf, action: 'assign', participant_id: participantId, character_id: ireneId },
      maxRedirects: 0,
    });
    assert.equal(res.status(), 303);
    await orga.goto(listA);
    await orga.getByText('Ce personnage est déjà attribué à Alice.').waitFor();
    assert.equal(await card('Bob').locator('.badge').textContent(), 'À attribuer');
  });

  await check('impossible d’attribuer un personnage d’une autre soirée', async () => {
    await orga.goto(`${BASE}/organisateur/inscrits.php?soiree=${partyB}`);
    const form = orga.locator('li.participant form.assign');
    const csrf = await form.locator('input[name=csrf]').inputValue();
    const participantId = await form.locator('input[name=participant_id]').inputValue();
    await orga.goto(listA);
    const victorId = await card('Bob').locator(`select option:text-is("${VICTOR.name}")`).getAttribute('value');
    const res = await orga.request.post(`${BASE}/organisateur/inscrits.php?soiree=${partyB}`, {
      form: { csrf, action: 'assign', participant_id: participantId, character_id: victorId },
      maxRedirects: 0,
    });
    assert.equal(res.status(), 303);
    await orga.goto(`${BASE}/organisateur/inscrits.php?soiree=${partyB}`);
    await orga.getByText('Ce personnage n’existe plus.').waitFor();
    assert.equal(await orga.locator('li.participant .badge').textContent(), 'À attribuer');
  });

  await check('attribution du docteur à Bob', async () => {
    await orga.goto(listA);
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
    await orga.goto(orga.url().replace(BASE, FAIL));
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.waitForURL(/inscrits\.php\?soiree=\d+#p/);
    await orga.getByText(/L’envoi à Alice a échoué : Impossible de joindre Resend/).waitFor();
    const alice = card('Alice');
    assert.equal(await alice.locator('.badge').textContent(), 'Échec');
    assert.match(await alice.locator('.send-error').innerText(), /Échec du dernier envoi/);
    await alice.getByRole('link', { name: 'Réessayer l’envoi' }).waitFor();
  });

  await check('nouvel essai réussi pour Alice', async () => {
    const href = await card('Alice').getByRole('link', { name: 'Réessayer l’envoi' }).getAttribute('href');
    await orga.goto(BASE + href);
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.getByText(`Fiche « ${IRENE.name} » envoyée à Alice (alice@example.test).`).waitFor();
    assert.equal(await card('Alice').locator('.badge').textContent(), 'Envoyé');
    assert.match(await card('Alice').innerText(), /Dernier envoi : \d/);
    await card('Alice').getByRole('link', { name: 'Renvoyer la fiche' }).waitFor();
  });

  await check('envoi réussi pour Bob', async () => {
    await card('Bob').getByRole('link', { name: 'Envoyer la fiche' }).click();
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.getByText(`Fiche « ${VICTOR.name} » envoyée à Bob (bob@example.test).`).waitFor();
    assert.equal(await card('Bob').locator('.badge').textContent(), 'Envoyé');
    await orga.screenshot({ path: join(SHOTS, '5-envoyes.png'), fullPage: true });
  });

  console.log('Contenu des e-mails');
  const mails = outbox();
  await check('exactement 2 e-mails, un par participant', async () => {
    assert.equal(mails.length, 2);
    assert.deepEqual(mails.map((m) => m.to).sort(), ['alice@example.test', 'bob@example.test']);
  });

  const escape = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  for (const [to, firstName, mine, other] of [
    ['alice@example.test', 'Alice', IRENE, VICTOR],
    ['bob@example.test', 'Bob', VICTOR, IRENE],
  ]) {
    const mail = mails.find((m) => m.to === to);
    await check(`e-mail de ${firstName} : objet, salutation, rappel, fin`, async () => {
      assert.equal(mail.subject, 'Ta fiche personnage pour Le Dernier Toast');
      assert.ok(mail.text.startsWith(`Salut ${firstName}, tu joueras ${mine.name} !`), mail.text.slice(0, 80));
      assert.match(mail.html, new RegExp(`Salut ${firstName},</h1>.*tu joueras ${escape(mine.name)}\\.`, 's'));
      for (const body of [mail.text, mail.html]) {
        assert.match(body, /Samedi 13 février 2027 à 20h30/);
        assert.match(body, /Manoir des Ifs, 12 rue des Lilas, Lyon/);
        assert.match(body, /Garde cette fiche pour toi jusqu’à la soirée\./);
      }
      assert.match(mail.text, /Garde cette fiche pour toi jusqu’à la soirée\.\n\n—\nTu as aimé jouer \? Organise la tienne/);
      assert.match(mail.html, /Organise la tienne\./);
      assert.match(mail.html, /utm_campaign=organise-la-tienne/);
    });
    await check(`e-mail de ${firstName} : toute SA fiche, rien de l’autre`, async () => {
      for (const [field, value] of Object.entries(mine)) {
        for (const line of value.split('\n')) {
          assert.ok(mail.text.includes(line), `texte : manque ${field}`);
        }
      }
      assert.match(mail.html, /Comment t’habiller/);
      assert.match(mail.text, /COMMENT T’HABILLER/);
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
    assert.equal(await card('Bob').locator('.badge').textContent(), 'À attribuer');
    await card('Bob').locator('select').selectOption({ label: VICTOR.name });
    await card('Bob').getByRole('button', { name: 'Attribuer' }).click();
    assert.equal(await card('Bob').locator('.badge').textContent(), 'Prêt à envoyer');
  });

  await check('jeton CSRF obligatoire', async () => {
    const res = await orga.request.post(listA, { form: { action: 'delete', participant_id: '1' } });
    assert.equal(res.status(), 403);
    await orga.goto(listA);
    assert.equal(await orga.locator('li.participant').count(), 2);
  });

  await check('suppression d’une murder party : nom à recopier', async () => {
    await orga.goto(`${BASE}/organisateur/reglages.php?soiree=${partyB}`);
    await orga.fill('#confirm_name', 'mauvais nom');
    await orga.getByRole('button', { name: 'Supprimer définitivement' }).click();
    await orga.getByText('Pour supprimer, recopie exactement le nom').waitFor();
    await orga.fill('#confirm_name', 'Meurtre au Grand Hôtel');
    await orga.getByRole('button', { name: 'Supprimer définitivement' }).click();
    await orga.getByText('Murder party « Meurtre au Grand Hôtel » supprimée').waitFor();
    assert.equal(await orga.locator('li.item').count(), 1);
    const res = await pub.goto(publicUrlB);
    assert.equal(res.status(), 404);
    await orga.screenshot({ path: join(SHOTS, '6-liste.png'), fullPage: true });
  });

  console.log('Scénario prêt à jouer, l’organisateur joue aussi');
  let partyC;
  let publicUrlC;
  await check('création d’une soirée depuis le scénario « futur »', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    const scenarioCard = orga.locator('li.scenario', { hasText: 'Silence sur Méridienne' });
    await scenarioCard.getByRole('button', { name: 'Créer avec ce scénario' }).click();
    await orga.getByText('Murder party « Silence sur Méridienne » créée avec ses 10 personnages.').waitFor();
    partyC = partyIdOf(orga.url());
    await orga.goto(`${BASE}/organisateur/`);
    assert.equal(await credits(), 0, 'les 3 codes sont consommés');
    await orga.goto(`${BASE}/organisateur/reglages.php?soiree=${partyC}`);
    publicUrlC = await orga.inputValue('#share-link');
    assert.match(await orga.inputValue('#organizer_notes'), /MÉTIS/);
    assert.equal(await orga.locator('#solution').isVisible(), false, 'la solution doit être cachée par défaut');
    assert.match(await orga.locator('#solution').inputValue(), /Le tueur : Kai Ferreira/);
    await orga.fill('#event_date', '2027-03-20');
    await orga.fill('#event_time', '21:00');
    await orga.fill('#location', 'Station Méridienne (chez Sam)');
    await orga.getByRole('button', { name: 'Enregistrer' }).click();
    await orga.getByText('Informations de la soirée enregistrées.').waitFor();
  });

  await check('couvertures de scénario : liste organisateur et page publique', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    assert.equal(await orga.locator('li.scenario img.scenario-cover').count(), 8);
    assert.equal(await orga.locator('li.item', { hasText: 'Silence sur Méridienne' }).locator('img.party-thumb').count(), 1);
    await pub.goto(publicUrlC);
    const cover = pub.locator('img.hero-cover');
    assert.equal(await cover.getAttribute('src'), '/covers/futur.webp');
    assert.ok(await cover.evaluate((img) => img.complete && img.naturalWidth > 0), 'couverture non chargée');
    assert.match(await pub.locator('meta[property="og:image"]').getAttribute('content'), /\/covers\/futur\.webp$/);
  });

  await check('10 personnages, dont 4 indispensables en tête', async () => {
    await orga.goto(`${BASE}/organisateur/personnages.php?soiree=${partyC}`);
    assert.equal(await orga.locator('li.item').count(), 10);
    assert.equal(await orga.locator('img.avatar-thumb').count(), 10);
    assert.equal(await orga.locator('.badge-essential').count(), 4);
    for (let i = 0; i < 4; i++) {
      assert.equal(await orga.locator('li.item').nth(i).locator('.badge-essential').count(), 1, `position ${i + 1}`);
    }
  });

  await check('la page publique ne montre ni personnages, ni notes, ni solution', async () => {
    await pub.goto(publicUrlC);
    const html = await pub.content();
    assert.match(html, /Silence sur Méridienne/);
    for (const secret of ['Kai Ferreira', 'MÉTIS', 'SOLUTION', 'Nour Amrani', 'implant']) {
      assert.ok(!html.includes(secret), `la page publique contient « ${secret} »`);
    }
  });

  await check('l’organisateur s’inscrit comme joueur', async () => {
    await orga.goto(`${BASE}/organisateur/inscrits.php?soiree=${partyC}`);
    await orga.fill('#join-first-name', 'Orga');
    await orga.getByRole('button', { name: 'Je joue aussi' }).click();
    await orga.getByText('Tu joues aussi !').waitFor();
    await orga.getByText('(toi)').waitFor();
    assert.equal(await orga.locator('#join-first-name').count(), 0);
  });

  for (const [name, email] of [['Zoé', 'zoe@example.test'], ['Yann', 'yann@example.test'], ['Xavi', 'xavi@example.test']]) {
    await check(`inscription de ${name} (scénario)`, async () => {
      await register(publicUrlC, name, email);
      await pub.getByText(confirmation).waitFor();
    });
  }

  await check('attribution au hasard : 4 joueurs = les 4 indispensables', async () => {
    await orga.goto(`${BASE}/organisateur/inscrits.php?soiree=${partyC}`);
    await orga.getByText('4 personnage(s) indispensable(s) pas encore attribué(s)').waitFor();
    await orga.getByRole('button', { name: 'Attribuer au hasard (4)' }).click();
    await orga.getByText('4 rôle(s) attribué(s) au hasard.').waitFor();
    const badges = await orga.locator('li.participant .badge').allTextContents();
    assert.deepEqual(badges, ['Prêt à envoyer', 'Prêt à envoyer', 'Prêt à envoyer', 'Prêt à envoyer']);
    await orga.goto(`${BASE}/organisateur/personnages.php?soiree=${partyC}`);
    const metas = await orga.locator('li.item .meta').allInnerTexts();
    assert.ok(metas.slice(0, 4).every((m) => m.startsWith('Attribué à')), metas.join(' | '));
    assert.ok(metas.slice(4).every((m) => m === 'Libre'), metas.join(' | '));
  });

  await check('les fiches sont masquées pour l’organisateur qui joue', async () => {
    await orga.getByText('Tu joues dans cette soirée : les fiches sont masquées').waitFor();
    await orga.locator('li.item').first().getByRole('link', { name: 'Modifier' }).click();
    await orga.getByText('cette fiche contient des secrets').waitFor();
    assert.equal(await orga.locator('#secrets').count(), 0);
    await orga.getByRole('link', { name: 'Afficher la fiche quand même' }).click();
    assert.equal(await orga.locator('#secrets').count(), 1);
  });

  await check('l’organisateur reçoit sa propre fiche', async () => {
    await orga.goto(`${BASE}/organisateur/inscrits.php?soiree=${partyC}`);
    const mine = orga.locator('li.participant', { hasText: '(toi)' });
    const role = await mine.locator('select option:checked').innerText();
    const before = outbox().length;
    await mine.getByRole('link', { name: 'Envoyer la fiche' }).click();
    await orga.getByRole('button', { name: 'Confirmer l’envoi' }).click();
    await orga.getByText(`envoyée à Orga (orga@example.test).`).waitFor();
    const mails = outbox();
    assert.equal(mails.length, before + 1);
    const mail = mails.find((m) => m.to === 'orga@example.test');
    assert.equal(mail.subject, 'Ta fiche personnage pour Silence sur Méridienne');
    assert.ok(mail.text.startsWith(`Salut Orga, tu joueras ${role} !`), mail.text.slice(0, 80));
    assert.match(mail.text, /Samedi 20 mars 2027 à 21h00/);
    assert.match(mail.html, /<img src="http:\/\/127\.0\.0\.1:\d+\/avatars\/futur\/[a-z0-9-]+\.webp"/);
    assert.match(mail.text, /Exemple de tenue : http:\/\/127\.0\.0\.1:\d+\/avatars\/futur\//);
    await orga.screenshot({ path: join(SHOTS, '7-scenario.png'), fullPage: true });
  });

  console.log('Administration');
  await check('admin réservée aux comptes admin', async () => {
    await other.goto(`${BASE}/admin/`);
    assert.equal(other.url(), `${BASE}/organisateur/`);
    execFileSync('php', ['bin/create-codes.php', '--admin', 'orga@example.test']);
  });

  await check('admin : chiffres, scénarios choisis, achats', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    await orga.getByRole('link', { name: 'Admin' }).click();
    await orga.waitForURL(`${BASE}/admin/`);
    await orga.getByText('19,80 € encaissés').waitFor();
    const achats = await orga.locator('#achats').innerText();
    assert.match(achats, /acheteur@example\.test/);
    assert.match(achats, /Soirée « La Dernière Nuit de l’Albatros »/);
    assert.match(await orga.locator('.bars').innerText(), /La Dernière Nuit de l’Albatros\s+1 soirée · 1 vendue/);
    assert.ok((await orga.locator('#soirees tbody tr').count()) >= 3);
    const row = await orga.locator('#soirees tr', { hasText: 'La Dernière Nuit de l’Albatros' }).innerText();
    assert.match(row, /acheteur@example\.test/);
    assert.match(row, /Payé 9,90 €/);
    assert.match(await orga.locator('#soirees tr', { hasText: 'Le Dernier Toast' }).innerText(), /Code offert/);
  });

  await check('admin : renvoi de l’e-mail d’achat et d’une fiche joueur', async () => {
    const codes = outbox(true).length;
    await orga.locator('#achats tr', { hasText: 'acheteur@example.test' }).getByRole('button', { name: 'Renvoyer l’e-mail' }).click();
    await orga.getByText('E-mail d’achat renvoyé à acheteur@example.test.').waitFor();
    assert.equal(outbox(true).length, codes + 1);
    await orga.locator('#soirees').getByRole('link', { name: 'Silence sur Méridienne' }).click();
    const sheets = outbox().length;
    await orga.locator('#joueurs tbody tr').first().getByRole('button', { name: /la fiche$/ }).click();
    await orga.getByText(/renvoyée à/).waitFor();
    assert.equal(outbox().length, sheets + 1);
  });

  await check('suppression depuis la liste des soirées, après confirmation', async () => {
    await orga.goto(`${BASE}/organisateur/`);
    const before = await orga.locator('ul.list > li.item').count();
    const row = orga.locator('li.item', { hasText: 'Silence sur Méridienne' });
    // Refus de la confirmation : rien n'est supprimé.
    orga.nextDialog = 'dismiss';
    await row.getByRole('button', { name: 'Supprimer Silence sur Méridienne' }).click();
    assert.equal(await orga.locator('ul.list > li.item').count(), before);
    // Confirmation : la soirée disparaît.
    await row.getByRole('button', { name: 'Supprimer Silence sur Méridienne' }).click();
    await orga.getByText('Murder party « Silence sur Méridienne » supprimée').waitFor();
    assert.match(orga.lastDialog, /4 inscrit\(s\) et ses 10 personnage\(s\)/);
    assert.equal(await orga.locator('ul.list > li.item').count(), before - 1);
  });

  await check('référencement : sitemap, robots, llms.txt, FAQ, soirées privées non indexées', async () => {
    const sitemap = await (await pub.request.get(`${BASE}/sitemap.php`)).text();
    assert.match(sitemap, /meilleures-murder-parties\.php/);
    await pub.goto(`${BASE}/meilleures-murder-parties.php`);
    await pub.getByRole('heading', { level: 1, name: 'Les meilleures murder parties à faire chez soi' }).waitFor();
    assert.equal(await pub.locator('.guide-table tbody tr').count(), 8);
    assert.equal(await pub.locator('.guide-occasion').count(), 9);
    await pub.getByText('Murder party ou murder parties : comment l’écrire ?').click();
    await pub.getByText('des murder parties, en gardant le pluriel anglais').waitFor();
    assert.equal((sitemap.match(/acheter\.php\?scenario=/g) || []).length, 8);
    assert.match(await (await pub.request.get(`${BASE}/robots.txt`)).text(), /Disallow: \/soiree\.php/);
    const llms = await (await pub.request.get(`${BASE}/llms.txt`)).text();
    for (const name of ['Le Banquet de Haute-Roche', 'Silence sur Méridienne', 'Minuit au Lys Pourpre']) assert.ok(llms.includes(name), name);
    await pub.goto(BASE + '/');
    await pub.getByRole('heading', { name: /Pas d’idée pour ta soirée de Noël ou ton 31/ }).waitFor();
    const ld = await pub.locator('script[type="application/ld+json"]').allTextContents();
    assert.ok(ld.some((t) => t.includes('"FAQPage"')) && ld.some((t) => t.includes('"ItemList"')));
    assert.equal(await pub.locator('link[rel=canonical]').getAttribute('href'), `${BASE}/`);
    const home = await (await realBrowser.newContext()).request.get(`${BASE}/`);
    assert.equal(home.headers()['set-cookie'], undefined, 'pas de cookie pour un visiteur anonyme');
    assert.doesNotMatch(home.headers()['cache-control'] || '', /no-store/);
    const res = await pub.request.get(publicUrl);
    assert.match(res.headers()['x-robots-tag'] || '', /noindex/);
  });

  await check('bandeau cookies : Google chargé seulement après « Accepter »', async () => {
    const page = await (await realBrowser.newContext()).newPage();
    const google = [];
    await page.route('https://www.googletagmanager.com/**', (route) => { google.push(route.request().url()); route.fulfill({ status: 200, contentType: 'text/javascript', body: '' }); });
    await page.goto(BASE + '/');
    await page.getByRole('dialog', { name: 'Cookies' }).waitFor();
    assert.equal(google.length, 0);
    await page.getByRole('button', { name: 'Refuser' }).click();
    await page.reload();
    assert.ok(await page.locator('#cookie-banner').isHidden());
    assert.equal(google.length, 0);
    await page.locator('.site-foot').getByRole('button', { name: 'Gérer les cookies' }).click();
    await page.getByText('Ton choix actuel : refusé.').waitFor();
    await page.getByRole('button', { name: 'Accepter' }).click();
    await page.waitForTimeout(200);
    assert.deepEqual(google, ['https://www.googletagmanager.com/gtm.js?id=GTM-T6XHG8KH']);
    await page.context().close();
  });

  await check('mentions légales accessibles depuis le pied de page', async () => {
    await pub.goto(BASE + '/');
    await pub.locator('.site-foot').getByRole('link', { name: 'Mentions légales' }).click();
    await pub.waitForURL(`${BASE}/mentions-legales.php`);
    await pub.getByText('Ce site a été entièrement réalisé grâce à l’intelligence artificielle').waitFor();
    assert.ok((await pub.locator('a[href="mailto:latanieregeek@gmail.com"]').count()) >= 1);
  });

  await check('aucune erreur JavaScript', async () => {
    assert.deepEqual(jsErrors, []);
  });

  console.log(`\n${passed} vérifications réussies.`);
} finally {
  await browser.close();
}
