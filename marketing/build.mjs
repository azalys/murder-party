// Génère les visuels Instagram (1080×1350) et TikTok / stories (1080×1920) au style du site.
// Usage : node marketing/build.mjs  →  marketing/visuels/*.png
import { chromium } from 'playwright';
import { mkdirSync, writeFileSync, rmSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const pub = (p) => 'file://' + path.join(root, 'public', p);
const out = path.join(root, 'marketing', 'visuels');
mkdirSync(out, { recursive: true });

const css = `
*{box-sizing:border-box;margin:0;padding:0}
body{background:#0e0c0b;color:#efe4cf;font-family:-apple-system,"Helvetica Neue",Arial,sans-serif;overflow:hidden}
.d{font-family:"Bodoni 72",Didot,"Bodoni MT",serif}
.t{font-family:"American Typewriter","Courier New",monospace;text-transform:uppercase;letter-spacing:.22em}
.red{color:#d43a44}
.frame{position:absolute;inset:0}
.bg{position:absolute;inset:0;background-size:cover;background-position:center}
.shade{position:absolute;inset:0}
.brand{position:absolute;left:70px;top:64px}
.brand .b{font-family:"Bodoni 72",Didot,serif;font-style:italic;font-size:44px;line-height:1}
.brand .s{font-family:"American Typewriter",monospace;text-transform:uppercase;letter-spacing:.3em;font-size:17px;color:#d43a44;margin-top:8px}
.url{position:absolute;left:70px;bottom:60px;font-size:22px;letter-spacing:.16em}
.stamp{position:absolute;border:5px double #d43a44;color:#d43a44;padding:16px 22px;transform:rotate(-8deg);text-align:center;background:rgba(14,12,11,.55)}
.stamp b{display:block;font-family:"Bodoni 72",Didot,serif;font-weight:400;font-size:64px;line-height:1;color:#efe4cf}
.stamp span{display:block;font-family:"American Typewriter",monospace;text-transform:uppercase;letter-spacing:.2em;font-size:17px;margin-top:8px}
.btn{display:inline-block;background:#b3262f;color:#efe4cf;padding:22px 34px;box-shadow:8px 8px 0 #000;font-family:"American Typewriter",monospace;text-transform:uppercase;letter-spacing:.2em;font-size:24px}
.paper{background:#efe4cf;color:#241c18}
`;
const brand = '<div class="brand"><div class="b">Les murder parties</div><div class="s">de la Tanière Geek</div></div>';
const url = '<div class="url t">murderparty.latanieregeek.com</div>';
const stamp = (pos, a = '9,90 €', b = 'la soirée · 4 à 10 joueurs') => `<div class="stamp" style="${pos}"><b>${a}</b><span>${b}</span></div>`;
const page = (w, h, body) => `<!doctype html><html><head><meta charset="utf-8"><style>${css} body{width:${w}px;height:${h}px}</style></head><body>${body}</body></html>`;

const IG = [1080, 1350];
const TT = [1080, 1920];

const hookPost = (cover, kicker, line1, line2, sub) => page(...IG, `
<div class="bg" style="background-image:url('${pub('covers/' + cover + '.jpg')}')"></div>
<div class="shade" style="background:linear-gradient(180deg,rgba(14,12,11,.75) 0%,rgba(14,12,11,.15) 30%,rgba(14,12,11,.55) 55%,#0e0c0b 82%)"></div>
${brand}
<div style="position:absolute;left:70px;right:70px;bottom:170px">
  <div class="t red" style="font-size:22px;margin-bottom:26px">${kicker}</div>
  <div class="d" style="font-size:96px;line-height:1.02;letter-spacing:-.01em">${line1}</div>
  <div class="d red" style="font-size:96px;line-height:1.02;font-style:italic;margin-top:6px">${line2}</div>
  <div style="font-size:30px;line-height:1.45;color:#d8ccbb;margin-top:30px;max-width:840px">${sub}</div>
</div>
${stamp('right:70px;top:250px')}
${url}`);

const visuals = {
  'ig-01-assassin': hookPost('medieval', 'Affaire classée confidentielle', 'Ce soir, l’un de tes invités', 'est un assassin.', 'Une murder party clé en main : scénario, personnages, costumes. Tu n’as plus qu’à jouer.'),
  'ig-02-noel': hookPost('contemporain', 'Noël en famille', 'Pas d’idée pour Noël ?', 'Mets un assassin à table.', 'Chacun reçoit son personnage, ses secrets et son objectif par e-mail. Le soir venu, tout le monde enquête.'),
  'ig-03-reveillon': hookPost('annees-folles', 'Réveillon du 31', 'À minuit, on trinque.', 'À 23h30, on tue.', '« Minuit au Lys Pourpre » : cabaret, jazz et champagne. Une enquête de 4 à 10 joueurs.'),
  'ig-04-evjf': hookPost('pirates', 'EVJF · EVG · anniversaire', 'Rhum, trésor', 'et un traître à bord.', '« La Dernière Nuit de l’Albatros » : costumes faciles, ambiance garantie, coupable parmi vous.'),

  'ig-05-dossiers': page(...IG, `
${brand}
<div style="position:absolute;left:70px;right:70px;top:190px">
  <div class="d" style="font-size:84px;line-height:1.02">8 enquêtes.</div>
  <div class="d red" style="font-size:84px;line-height:1.02;font-style:italic">Un coupable par soirée.</div>
</div>
<div style="position:absolute;left:70px;right:70px;top:440px;display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
${[['medieval', 'Médiéval'], ['renaissance', 'Renaissance'], ['pirates', 'Pirates'], ['western', 'Western'], ['annees-folles', 'Années folles'], ['polar', 'Polar 50’s'], ['contemporain', 'Contemporain'], ['futur', 'Futur']].map(([k, n], i) => `
  <div><div style="aspect-ratio:4/5;background:url('${pub('covers/' + k + '.jpg')}') center/cover;border:2px solid #3b302b"></div>
  <div class="t" style="font-size:15px;margin-top:10px;color:#bfb3a3"><span class="red">N° 0${i + 1}</span> ${n}</div></div>`).join('')}
</div>
${stamp('right:70px;bottom:46px;transform:rotate(-5deg)', '9,90 €', 'pour toute la tablée')}
${url}`),

  'ig-06-costumes': page(...IG, `
<div class="frame paper"></div>
<div class="brand" style="color:#241c18"><div class="b">Les murder parties</div><div class="s">de la Tanière Geek</div></div>
<div style="position:absolute;left:70px;right:70px;top:200px">
  <div class="t red" style="font-size:20px;margin-bottom:18px">Pièces à conviction</div>
  <div class="d" style="font-size:76px;line-height:1.04;color:#1a1412">Chacun reçoit son rôle…</div>
  <div class="d red" style="font-size:76px;line-height:1.04;font-style:italic">et son costume.</div>
</div>
<div style="position:absolute;left:50px;right:50px;top:520px;display:flex;gap:14px;justify-content:center">
${['odette-valmont', 'jules-barral', 'comtesse-irina-volkova', 'max-lambert', 'lili-rose'].map((a, i) => `<div style="width:190px;height:560px;background:url('${pub('avatars/annees-folles/' + a + '.webp')}') center/cover;border:5px solid #0e0c0b;box-shadow:6px 6px 0 rgba(0,0,0,.35);transform:rotate(${[-3, 2, -1, 3, -2][i]}deg)"></div>`).join('')}
</div>
<div style="position:absolute;left:70px;right:70px;bottom:120px;font-size:28px;line-height:1.5;color:#3a2f29">Une idée de tenue illustrée par personnage, et une version avec ce qu’il y a déjà dans le placard.</div>
<div class="url t" style="color:#241c18">murderparty.latanieregeek.com</div>`),

  'tt-01-pov': page(...TT, `
<div class="bg" style="background-image:url('${pub('covers/polar.jpg')}');background-position:40% center"></div>
<div class="shade" style="background:linear-gradient(180deg,#0e0c0b 0%,rgba(14,12,11,.35) 26%,rgba(14,12,11,.2) 45%,rgba(14,12,11,.85) 66%,#0e0c0b 82%)"></div>
${brand.replace('top:64px', 'top:150px')}
<div style="position:absolute;left:70px;right:70px;top:330px">
  <div class="t red" style="font-size:26px">POV</div>
  <div class="d" style="font-size:104px;line-height:1.02;margin-top:14px">Ton cousin est l’assassin.</div>
  <div class="d red" style="font-size:104px;line-height:1.02;font-style:italic">Et il le sait.</div>
</div>
<div style="position:absolute;left:70px;right:160px;bottom:460px">
  <div style="font-size:36px;line-height:1.45;color:#d8ccbb">Une murder party clé en main pour tes soirées : chacun reçoit son personnage, ses secrets et son objectif.</div>
  <div style="margin-top:44px"><span class="btn">Choisis ton enquête</span></div>
</div>
${stamp('left:70px;bottom:230px;transform:rotate(-6deg)')}
<div class="url t" style="bottom:150px">murderparty.latanieregeek.com</div>`),

  'tt-02-comment': page(...TT, `
<div class="bg" style="background-image:url('${pub('covers/pirates.jpg')}');height:760px;bottom:auto"></div>
<div class="shade" style="height:760px;bottom:auto;background:linear-gradient(180deg,rgba(14,12,11,.85),rgba(14,12,11,.1) 40%,#0e0c0b)"></div>
${brand.replace('top:64px', 'top:150px')}
<div style="position:absolute;left:70px;right:70px;top:640px">
  <div class="d" style="font-size:92px;line-height:1.02">Ta murder party</div>
  <div class="d red" style="font-size:92px;line-height:1.02;font-style:italic">en 4 étapes.</div>
  ${[['Choisis ton enquête', '8 univers, de 4 à 10 joueurs.'], ['Partage le lien', 'Tes invités s’inscrivent depuis WhatsApp.'], ['Les fiches partent', 'Rôle, secrets, objectif et costume, par e-mail.'], ['Le soir, on joue', 'Révélations, accusations… et la solution.']].map(([a, b], i) => `
  <div style="display:flex;gap:30px;align-items:flex-start;margin-top:${i ? 38 : 60}px">
    <div class="d" style="flex:none;width:86px;height:86px;background:#b3262f;font-style:italic;font-size:46px;line-height:86px;text-align:center">${['I', 'II', 'III', 'IV'][i]}</div>
    <div><div class="t" style="font-size:26px;letter-spacing:.14em">${a}</div><div style="font-size:32px;color:#bfb3a3;margin-top:8px;line-height:1.35">${b}</div></div>
  </div>`).join('')}
</div>
${stamp('left:70px;bottom:230px;transform:rotate(-6deg)')}
<div class="url t" style="bottom:150px">murderparty.latanieregeek.com</div>`),

  'tt-03-roles': page(...TT, `
${brand.replace('top:64px', 'top:150px')}
<div style="position:absolute;left:70px;right:70px;top:310px">
  <div class="t red" style="font-size:24px">La Dernière Nuit de l’Albatros</div>
  <div class="d" style="font-size:96px;line-height:1.02;margin-top:16px">10 suspects.</div>
  <div class="d red" style="font-size:96px;line-height:1.02;font-style:italic">Un seul coupable.</div>
</div>
<div style="position:absolute;left:70px;right:70px;top:620px;display:grid;grid-template-columns:repeat(3,1fr);gap:18px">
${['capitaine-diego-alvarado', 'lady-catherine-ashford', 'salome-kerjean', 'ned-harlow', 'marie-galante', 'le-cuistot-bouche-cousue'].map((a) => `<div style="aspect-ratio:3/4;background-position:center 20%;background-size:cover;background-image:url('${pub('avatars/pirates/' + a + '.webp')}');border:3px solid #efe4cf"></div>`).join('')}
</div>
<div class="d" style="position:absolute;left:70px;right:160px;top:1462px;font-size:52px;font-style:italic;line-height:1.2;color:#efe4cf">Lequel de tes amis sera le traître ?</div>
${stamp('left:70px;bottom:215px;transform:rotate(-6deg)')}
<div class="url t" style="bottom:150px">murderparty.latanieregeek.com</div>`),
};

const browser = await chromium.launch();
for (const [name, html] of Object.entries(visuals)) {
  const [w, h] = name.startsWith('tt') ? TT : IG;
  const p = await browser.newPage({ viewport: { width: w, height: h } });
  const tmp = path.join(out, '_tmp.html');
  writeFileSync(tmp, html);
  await p.goto('file://' + tmp, { waitUntil: 'load' });
  await p.evaluate(() => document.fonts.ready);
  rmSync(tmp);
  await p.screenshot({ path: path.join(out, name + '.png') });
  await p.close();
  console.log('✔', name);
}
await browser.close();
