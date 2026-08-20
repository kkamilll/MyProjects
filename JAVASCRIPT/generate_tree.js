const fs = require('fs');
const path = require('path');

const root = __dirname;

// Ignorowane foldery i pliki systemowe
const IGNORE_LIST = new Set([
  'node_modules',
  '.git',
  '.gemini',
  '.agents',
  'generate_tree.js',
  'tree_data.json',
  'package-lock.json'
]);

const HTML_PRIORITY = [
  'index.html',
  'glowna.html',
  'main.html',
  'demo.html',
  '1.html',
  'zad1.html',
  'start.html'
];

function isHtml(filename) {
  return filename.toLowerCase().endsWith('.html') || filename.toLowerCase().endsWith('.htm');
}

function scanDirectory(dirPath, relativePath = '') {
  const entries = fs.readdirSync(dirPath, { withFileTypes: true });
  const children = [];

  let htmlCount = 0;
  let totalFiles = 0;
  let mainHtml = null;

  // Sortowanie: najpierw foldery, potem pliki, naturalnie numerycznie i alfabetycznie
  const sortedEntries = entries
    .filter(entry => !IGNORE_LIST.has(entry.name) && !entry.name.startsWith('.'))
    .sort((a, b) => {
      if (a.isDirectory() && !b.isDirectory()) return -1;
      if (!a.isDirectory() && b.isDirectory()) return 1;
      return a.name.localeCompare(b.name, 'pl', { numeric: true, sensitivity: 'base' });
    });

  for (const entry of sortedEntries) {
    const fullPath = path.join(dirPath, entry.name);
    const relPath = relativePath ? `${relativePath}/${entry.name}` : entry.name;

    if (entry.isDirectory()) {
      const dirData = scanDirectory(fullPath, relPath);
      if (dirData) {
        children.push(dirData);
        htmlCount += dirData.htmlCount;
        totalFiles += dirData.totalFiles;
        if (!mainHtml && dirData.mainHtml) {
          mainHtml = dirData.mainHtml;
        }
      }
    } else if (entry.isFile()) {
      // Ignoruj pliki pomocnicze w głównym katalogu
      if (relativePath === '' && (
        entry.name === 'index.html' ||
        entry.name === 'generate_tree.js' ||
        entry.name === 'tree_data.json' ||
        entry.name === 'package.json' ||
        entry.name === 'app.js' ||
        entry.name === 'style.css'
      )) {
        continue;
      }

      const stat = fs.statSync(fullPath);
      const ext = path.extname(entry.name).toLowerCase();
      const fileIsHtml = isHtml(entry.name);

      if (fileIsHtml) {
        htmlCount++;
      }
      totalFiles++;

      children.push({
        name: entry.name,
        type: 'file',
        path: relPath,
        size: stat.size,
        ext: ext,
        isHtml: fileIsHtml,
        mtime: stat.mtime.toISOString()
      });
    }
  }

  // Ustalanie głównego pliku startowego HTML dla danego folderu
  const htmlFiles = children.filter(c => c.type === 'file' && c.isHtml);
  for (const priorityName of HTML_PRIORITY) {
    const found = htmlFiles.find(f => f.name.toLowerCase() === priorityName.toLowerCase());
    if (found) {
      mainHtml = found.path;
      break;
    }
  }
  if (!mainHtml && htmlFiles.length > 0) {
    mainHtml = htmlFiles[0].path;
  }

  const dirName = path.basename(dirPath);

  return {
    name: relativePath === '' ? 'root' : dirName,
    type: 'dir',
    path: relativePath,
    htmlCount: htmlCount,
    mainHtml: mainHtml,
    totalFiles: totalFiles,
    children: children
  };
}

// Skanowanie całego katalogu
const scannedTree = scanDirectory(root);
const treeData = scannedTree.children;

// Zapisanie danych do tree_data.json
fs.writeFileSync(path.join(root, 'tree_data.json'), JSON.stringify(treeData, null, 2), 'utf-8');

const htmlContent = `<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PROJEKTY JAVASCRIPT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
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

    /* Wyszukiwarka */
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
      padding: 0.42rem 0.75rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: background 0.15s ease;
      gap: 0.6rem;
      text-decoration: none;
      color: inherit;
      min-height: 42px;
    }

    .tree-row:hover {
      background: var(--bg-hover);
    }

    /* Strzałka rozwijania */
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
    }

    .folder-toggle.collapsed {
      transform: rotate(-90deg);
      color: #4a5c78;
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
      color: #38bdf8;
      font-weight: 500;
    }

    .tree-row.is-file:hover .node-name {
      color: #67e8f9;
      text-decoration: underline;
    }

    .node-meta {
      margin-left: auto;
      display: flex;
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

    /* Przycisk ZIP (bursztynowy) */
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

    /* Przycisk Otwórz / Uruchom (cyjanowy) */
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

    /* Drzewo dzieci i linia pionowa (Guide Line) */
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

    /* Pionowa linia struktury */
    .tree-guide-line {
      position: absolute;
      top: 0;
      bottom: 6px;
      width: 1px;
      background: var(--border-line);
      pointer-events: none;
    }

    /* Empty search state */
    .empty-search {
      padding: 2.5rem 1rem;
      text-align: center;
      color: var(--text-muted);
      font-size: 0.9rem;
    }

    /* Toast Notification for ZIP */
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
        padding: 0.4rem 0.5rem;
      }
      .file-size {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="app-container">
    <header>
      <div class="header-banner">
        <div class="logo-group">
          <div class="status-dot"></div>
          <div class="header-title">PROJEKTY JAVASCRIPT</div>
        </div>

        <div class="toolbar">
          <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="filter-input" placeholder="Szukaj..." autocomplete="off">
          </div>
          <div class="btn-group">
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

  <div id="zip-toast">
    <span id="zip-toast-icon">📦</span>
    <span id="zip-toast-text">Pobieranie archiwum ZIP...</span>
  </div>

  <script>
    const TREE_DATA = ${JSON.stringify(treeData, null, 2)};
    const expandedFolders = new Set();
    let currentFilter = '';

    function formatSize(bytes) {
      if (!bytes || bytes === 0) return '0 B';
      const k = 1024;
      const sizes = ['B', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));
      return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }

    function getFileIcon(ext, isHtml) {
      if (isHtml) return '🌐';
      if (['.css'].includes(ext)) return '🎨';
      if (['.js'].includes(ext)) return '⚡';
      if (['.json'].includes(ext)) return '📦';
      if (['.jpg', '.jpeg', '.png', '.gif', '.svg', '.ico', '.webp'].includes(ext)) return '🖼️';
      if (['.mp4', '.webm', '.ogg'].includes(ext)) return '🎬';
      if (['.pdf'].includes(ext)) return '📕';
      if (['.md', '.txt'].includes(ext)) return '📝';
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
        showToast('Ten folder nie zawiera plików do spakowania.', '⚠️', 3000);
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
            if (!response.ok) throw new Error(\`Błąd pobierania \${filePath}\`);
            const blob = await response.blob();
            folderZip.file(subPath, blob);
            addedCount++;
          } catch (fetchErr) {
            console.warn('Uwaga przy pobieraniu pliku:', filePath, fetchErr);
            folderZip.file(subPath, \`/* \${subPath} */\`);
            addedCount++;
          }
        }

        showToast(\`Generowanie pliku \${folderName}.zip...\`, '⚙️', 0);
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
        console.error('Błąd tworzenia ZIP:', err);
        showToast('Nie udało się utworzyć ZIP.', '❌', 3000);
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
          
          html += \`
            <div class="tree-node">
              <div class="tree-row is-dir" \${indentStyle} onclick="toggleFolder('\${safePath}')">
                <span class="folder-toggle \${isExpanded ? '' : 'collapsed'}">▼</span>
                <span class="node-icon">📁</span>
                <span class="node-name">\${escapeHtml(node.name)}</span>
                <div class="node-meta">
                  <div class="action-group">
                    <button class="zip-btn" onclick="downloadProjectZip('\${safePath}', '\${safeName}', event)" title="Pobierz jako ZIP">
                      📦 ZIP
                    </button>
                    \${node.mainHtml ? \`<a href="\${encodeURI(node.mainHtml)}" class="launch-btn" onclick="event.stopPropagation()">▶ Otwórz</a>\` : ''}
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
          const isHtml = node.isHtml;
          const fileIcon = getFileIcon(node.ext, isHtml);
          const linkUrl = encodeURI(node.path);

          html += \`
            <div class="tree-node">
              <a href="\${linkUrl}" class="tree-row is-file" \${indentStyle}>
                <span style="width: 14px; display:inline-block;"></span>
                <span class="node-icon">\${fileIcon}</span>
                <span class="node-name">\${escapeHtml(node.name)}</span>
                <div class="node-meta">
                  <span class="file-size">\${formatSize(node.size)}</span>
                  \${isHtml ? \`<span class="launch-btn">🚀 Uruchom</span>\` : ''}
                </div>
              </a>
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
        container.innerHTML = \`<div class="empty-search">🔍 Nie znaleziono plików ani folderów pasujących do "\${escapeHtml(currentFilter)}"</div>\`;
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

    // Domyślnie rozwijamy foldery główne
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
console.log('✅ Pomyślnie zaktualizowano index.html oraz tree_data.json!');
