// Sprawdza składnię plików JS oraz to, czy lokalne odnośniki w HTML, PHP i CSS prowadzą do istniejących plików.
// Wielkość liter ma znaczenie, bo serwery z Linuksem odróżniają "a.jpg" od "a.JPG".
const fs = require('fs');
const path = require('path');
const vm = require('vm');

const root = path.join(__dirname, '..');
const PORTALS = new Set(['HTML with CSS/index.html', 'JAVASCRIPT/index.html', 'PHP/index.html']);
const LINK = /\s(?:href|src|action|poster|background)\s*=\s*["']([^"'<>]*)["']|url\(\s*["']?([^"')]+)/gi;

const files = fs.readdirSync(root, { recursive: true, withFileTypes: true })
  .filter((entry) => entry.isFile())
  .map((entry) => path.relative(root, path.join(entry.parentPath, entry.name)).split(path.sep).join('/'))
  .filter((file) => !/(^|\/)(\.git|node_modules)\//.test(file));
const known = new Set(files);
for (const file of files) {
  for (let dir = path.posix.dirname(file); dir !== '.'; dir = path.posix.dirname(dir)) known.add(dir);
}

const errors = [];
for (const file of files) {
  const read = () => fs.readFileSync(path.join(root, file), 'utf8');

  if (file.endsWith('.js')) {
    try {
      new vm.Script(read(), { filename: file });
    } catch (error) {
      errors.push(`${file}: ${error.message}`);
    }
  } else if (/\.(html|php|css)$/.test(file) && !PORTALS.has(file)) {
    // Pomijane są komentarze i przykłady kodu zapisane jako &lt;tag&gt;
    const text = read().replace(/<!--[\s\S]*?-->/g, '').replace(/&lt;[\s\S]*?&gt;/g, '');
    for (const match of text.matchAll(LINK)) {
      const link = (match[1] ?? match[2]).trim();
      if (!link || /^([a-z]+:|\/\/|#)/i.test(link) || /[${]/.test(link)) continue;
      const target = path.posix.join(path.posix.dirname(file), decodeURIComponent(link.split(/[?#]/)[0]));
      if (!known.has(target.replace(/\/$/, '')) && target !== './') errors.push(`${file}: brak pliku "${link}"`);
    }
  }
}

if (errors.length) {
  console.error(errors.join('\n'));
  process.exit(1);
}
console.log(`OK: sprawdzono ${files.length} plików`);
