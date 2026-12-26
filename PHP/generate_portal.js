const fs = require('fs');
const path = require('path');

const root = __dirname;

// Ignored folders and system files
const IGNORE_LIST = new Set([
  'node_modules',
  '.git',
  '.gemini',
  '.agents',
  'generate_portal.js',
  'generate_tree.js',
  'tree_data.json',
  'package-lock.json'
]);

const PHP_PRIORITY = [
  'index.php',
  'login.php',
  'home.php',
  'form.php',
  'index.html',
  'start.php',
  'main.php'
];

const PROJECT_CONFIGS = {
  'PHP_overview': {
    title: 'Przegląd PHP i Zestaw Edukacyjny',
    sqlRequired: false,
    cmd: 'cd PHP/PHP_overview && php -S localhost:8000',
    notes: 'Nie wymaga bazy danych. Uruchom `run.bat` lub wykonaj `php -S localhost:8000` w terminalu.'
  },
  'licznik_stron': {
    title: 'Licznik Odwiedzin i Rejestracja',
    sqlRequired: true,
    dbName: 'licznik oraz test',
    sqlFile: 'bazy_danych/init-db.sql',
    cmd: 'cd PHP/licznik_stron && php -S localhost:8000',
    notes: 'Uruchom MySQL w XAMPP, zaimportuj `bazy_danych/init-db.sql` w phpMyAdmin, a następnie uruchom `run.bat` lub serwer PHP.'
  },
  'logowanie': {
    title: 'System Logowania Pracowników',
    sqlRequired: true,
    dbName: 'pracownicy',
    sqlFile: 'pracownicy.sql',
    cmd: 'cd PHP/logowanie && php -S localhost:8000',
    notes: 'Uruchom MySQL w XAMPP — baza `pracownicy` i konta testowe tworzą się automatycznie (admin/admin123, jan.kowalski/pracownik1, anna.nowak/pracownik2).'
  },
  'notes_app': {
    title: 'Aplikacja Notatek (CRUD)',
    sqlRequired: true,
    dbName: 'notes_db',
    sqlFile: 'init.sql',
    cmd: 'cd PHP/notes_app && php -S localhost:8000',
    notes: 'Uruchom MySQL w XAMPP, utwórz bazę `notes_db` i zaimportuj `init.sql` w phpMyAdmin, a następnie uruchom `run.bat` lub serwer PHP.'
  }
};

function isHtml(filename) {
  return filename.toLowerCase().endsWith('.html') || filename.toLowerCase().endsWith('.htm');
}

function isPhp(filename) {
  return filename.toLowerCase().endsWith('.php');
}

const README_DATA = {};
if (fs.existsSync(path.join(root, 'README.md'))) {
  try {
    README_DATA['README.md'] = fs.readFileSync(path.join(root, 'README.md'), 'utf-8');
  } catch (e) {}
}

function scanDirectory(dirPath, relativePath = '') {
  const entries = fs.readdirSync(dirPath, { withFileTypes: true });
  const children = [];

  let phpCount = 0;
  let htmlCount = 0;
  let totalFiles = 0;
  let mainFile = null;

  const sortedEntries = entries
    .filter(entry => !IGNORE_LIST.has(entry.name) && !entry.name.startsWith('.'))
    .sort((a, b) => {
      if (a.isDirectory() && !b.isDirectory()) return -1;
      if (!a.isDirectory() && b.isDirectory()) return 1;
      return a.name.localeCompare(b.name, 'en', { numeric: true, sensitivity: 'base' });
    });

  for (const entry of sortedEntries) {
    const fullPath = path.join(dirPath, entry.name);
    const relPath = relativePath ? `${relativePath}/${entry.name}` : entry.name;

    if (entry.isDirectory()) {
      const dirData = scanDirectory(fullPath, relPath);
      if (dirData) {
        children.push(dirData);
        phpCount += dirData.phpCount;
        htmlCount += dirData.htmlCount;
        totalFiles += dirData.totalFiles;
        if (!mainFile && dirData.mainFile) {
          mainFile = dirData.mainFile;
        }
      }
    } else if (entry.isFile()) {
      if (relativePath === '' && (
        entry.name === 'index.html' ||
        entry.name === 'generate_portal.js' ||
        entry.name === 'generate_tree.js' ||
        entry.name === 'tree_data.json' ||
        entry.name === 'package.json' ||
        entry.name === 'README.md'
      )) {
        continue;
      }

      const stat = fs.statSync(fullPath);
      const ext = path.extname(entry.name).toLowerCase();
      const fileIsPhp = isPhp(entry.name);
      const fileIsHtml = isHtml(entry.name);

      if (ext === '.md') {
        try {
          README_DATA[relPath] = fs.readFileSync(fullPath, 'utf-8');
        } catch (e) {}
      }

      if (fileIsPhp) phpCount++;
      if (fileIsHtml) htmlCount++;
      totalFiles++;

      children.push({
        name: entry.name,
        type: 'file',
        path: relPath,
        size: stat.size,
        ext: ext,
        isPhp: fileIsPhp,
        isHtml: fileIsHtml
      });
    }
  }

  const files = children.filter(c => c.type === 'file');
  for (const priorityName of PHP_PRIORITY) {
    const found = files.find(f => f.name.toLowerCase() === priorityName.toLowerCase());
    if (found) {
      mainFile = found.path;
      break;
    }
  }
  if (!mainFile && files.length > 0) {
    const firstPhp = files.find(f => f.isPhp);
    if (firstPhp) mainFile = firstPhp.path;
    else if (files.find(f => f.isHtml)) mainFile = files.find(f => f.isHtml).path;
  }

  const dirName = path.basename(dirPath);

  return {
    name: relativePath === '' ? 'root' : dirName,
    type: 'dir',
    path: relativePath,
    phpCount: phpCount,
    htmlCount: htmlCount,
    mainFile: mainFile,
    totalFiles: totalFiles,
    children: children
  };
}

const scannedTree = scanDirectory(root);
const treeData = scannedTree.children;

fs.writeFileSync(path.join(root, 'tree_data.json'), JSON.stringify(treeData, null, 2), 'utf-8');

// Znak "<" jest kodowany, aby treść plików nie mogła zamknąć znacznika <script>
function toInlineJson(data) {
  return JSON.stringify(data, null, 2).replace(/</g, '\\u003c');
}

const htmlContent = `<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eksplorator Projektów PHP</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js" integrity="sha512-XMVd28F1oH/O71fzwBnV7HucLxVwtxf26XV8P4wPk26EDxuGZ91N8bsOttmnomcCD3CS5ZMRL50H0GgOHvegtg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/marked/12.0.1/marked.min.js" integrity="sha512-pSeTnZAQF/RHxb0ysMoYQI/BRZsa5XuklcrgFfU3YZIdnD3LvkkqzrIeHxzFi6gKtI8Cpq2DEWdZjMTcNVhUYA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <style>
    :root {
      --bg-base: #06090f;
      --bg-surface: #0a0e17;
      --bg-elevated: #0f1523;
      --bg-hover: rgba(0, 229, 255, 0.05);
      --bg-active: rgba(0, 229, 255, 0.1);
      
      --border-subtle: #151d2d;
      --border-line: #17263c;
      
      --text-main: #f1f5f9;
      --text-muted: #94a3b8;
      --text-dim: #475569;
      --text-size: #52637a;
      
      --accent-cyan: #00e5ff;
      --accent-cyan-hover: #38bdf8;
      --accent-emerald: #00f59b;
      --accent-amber: #f59e0b;
      
      --font-mono: 'Fira Code', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      --font-sans: 'Inter', system-ui, -apple-system, sans-serif;
      
      --radius-sm: 5px;
      --radius-md: 8px;
      --radius-lg: 12px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--bg-base);
      color: var(--text-main);
      font-family: var(--font-mono);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      line-height: 1.5;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: 
        radial-gradient(circle at 20% 15%, rgba(0, 229, 255, 0.03) 0%, transparent 40%),
        linear-gradient(rgba(255, 255, 255, 0.012) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.012) 1px, transparent 1px);
      background-size: 100% 100%, 32px 32px, 32px 32px;
      pointer-events: none;
      z-index: 0;
    }

    .app-container {
      position: relative;
      z-index: 1;
      max-width: 1400px;
      width: 100%;
      margin: 0 auto;
      padding: 1.25rem 1.5rem 3rem;
    }

    header {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 0.85rem 1.25rem;
      margin-bottom: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }

    .header-banner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .logo-group {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(0, 229, 255, 0.08);
      border: 1px solid rgba(0, 229, 255, 0.35);
      color: var(--accent-cyan);
      padding: 0.32rem 0.7rem;
      border-radius: var(--radius-sm);
      font-family: var(--font-mono);
      font-size: 0.8rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.15s ease;
    }

    .back-btn:hover {
      background: var(--accent-cyan);
      color: #000;
      border-color: var(--accent-cyan);
      box-shadow: 0 0 10px rgba(0, 229, 255, 0.4);
    }

    .status-dot {
      width: 9px;
      height: 9px;
      background: var(--accent-emerald);
      border-radius: 50%;
      box-shadow: 0 0 10px rgba(0, 245, 155, 0.8);
      animation: pulse-dot 2.5s infinite ease-in-out;
    }

    @keyframes pulse-dot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.15); }
    }

    .header-title {
      font-family: var(--font-mono);
      font-size: 1.05rem;
      font-weight: 700;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      letter-spacing: 0.5px;
    }

    .toolbar {
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    /* Search box */
    .search-box {
      position: relative;
      display: flex;
      align-items: center;
    }

    .search-box input {
      background: #060910;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-sm);
      color: var(--text-main);
      font-family: var(--font-mono);
      font-size: 0.8rem;
      padding: 0.35rem 0.65rem 0.35rem 1.75rem;
      width: 180px;
      outline: none;
      transition: all 0.15s ease;
    }

    .search-box input:focus {
      border-color: var(--accent-cyan);
      width: 230px;
      box-shadow: 0 0 0 2px rgba(0, 229, 255, 0.15);
    }

    .search-icon {
      position: absolute;
      left: 7px;
      color: var(--text-dim);
      font-size: 0.75rem;
      pointer-events: none;
    }

    .btn-group {
      display: flex;
      background: #05070c;
      padding: 3px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--border-subtle);
      gap: 3px;
    }

    .tool-btn {
      background: transparent;
      border: none;
      color: var(--text-muted);
      padding: 0.35rem 0.75rem;
      border-radius: 4px;
      font-family: var(--font-mono);
      font-size: 0.8rem;
      font-weight: 500;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: all 0.15s ease;
      text-decoration: none;
    }

    .tool-btn:hover {
      color: #fff;
      background: var(--bg-elevated);
    }

    .tool-btn .icon-sym {
      color: #a78bfa;
      font-weight: 700;
    }

    .explorer-window {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      box-shadow: 0 6px 30px rgba(0,0,0,0.6);
      overflow: hidden;
    }

    .explorer-content {
      padding: 0.6rem 0.5rem;
    }

    /* TREE VIEW */
    .tree-container {
      font-family: var(--font-mono);
      font-size: 0.9rem;
    }

    .tree-node {
      user-select: none;
      position: relative;
    }

    .tree-row {
      display: flex;
      align-items: center;
      padding: 0.38rem 0.75rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: background 0.15s ease;
      gap: 0.6rem;
      color: inherit;
      min-height: 38px;
      width: 100%;
      flex-wrap: nowrap;
    }

    .tree-row:hover {
      background: var(--bg-hover);
    }

    /* Toggle arrow */
    .folder-toggle {
      width: 14px;
      height: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--accent-cyan);
      font-size: 0.7rem;
      line-height: 1;
      transition: transform 0.15s ease;
      user-select: none;
      flex-shrink: 0;
    }

    .folder-toggle.collapsed {
      transform: rotate(-90deg);
      color: #4a5c78;
    }

    .node-spacer {
      width: 14px;
      display: inline-block;
      flex-shrink: 0;
    }

    .node-icon {
      font-size: 1.1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      width: 20px;
    }

    .node-name {
      font-weight: 600;
      color: #ffffff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      letter-spacing: 0.3px;
    }

    .tree-row.is-file .node-name {
      color: #94a3b8;
      font-weight: 400;
    }

    .tree-row.is-file.is-executable .node-name {
      color: #38bdf8;
      font-weight: 500;
    }

    .tree-row.is-file.is-executable:hover .node-name {
      color: #67e8f9;
      text-decoration: underline;
    }

    .tree-row.is-file.is-readme .node-name {
      color: #f1f5f9;
      font-weight: 500;
    }

    .tree-row.is-file.is-readme:hover .node-name {
      color: var(--accent-cyan);
      text-decoration: underline;
    }

    .node-meta {
      margin-left: auto;
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      flex-shrink: 0;
    }

    .file-size {
      font-size: 0.78rem;
      color: var(--text-size);
      min-width: 60px;
      text-align: right;
    }

    .action-group {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    /* ZIP button (amber) */
    .zip-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(245, 158, 11, 0.1);
      border: 1px solid rgba(245, 158, 11, 0.45);
      color: #fbbf24;
      padding: 0.22rem 0.65rem;
      border-radius: var(--radius-sm);
      font-family: var(--font-mono);
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
      line-height: 1.2;
    }

    .zip-btn:hover {
      background: #f59e0b;
      color: #000;
      border-color: #f59e0b;
      box-shadow: 0 0 10px rgba(245, 158, 11, 0.4);
    }

    .zip-btn.loading {
      opacity: 0.7;
      pointer-events: none;
      animation: pulse 1s infinite alternate;
    }

    @keyframes pulse {
      0% { opacity: 0.5; }
      100% { opacity: 1; }
    }

    /* Info / How to Run button (purple/cyan) */
    .info-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(168, 85, 247, 0.12);
      border: 1px solid rgba(168, 85, 247, 0.45);
      color: #c084fc;
      padding: 0.22rem 0.65rem;
      border-radius: var(--radius-sm);
      font-family: var(--font-mono);
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
      line-height: 1.2;
    }

    .info-btn:hover {
      background: #a855f7;
      color: #000;
      border-color: #a855f7;
      box-shadow: 0 0 12px rgba(168, 85, 247, 0.45);
    }

    /* README preview badge button */
    .readme-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      background: rgba(0, 229, 255, 0.08);
      border: 1px solid rgba(0, 229, 255, 0.35);
      color: var(--accent-cyan);
      padding: 0.18rem 0.55rem;
      border-radius: var(--radius-sm);
      font-family: var(--font-mono);
      font-size: 0.75rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.15s ease;
      line-height: 1.2;
    }

    .readme-badge:hover {
      background: var(--accent-cyan);
      color: #000;
      border-color: var(--accent-cyan);
      box-shadow: 0 0 10px rgba(0, 229, 255, 0.4);
    }

    /* General Launch / Link button */
    .launch-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: rgba(0, 229, 255, 0.09);
      border: 1px solid rgba(0, 229, 255, 0.45);
      color: var(--accent-cyan);
      padding: 0.22rem 0.7rem;
      border-radius: var(--radius-sm);
      font-family: var(--font-mono);
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
      line-height: 1.2;
    }

    .launch-btn:hover {
      background: var(--accent-cyan);
      color: #000;
      border-color: var(--accent-cyan);
      box-shadow: 0 0 12px rgba(0, 229, 255, 0.45);
    }

    /* Tree children and Guide Line */
    .tree-children {
      display: none;
      position: relative;
    }

    .tree-children.open {
      display: block;
    }

    .tree-children-wrapper {
      position: relative;
    }

    .tree-guide-line {
      position: absolute;
      top: 0;
      bottom: 6px;
      width: 1px;
      background: var(--border-line);
      pointer-events: none;
    }

    .empty-search {
      padding: 2.5rem 1rem;
      text-align: center;
      color: var(--text-muted);
      font-size: 0.9rem;
    }

    /* README Modal */
    .preview-modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(8px);
      z-index: 10000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .preview-modal-overlay.open {
      display: flex;
    }

    .preview-modal-card {
      background: #0d121f;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      max-width: 900px;
      width: 100%;
      max-height: 85vh;
      display: flex;
      flex-direction: column;
      box-shadow: 0 25px 60px rgba(0,0,0,0.85);
      overflow: hidden;
      animation: modal-appear 0.2s ease-out;
    }

    @keyframes modal-appear {
      from { transform: scale(0.96); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .preview-header {
      padding: 0.9rem 1.25rem;
      background: #111728;
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-shrink: 0;
    }

    .preview-title-wrap {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      overflow: hidden;
    }

    .preview-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .preview-path {
      font-size: 0.75rem;
      color: var(--text-dim);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .preview-controls {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      flex-shrink: 0;
    }

    .preview-body {
      padding: 1.5rem;
      overflow-y: auto;
      flex-grow: 1;
      color: var(--text-main);
      font-family: var(--font-sans);
      line-height: 1.6;
    }

    .markdown-body {
      font-family: var(--font-sans);
      color: #cbd5e1;
    }

    .markdown-body h1, .markdown-body h2, .markdown-body h3, .markdown-body h4 {
      color: #ffffff;
      margin-top: 1.2rem;
      margin-bottom: 0.6rem;
      font-family: var(--font-mono);
    }

    .markdown-body h1 { font-size: 1.6rem; border-bottom: 1px solid var(--border-line); padding-bottom: 0.4rem; }
    .markdown-body h2 { font-size: 1.3rem; border-bottom: 1px solid var(--border-line); padding-bottom: 0.3rem; }
    .markdown-body h3 { font-size: 1.1rem; }

    .markdown-body p, .markdown-body ul, .markdown-body ol {
      margin-bottom: 1rem;
    }

    .markdown-body ul, .markdown-body ol {
      padding-left: 1.5rem;
    }

    .markdown-body li {
      margin-bottom: 0.35rem;
    }

    .markdown-body code {
      font-family: var(--font-mono);
      background: #060910;
      border: 1px solid var(--border-line);
      color: var(--accent-cyan);
      padding: 0.15rem 0.4rem;
      border-radius: 4px;
      font-size: 0.85em;
    }

    .markdown-body pre {
      background: #060910;
      border: 1px solid var(--border-line);
      padding: 1rem;
      border-radius: var(--radius-sm);
      overflow-x: auto;
      margin-bottom: 1rem;
    }

    .markdown-body pre code {
      background: transparent;
      border: none;
      padding: 0;
      color: #e2e8f0;
    }

    .markdown-body table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }

    .markdown-body th, .markdown-body td {
      border: 1px solid var(--border-line);
      padding: 0.5rem 0.75rem;
      text-align: left;
    }

    .markdown-body th {
      background: #0f1628;
      color: #fff;
    }

    .markdown-body blockquote {
      border-left: 3px solid var(--accent-cyan);
      padding-left: 1rem;
      margin: 1rem 0;
      color: #94a3b8;
    }

    .markdown-body hr {
      border: none;
      height: 1px;
      background: var(--border-line);
      margin: 1.5rem 0;
    }

    /* Modal dialog for running PHP */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(8px);
      z-index: 10000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .modal-overlay.open {
      display: flex;
    }

    .modal-card {
      background: #0d121f;
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      max-width: 600px;
      width: 100%;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.85);
      overflow: hidden;
      animation: modal-appear 0.2s ease-out;
    }

    .modal-header {
      padding: 1rem 1.25rem;
      background: #111728;
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .modal-title {
      font-size: 1rem;
      font-weight: 700;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .modal-close {
      background: transparent;
      border: none;
      color: var(--text-dim);
      font-size: 1.3rem;
      cursor: pointer;
      padding: 0.2rem 0.5rem;
      border-radius: 4px;
    }

    .modal-close:hover {
      color: #fff;
    }

    .modal-body {
      padding: 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
      font-size: 0.88rem;
      color: var(--text-main);
    }

    .run-box-cmd {
      background: #060910;
      border: 1px solid var(--border-line);
      border-radius: var(--radius-sm);
      padding: 0.6rem 0.85rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      font-family: var(--font-mono);
      font-size: 0.82rem;
      color: #00f59b;
    }

    .run-box-copy {
      background: transparent;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      padding: 0.2rem 0.5rem;
      font-size: 0.8rem;
      border-radius: 4px;
      font-family: var(--font-mono);
    }

    .run-box-copy:hover {
      color: #fff;
      background: var(--bg-elevated);
    }

    .modal-actions {
      padding: 0.85rem 1.25rem;
      background: #080c14;
      border-top: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 0.6rem;
    }

    #zip-toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: #0f1624;
      border: 1px solid var(--accent-cyan);
      color: #fff;
      padding: 0.75rem 1.25rem;
      border-radius: var(--radius-md);
      font-family: var(--font-mono);
      font-size: 0.85rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.7);
      display: none;
      align-items: center;
      gap: 0.75rem;
      z-index: 9999;
    }

    @media (max-width: 768px) {
      .app-container {
        padding: 0.5rem;
      }
      .header-banner {
        flex-direction: column;
        align-items: flex-start;
      }
      .toolbar {
        width: 100%;
        justify-content: space-between;
      }
      .search-box input {
        width: 140px;
      }
      .search-box input:focus {
        width: 160px;
      }
      .tree-row {
        padding: 0.35rem 0.5rem;
      }
      .file-size {
        display: none;
      }
      .preview-modal-overlay {
        padding: 0.5rem;
      }
    }
  </style>
</head>
<body>

  <div class="app-container">
    <header>
      <div class="header-banner">
        <div class="logo-group">
          <a href="../index.html" class="back-btn" title="Powrót do głównego menu">← Menu</a>
          <div class="header-title">PROJEKTY PHP</div>
        </div>

        <div class="toolbar">
          <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="filter-input" placeholder="Szukaj plików..." autocomplete="off">
          </div>
          <div class="btn-group">
            <button class="tool-btn" id="readme-main-btn" onclick="openReadmeModal('README.md', 'README.md', event)" title="Dokumentacja sekcji">
              <span class="icon-sym">📝</span> README
            </button>
            <button class="tool-btn" id="expand-all-btn" title="Rozwiń wszystkie foldery">
              <span class="icon-sym">+</span> Rozwiń
            </button>
            <button class="tool-btn" id="collapse-all-btn" title="Zwiń wszystkie foldery">
              <span class="icon-sym">−</span> Zwiń
            </button>
          </div>
        </div>
      </div>
    </header>

    <main class="explorer-window">
      <div class="explorer-content" id="content-container"></div>
    </main>
  </div>

  <!-- PHP Run Helper Modal -->
  <div class="modal-overlay" id="phpModal" onclick="closePhpModal(event)">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <div class="modal-title">
          <span>🐘</span>
          <span id="modalProjectTitle">Uruchamianie projektu PHP</span>
        </div>
        <button class="modal-close" onclick="closePhpModal()">&times;</button>
      </div>
      <div class="modal-body">
        <div style="background: rgba(0, 229, 255, 0.08); border: 1px solid rgba(0, 229, 255, 0.25); padding: 0.75rem; border-radius: 6px; color: #a5f3fc;">
          💡 <strong>Wskazówka:</strong> Kod PHP wymaga lokalnego serwera/interpretera (XAMPP, Laragon lub serwer PHP CLI).
        </div>

        <div>
          <strong style="color: #fff;">Opcja 1 (Windows — 1 kliknięcie):</strong>
          <p style="color: var(--text-muted); margin-top: 0.2rem;">
            W folderze projektu kliknij dwukrotnie: <code style="color: #00e5ff; background: rgba(0,0,0,0.4); padding: 2px 6px; border-radius: 4px;">run.bat</code>
          </p>
        </div>

        <div>
          <strong style="color: #fff;">Opcja 2 (Terminal — PHP CLI):</strong>
          <p style="color: var(--text-muted); margin-top: 0.2rem;">Uruchom poniższą komendę z głównego katalogu projektu:</p>
          <div class="run-box-cmd" style="margin-top: 0.4rem;">
            <span id="modalCmdText">php -S localhost:8000</span>
            <button class="run-box-copy" onclick="copyCmdText()">📋 Kopiuj</button>
          </div>
        </div>

        <div id="modalNotesSection">
          <strong style="color: #fff;">Baza danych i informacje:</strong>
          <p style="color: var(--text-muted); margin-top: 0.2rem;" id="modalNotesText"></p>
        </div>
      </div>
      <div class="modal-actions">
        <button class="tool-btn" style="background: rgba(255,255,255,0.06);" onclick="closePhpModal()">Zamknij</button>
        <a id="modalDirectLink" href="#" target="_blank" rel="noopener noreferrer" class="launch-btn" style="padding: 0.35rem 0.9rem;">
          🚀 Otwórz na localhost:8000
        </a>
      </div>
    </div>
  </div>

  <!-- README Modal -->
  <div class="preview-modal-overlay" id="previewModal" onclick="closePreviewModal(event)">
    <div class="preview-modal-card" onclick="event.stopPropagation()">
      <div class="preview-header">
        <div class="preview-title-wrap">
          <span style="font-size: 1.3rem;">📝</span>
          <div>
            <div class="preview-title" id="previewFileName">README.md</div>
            <div class="preview-path" id="previewFilePath">PHP/PHP_overview/README.md</div>
          </div>
        </div>
        <div class="preview-controls">
          <button class="tool-btn" id="previewCopyBtn" onclick="copyPreviewContent()">📋 Kopiuj</button>
          <a id="previewDownloadBtn" href="#" download class="tool-btn">⬇️ Pobierz</a>
          <button class="tool-btn" onclick="closePreviewModal()">❌ Zamknij</button>
        </div>
      </div>
      <div class="preview-body" id="previewBody">
        <div style="text-align: center; color: var(--text-dim); padding: 2rem;">Ładowanie dokumentacji...</div>
      </div>
    </div>
  </div>

  <div id="zip-toast">
    <span id="zip-toast-icon">📦</span>
    <span id="zip-toast-text">Przygotowywanie archiwum ZIP...</span>
  </div>

  <script>
    const TREE_DATA = ${toInlineJson(treeData)};
    const README_DATA = ${toInlineJson(README_DATA)};
    const PROJECT_CONFIGS = ${toInlineJson(PROJECT_CONFIGS)};
    const expandedFolders = new Set();
    let currentFilter = '';
    let currentPreviewRawText = '';

    function formatSize(bytes) {
      if (!bytes || bytes === 0) return '0 B';
      const k = 1024;
      const sizes = ['B', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }

    function getFileIcon(ext, isPhp, isHtml) {
      if (isPhp || isHtml) return '🌐';
      if (['.css'].includes(ext)) return '🎨';
      if (['.js'].includes(ext)) return '⚡';
      if (['.sql'].includes(ext)) return '💾';
      if (['.json'].includes(ext)) return '📦';
      if (['.jpg', '.jpeg', '.png', '.gif', '.svg', '.ico', '.webp'].includes(ext)) return '🖼️';
      if (['.md', '.txt'].includes(ext)) return '📝';
      if (['.bat', '.sh', '.yml', '.yaml'].includes(ext)) return '⚙️';
      return '📄';
    }

    function showToast(text, icon = '📦', duration = 3000) {
      const toast = document.getElementById('zip-toast');
      document.getElementById('zip-toast-icon').textContent = icon;
      document.getElementById('zip-toast-text').textContent = text;
      toast.style.display = 'flex';
      if (duration > 0) {
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => {
          toast.style.display = 'none';
        }, duration);
      }
    }

    async function openReadmeModal(filePath, fileName, event) {
      if (event) {
        event.stopPropagation();
        event.preventDefault();
      }

      const modal = document.getElementById('previewModal');
      const nameEl = document.getElementById('previewFileName');
      const pathEl = document.getElementById('previewFilePath');
      const bodyEl = document.getElementById('previewBody');
      const downloadBtn = document.getElementById('previewDownloadBtn');

      nameEl.textContent = fileName;
      pathEl.textContent = filePath;
      downloadBtn.href = encodeURI(filePath);
      downloadBtn.download = fileName;
      modal.classList.add('open');

      if (typeof README_DATA !== 'undefined' && README_DATA[filePath]) {
        const text = README_DATA[filePath];
        currentPreviewRawText = text;
        bodyEl.innerHTML = '<div class="markdown-body">' + marked.parse(text) + '</div>';
        return;
      }

      bodyEl.innerHTML = '<div style="text-align: center; color: var(--text-dim); padding: 2rem;">Ładowanie dokumentacji...</div>';

      try {
        const res = await fetch(encodeURI(filePath));
        if (!res.ok) throw new Error('Nie udało się wczytać README');
        const text = await res.text();
        currentPreviewRawText = text;
        bodyEl.innerHTML = '<div class="markdown-body">' + marked.parse(text) + '</div>';
      } catch (err) {
        bodyEl.innerHTML = '<div style="color: #ef4444; padding: 1rem;">Nie udało się wczytać README. Możesz pobrać plik.</div>';
      }
    }

    function closePreviewModal(e) {
      document.getElementById('previewModal').classList.remove('open');
    }

    function copyPreviewContent() {
      if (currentPreviewRawText) {
        navigator.clipboard.writeText(currentPreviewRawText);
        showToast('Skopiowano treść README!', '📋', 2500);
      }
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closePreviewModal();
        closePhpModal();
      }
    });

    function openPhpRunModal(folderPath, event) {
      if (event) {
        event.stopPropagation();
        event.preventDefault();
      }

      const projFolder = folderPath ? folderPath.split('/')[0] : '';
      const cfg = PROJECT_CONFIGS[projFolder] || {
        title: projFolder || 'Projekt PHP',
        cmd: projFolder ? ('cd PHP/' + projFolder + ' && php -S localhost:8000') : 'php -S localhost:8000',
        notes: 'Uruchom serwer PHP w katalogu projektu.'
      };

      document.getElementById('modalProjectTitle').innerText = cfg.title || projFolder;
      document.getElementById('modalCmdText').innerText = cfg.cmd || ('cd PHP/' + projFolder + ' && php -S localhost:8000');
      document.getElementById('modalNotesText').innerText = cfg.notes || 'Brak dodatkowych wymagań.';
      
      const directLink = document.getElementById('modalDirectLink');
      directLink.href = 'http://localhost:8000';

      document.getElementById('phpModal').classList.add('open');
    }

    function closePhpModal(e) {
      document.getElementById('phpModal').classList.remove('open');
    }

    function copyCmdText() {
      const text = document.getElementById('modalCmdText').innerText;
      navigator.clipboard.writeText(text);
      showToast('Skopiowano komendę do schowka!', '📋', 2500);
    }

    function getFolderFiles(folderPath, nodes = TREE_DATA) {
      let targetNode = null;
      function findDir(items) {
        for (const item of items) {
          if (item.type === 'dir') {
            if (item.path === folderPath) {
              targetNode = item;
              return;
            }
            if (item.children) findDir(item.children);
          }
        }
      }
      findDir(nodes);

      const files = [];
      if (!targetNode) return files;

      function collect(item) {
        if (item.type === 'file') {
          files.push(item.path);
        } else if (item.type === 'dir' && item.children) {
          for (const child of item.children) {
            collect(child);
          }
        }
      }
      collect(targetNode);
      return files;
    }

    async function downloadProjectZip(folderPath, folderName, event) {
      if (event) {
        event.stopPropagation();
        event.preventDefault();
      }

      if (typeof JSZip === 'undefined') {
        alert('Biblioteka JSZip nie została jeszcze załadowana.');
        return;
      }

      const files = getFolderFiles(folderPath);
      if (files.length === 0) {
        showToast('Brak plików do spakowania w tym folderze.', '⚠️', 3000);
        return;
      }

      const btn = event ? event.currentTarget : null;
      if (btn) btn.classList.add('loading');

      showToast(\`Pakowanie \${files.length} plików dla "\${folderName}"...\`, '⏳', 0);

      try {
        const zip = new JSZip();
        const folderZip = zip.folder(folderName);
        let addedCount = 0;

        for (const filePath of files) {
          const subPath = filePath.startsWith(folderPath + '/') ? filePath.substring(folderPath.length + 1) : filePath;
          
          try {
            const response = await fetch(encodeURI(filePath));
            if (!response.ok) throw new Error(\`Nie udało się pobrać \${filePath}\`);
            const blob = await response.blob();
            folderZip.file(subPath, blob);
            addedCount++;
          } catch (fetchErr) {
            console.warn('Ostrzeżenie podczas pobierania pliku:', filePath, fetchErr);
            folderZip.file(subPath, \`/* \${subPath} */\`);
            addedCount++;
          }
        }

        showToast(\`Generowanie \${folderName}.zip...\`, '⚙️', 0);
        const zipBlob = await zip.generateAsync({ type: 'blob' });

        const downloadUrl = URL.createObjectURL(zipBlob);
        const a = document.createElement('a');
        a.href = downloadUrl;
        a.download = \`\${folderName}.zip\`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        
        setTimeout(() => URL.revokeObjectURL(downloadUrl), 15000);

        showToast(\`Pobrano \${folderName}.zip (\${addedCount} plików)!\`, '✅', 3500);
      } catch (err) {
        console.error('Błąd podczas tworzenia ZIP:', err);
        showToast('Nie udało się utworzyć archiwum ZIP.', '❌', 3000);
      } finally {
        if (btn) btn.classList.remove('loading');
      }
    }

    function filterTreeNodes(nodes, query) {
      if (!query) return nodes;
      
      function filterRecursive(items) {
        const result = [];
        for (const item of items) {
          const nameMatches = item.name.toLowerCase().includes(query);
          
          if (item.type === 'dir') {
            const filteredChildren = item.children ? filterRecursive(item.children) : [];
            if (nameMatches || filteredChildren.length > 0) {
              result.push({
                ...item,
                children: filteredChildren
              });
              expandedFolders.add(item.path);
            }
          } else if (item.type === 'file' && nameMatches) {
            result.push(item);
          }
        }
        return result;
      }
      
      return filterRecursive(nodes);
    }

    function renderTree(nodes, level = 0) {
      let html = '';
      for (const node of nodes) {
        const indentPadding = level * 28 + 12;
        const indentStyle = \`style="padding-left: \${indentPadding}px;"\`;
        
        if (node.type === 'dir') {
          const isExpanded = expandedFolders.has(node.path);
          const safePath = node.path.replace(/'/g, "\\\\'");
          const safeName = node.name.replace(/'/g, "\\\\'");
          const hasConfig = level === 0 || PROJECT_CONFIGS[node.path];
          const readmeChild = node.children ? node.children.find(c => c.type === 'file' && c.name.toLowerCase().endsWith('.md')) : null;
          
          html += \`
            <div class="tree-node">
              <div class="tree-row is-dir" \${indentStyle} onclick="toggleFolder('\${safePath}')">
                <span class="folder-toggle \${isExpanded ? '' : 'collapsed'}">▼</span>
                <span class="node-icon">📁</span>
                <span class="node-name">\${escapeHtml(node.name)}</span>
                <div class="node-meta">
                  <div class="action-group">
                    <button class="zip-btn" onclick="downloadProjectZip('\${safePath}', '\${safeName}', event)" title="Pobierz projekt jako ZIP">
                      📦 ZIP
                    </button>
                    \${readmeChild ? \`<button class="readme-badge" onclick="openReadmeModal('\${readmeChild.path.replace(/'/g, "\\\\'")}', '\${readmeChild.name.replace(/'/g, "\\\\'")}', event)" title="Zobacz dokumentację README">📝 README</button>\` : ''}
                    \${hasConfig ? \`<button class="info-btn" onclick="openPhpRunModal('\${safePath}', event)" title="Zobacz instrukcję uruchomienia projektu PHP">⚡ Jak uruchomić</button>\` : ''}
                  </div>
                </div>
              </div>
              <div class="tree-children \${isExpanded ? 'open' : ''}">
                <div class="tree-children-wrapper">
                  <div class="tree-guide-line" style="left: \${indentPadding + 6}px;"></div>
                  \${node.children && node.children.length > 0 ? renderTree(node.children, level + 1) : ''}
                </div>
              </div>
            </div>
          \`;
        } else {
          const isPhpFile = node.isPhp;
          const isHtmlFile = node.isHtml;
          const isReadme = node.name.toLowerCase().endsWith('.md');
          const fileIcon = getFileIcon(node.ext, isPhpFile, isHtmlFile);
          const safePath = node.path.replace(/'/g, "\\\\'");
          const safeName = node.name.replace(/'/g, "\\\\'");

          let rowClick = '';
          if (isReadme) {
            rowClick = \`onclick="openReadmeModal('\${safePath}', '\${safeName}', event)"\`;
          }

          html += \`
            <div class="tree-node">
              <div class="tree-row is-file \${isReadme ? 'is-readme' : ''}" \${indentStyle} \${rowClick}>
                <span class="node-spacer"></span>
                <span class="node-icon">\${fileIcon}</span>
                <span class="node-name">\${escapeHtml(node.name)}</span>
                <div class="node-meta">
                  <span class="file-size">\${formatSize(node.size)}</span>
                  \${isReadme ? \`<button class="readme-badge" onclick="openReadmeModal('\${safePath}', '\${safeName}', event)" title="Zobacz dokumentację README">📝 README</button>\` : ''}
                </div>
              </div>
            </div>
          \`;
        }
      }
      return html;
    }

    function updateView() {
      const container = document.getElementById('content-container');
      const filtered = filterTreeNodes(TREE_DATA, currentFilter);
      
      if (filtered.length === 0) {
        container.innerHTML = \`<div class="empty-search">🔍 Brak plików lub folderów pasujących do "\${escapeHtml(currentFilter)}"</div>\`;
      } else {
        container.innerHTML = \`<div class="tree-container">\${renderTree(filtered)}</div>\`;
      }
    }

    window.toggleFolder = function(folderPath) {
      if (expandedFolders.has(folderPath)) {
        expandedFolders.delete(folderPath);
      } else {
        expandedFolders.add(folderPath);
      }
      updateView();
    };

    function expandAll() {
      function walk(items) {
        for (const item of items) {
          if (item.type === 'dir') {
            expandedFolders.add(item.path);
            if (item.children) walk(item.children);
          }
        }
      }
      walk(TREE_DATA);
      updateView();
    }

    function collapseAll() {
      expandedFolders.clear();
      updateView();
    }

    function escapeHtml(text) {
      if (!text) return '';
      return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
    }

    document.getElementById('expand-all-btn').addEventListener('click', expandAll);
    document.getElementById('collapse-all-btn').addEventListener('click', collapseAll);

    const filterInput = document.getElementById('filter-input');
    filterInput.addEventListener('input', (e) => {
      currentFilter = e.target.value.trim().toLowerCase();
      updateView();
    });

    for (const item of TREE_DATA) {
      if (item.type === 'dir') {
        expandedFolders.add(item.path);
      }
    }

    updateView();
  </script>
</body>
</html>
`;

fs.writeFileSync(path.join(root, 'index.html'), htmlContent, 'utf-8');
console.log('✅ PHP portal generated successfully!');
