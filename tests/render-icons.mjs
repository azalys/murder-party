// Régénère les PNG de public/icons depuis les SVG : node tests/render-icons.mjs public/icons
import { chromium } from 'playwright';
import { readFileSync } from 'node:fs';
const dir = process.argv[2];
const browser = await chromium.launch();
const page = await browser.newPage();
for (const [src, out, size] of [
  ['icon.svg', 'icon-192.png', 192], ['icon.svg', 'icon-512.png', 512],
  ['maskable.svg', 'maskable-512.png', 512], ['maskable.svg', 'apple-touch-icon.png', 180],
  ['icon.svg', 'favicon-32.png', 32],
]) {
  await page.setViewportSize({ width: size, height: size });
  const svg = readFileSync(`${dir}/${src}`, 'utf8');
  await page.setContent(`<style>html,body{margin:0;background:transparent}svg{display:block;width:${size}px;height:${size}px}</style>${svg}`);
  await page.screenshot({ path: `${dir}/${out}`, omitBackground: true });
}
await browser.close();
