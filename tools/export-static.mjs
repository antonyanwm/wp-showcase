// Static snapshot of a running WordPress site.
// Usage: node tools/export-static.mjs http://localhost:8081 static/obscura
import fs from 'node:fs/promises';
import path from 'node:path';

const [origin, outDir] = process.argv.slice(2);
const esc = origin.replaceAll('/', '\\/');
const SKIP = /^\/(wp-admin|wp-login\.php|wp-json|xmlrpc\.php|wp-cron\.php|feed|comments\/feed)|\/feed\/?$|\/embed\/?$|wp-comments-post|wlwmanifest/;
const ASSET = /\.(css|js|mjs|png|jpe?g|gif|webp|avif|svg|ico|woff2?|ttf|otf|eot|mp4|webm|mp3|ogg|wav|json|xml|txt|map|pdf)$/i;
const queue = ['/'], seen = new Set(['/']);
let pages = 0, assets = 0, failed = [];

function add(raw, base) {
  if (!raw) return;
  raw = raw.trim().replaceAll('&amp;', '&').replaceAll('\\/', '/');
  if (/^(data:|mailto:|tel:|javascript:|#|blob:)/i.test(raw)) return;
  let u; try { u = new URL(raw, origin + base); } catch { return; }
  if (u.origin !== origin) return;
  const p = decodeURI(u.pathname);
  if (SKIP.test(p)) return;
  if (u.search && !ASSET.test(p)) return;          // no query-string pages (add-to-cart, filters…)
  if (!seen.has(p)) { seen.add(p); queue.push(p); }
}

function scan(text, base, type) {
  const re = [
    /\s(?:href|src|poster)\s*=\s*["']([^"']+)["']/g,
    /\s(?:data-[\w-]+|content|action)\s*=\s*["'](\/(?!\/)[^"'\s]+\.\w{2,5}(?:\?[^"']*)?)["']/g,
    ...(type === 'js' ? [] : [/url\(\s*["']?([^"')]+)["']?\s*\)/g]),
    new RegExp(origin.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '[^"\'\\s<>)&\\\\]*', 'g'),
    new RegExp(esc.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '[^"\'\\s<>)&]*', 'g'),
  ];
  for (const r of re) for (const m of text.matchAll(r)) add(m[1] ?? m[0], base);
  for (const m of text.matchAll(/srcset\s*=\s*["']([^"']+)["']/g))
    for (const part of m[1].split(',')) add(part.trim().split(/\s+/)[0], base);
  if (type === 'css') for (const m of text.matchAll(/@import\s+["']([^"']+)["']/g)) add(m[1], base);
}

const rewrite = t => t
  .replaceAll(new RegExp(origin.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '(?=["\'\\s<)])', 'g'), '/')
  .replaceAll(origin, '')
  .replaceAll(new RegExp(esc.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '(?=["\'])', 'g'), '\\/')
  .replaceAll(esc, '');

const cleanHtml = h => h
  .replace(/<link[^>]+(?:wp-json|xmlrpc\.php|rel=["'](?:EditURI|pingback|alternate)["'][^>]*(?:feed|oembed))[^>]*>\s*/gi, '')
  .replace(/<\/body>/i, '<script src="/demo-static.js" defer></script>\n</body>');

async function save(p, buf) {
  const file = path.join(outDir, p);
  await fs.mkdir(path.dirname(file), { recursive: true });
  await fs.writeFile(file, buf);
}

async function work(p) {
  let res;
  try { res = await fetch(origin + encodeURI(p), { redirect: 'follow', signal: AbortSignal.timeout(60000) }); } catch (e) { failed.push(p + ' ' + e.message); return; }
  if (!res.ok) { failed.push(p + ' ' + res.status); return; }
  const type = res.headers.get('content-type') || '';
  if (type.includes('text/html')) {
    const html = await res.text();
    scan(html, p, 'html');
    const dir = ASSET.test(p) || p.endsWith('.html') ? p : path.join(p, 'index.html');
    await save(dir, cleanHtml(rewrite(html))); pages++;
  } else if (/css|javascript|json|svg|xml/.test(type)) {
    const text = await res.text();
    scan(text, p, type.includes('css') ? 'css' : 'js');
    await save(p, rewrite(text)); assets++;
  } else { await save(p, Buffer.from(await res.arrayBuffer())); assets++; }
}
let active = 0;
await new Promise(done => {
  const pump = () => {
    if (!queue.length && !active) return done();
    while (active < 6 && queue.length) { active++; work(queue.shift()).catch(e => failed.push(String(e))).finally(() => { active--; pump(); }); }
  };
  pump();
});
const nf = await fetch(origin + '/__not-found-' + Date.now() + '/');
await save('404.html', cleanHtml(rewrite(await nf.text())));
await fs.copyFile(new URL('./demo-static.js', import.meta.url), path.join(outDir, 'demo-static.js'));
await save('vercel.json', JSON.stringify({ trailingSlash: true }, null, 2) + '\n');
console.log(`${outDir}: ${pages} pages, ${assets} assets, ${failed.length} failed`);
if (failed.length) console.log(failed.slice(0, 25).join('\n'));
