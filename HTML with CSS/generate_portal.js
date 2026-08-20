const fs = require('fs');
const path = require('path');

const root = __dirname;
const treeData = JSON.parse(fs.readFileSync(path.join(root, 'tree_data.json'), 'utf-8'));

function formatBytes(bytes) {
  if (!bytes || bytes === 0) return '0 B';
  const k = 1024;
  const sizes = ['B', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
}

const htmlContent = `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HTML & CSS Projects Explorer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <style>
    :root {
      --bg-base: #0a0d14;
      --bg-surface: #101522;
      --bg-elevated: #161c2e;
      --bg-hover: rgba(0, 229, 255, 0.08);
      --bg-active: rgba(0, 229, 255, 0.16);
      --border-subtle: #1e263c;
      --border-focus: #00e5ff;
      --text-main: #e2e8f0;
      --text-muted: #8492a6;
      --text-dim: #4a5568;
      --accent-cyan: #00e5ff;
      --accent-emerald: #10b981;
      --accent-amber: #f59e0b;
      --font-sans: 'Inter', system-ui, -apple-system, sans-serif;
      --font-mono: 'Fira Code', ui-monospace, monospace;
      --radius-sm: 6px;
      --radius-md: 10px;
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
      font-family: var(--font-sans);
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
        radial-gradient(circle at 15% 15%, rgba(0, 229, 255, 0.04) 0%, transparent 40%),
        linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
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
      padding: 1rem 1.25rem 2.5rem;
    }

    header {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 0.9rem 1.25rem;
      margin-bottom: 1rem;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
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
      width: 10px;
      height: 10px;
      background: var(--accent-emerald);
      border-radius: 50%;
      box-shadow: 0 0 10px var(--accent-emerald);
    }

    .header-title {
      font-family: var(--font-mono);
      font-size: 1.1rem;
      font-weight: 700;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      letter-spacing: -0.01em;
    }

    .toolbar {
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }

    .btn-group {
      display: flex;
      background: #07090e;
      padding: 3px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--border-subtle);
      gap: 3px;
    }

    .tool-btn {
      background: transparent;
      border: none;
      color: var(--text-muted);
      padding: 0.4rem 0.8rem;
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

    .explorer-window {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      box-shadow: 0 6px 30px rgba(0,0,0,0.5);
      height: auto;
      transition: height 0.2s ease;
    }

    .explorer-content {
      padding: 0.75rem;
      height: auto;
    }

    /* TREE VIEW */
    .tree-container {
      font-family: var(--font-mono);
      font-size: 0.88rem;
    }

    .tree-node {
      user-select: none;
    }

    .tree-row {
      display: flex;
      align-items: center;
      padding: 0.38rem 0.6rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: background 0.15s ease;
      gap: 0.5rem;
      text-decoration: none;
      color: inherit;
    }

    .tree-row:hover {
      background: var(--bg-hover);
    }

    .folder-toggle {
      width: 18px;
      height: 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--text-dim);
      font-size: 0.75rem;
      transition: transform 0.2s ease, color 0.15s;
    }

    .folder-toggle.expanded {
      transform: rotate(90deg);
      color: var(--accent-cyan);
    }

    .node-icon {
      font-size: 1.05rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      width: 20px;
    }

    .node-name {
      font-weight: 500;
      color: var(--text-main);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .tree-row.is-dir .node-name {
      color: #fff;
      font-weight: 600;
    }

    .tree-row.is-html-file .node-name {
      color: #67e8f9;
      font-weight: 600;
    }

    .tree-row:hover .node-name {
      color: #fff;
    }

    .node-meta {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      flex-shrink: 0;
      font-size: 0.76rem;
      color: var(--text-dim);
    }

    .action-group {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }

    .launch-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(0, 229, 255, 0.12);
      border: 1px solid rgba(0, 229, 255, 0.4);
      color: var(--accent-cyan);
      padding: 0.18rem 0.55rem;
      border-radius: var(--radius-sm);
      font-size: 0.75rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .launch-btn:hover {
      background: var(--accent-cyan);
      color: #000;
      box-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
    }

    .zip-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      background: rgba(245, 158, 11, 0.12);
      border: 1px solid rgba(245, 158, 11, 0.4);
      color: #fbbf24;
      padding: 0.18rem 0.55rem;
      border-radius: var(--radius-sm);
      font-size: 0.75rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .zip-btn:hover {
      background: #f59e0b;
      color: #000;
      box-shadow: 0 0 10px rgba(245, 158, 11, 0.5);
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

    .tree-children {
      display: none;
      position: relative;
    }

    .tree-children.open {
      display: block;
    }

    .tree-children::before {
      content: "";
      position: absolute;
      left: calc(var(--level, 1) * 20px - 10px);
      top: 0;
      bottom: 8px;
      width: 1px;
      background: var(--border-subtle);
    }

    /* Toast Notification for ZIP generation */
    #zip-toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: #161c2e;
      border: 1px solid var(--accent-cyan);
      color: #fff;
      padding: 0.75rem 1.25rem;
      border-radius: var(--radius-md);
      font-family: var(--font-mono);
      font-size: 0.85rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.6);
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
        justify-content: flex-end;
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
          <div class="header-title">HTML & CSS PROJECTS</div>
        </div>

        <div class="toolbar">
          <div class="btn-group">
            <button class="tool-btn" id="expand-all-btn" title="Expand all folders">➕ Expand</button>
            <button class="tool-btn" id="collapse-all-btn" title="Collapse all folders">➖ Collapse</button>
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
    <span id="zip-toast-text">Preparing ZIP archive...</span>
  </div>

  <script>
    const TREE_DATA = ${JSON.stringify(treeData, null, 2)};
    const expandedFolders = new Set();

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
      if (['.js', '.json'].includes(ext)) return '📜';
      if (['.jpg', '.jpeg', '.png', '.gif', '.svg', '.ico'].includes(ext)) return '🖼️';
      if (['.md', '.txt'].includes(ext)) return '📝';
      return '📄';
    }

    function showToast(text, icon = '📦', duration = 3000) {
      const toast = document.getElementById('zip-toast');
      document.getElementById('zip-toast-icon').textContent = icon;
      document.getElementById('zip-toast-text').textContent = text;
      toast.style.display = 'flex';
      if (duration > 0) {
        setTimeout(() => {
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
        showToast('JSZip library is not loaded yet.', '⚠️', 3000);
        return;
      }

      const files = getFolderFiles(folderPath);
      if (files.length === 0) {
        showToast('No files to package in this folder.', '⚠️', 3000);
        return;
      }

      const btn = event ? event.currentTarget : null;
      if (btn) btn.classList.add('loading');

      showToast(\`Packaging \${files.length} files for "\${folderName}"...\`, '⏳', 0);

      try {
        const zip = new JSZip();
        const folderZip = zip.folder(folderName);

        for (const filePath of files) {
          const subPath = filePath.startsWith(folderPath + '/') ? filePath.substring(folderPath.length + 1) : filePath;
          
          try {
            const response = await fetch(encodeURI(filePath));
            if (!response.ok) throw new Error(\`Failed to fetch \${filePath}\`);
            const blob = await response.blob();
            folderZip.file(subPath, blob);
          } catch (fetchErr) {
            console.warn('Warning fetching file for ZIP:', filePath, fetchErr);
          }
        }

        showToast(\`Generating \${folderName}.zip...\`, '⚙️', 0);
        const zipBlob = await zip.generateAsync({ type: 'blob' });

        const downloadUrl = URL.createObjectURL(zipBlob);
        const a = document.createElement('a');
        a.href = downloadUrl;
        a.download = \`\${folderName}.zip\`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(downloadUrl), 15000);

        showToast(\`Downloaded \${folderName}.zip!\`, '✅', 3000);
      } catch (err) {
        console.error('Error creating ZIP:', err);
        showToast('Failed to create ZIP archive.', '❌', 3000);
      } finally {
        if (btn) btn.classList.remove('loading');
      }
    }

    function renderTree(nodes, level = 0) {
      let html = '';
      for (const node of nodes) {
        const indentStyle = \`style="padding-left: \${level * 20 + 8}px;"\`;
        
        if (node.type === 'dir') {
          const isExpanded = expandedFolders.has(node.path);
          const safePath = node.path.replace(/'/g, "\\\\'");
          const safeName = node.name.replace(/'/g, "\\\\'");
          
          html += \`
            <div class="tree-node">
              <div class="tree-row is-dir" \${indentStyle} onclick="toggleFolder('\${safePath}')">
                <span class="folder-toggle \${isExpanded ? 'expanded' : ''}">▶</span>
                <span class="node-icon">\${isExpanded ? '📂' : '📁'}</span>
                <span class="node-name">\${escapeHtml(node.name)}</span>
                <div class="node-meta">
                  <div class="action-group">
                    <button class="zip-btn" onclick="downloadProjectZip('\${safePath}', '\${safeName}', event)" title="Download this folder/project as ZIP">
                      📦 ZIP
                    </button>
                    \${node.mainHtml ? \`<a href="\${encodeURI(node.mainHtml)}" class="launch-btn" onclick="event.stopPropagation()">▶ Open</a>\` : ''}
                  </div>
                </div>
              </div>
              <div class="tree-children \${isExpanded ? 'open' : ''}" style="--level: \${level + 1}">
                \${node.children ? renderTree(node.children, level + 1) : ''}
              </div>
            </div>
          \`;
        } else {
          const isHtml = node.isHtml;
          const fileIcon = getFileIcon(node.ext, isHtml);
          const linkUrl = encodeURI(node.path);

          html += \`
            <div class="tree-node">
              <a href="\${linkUrl}" class="tree-row is-file \${isHtml ? 'is-html-file' : ''}" \${indentStyle}>
                <span style="width: 18px; display:inline-block;"></span>
                <span class="node-icon">\${fileIcon}</span>
                <span class="node-name">\${escapeHtml(node.name)}</span>
                <div class="node-meta">
                  <span>\${formatSize(node.size)}</span>
                  \${isHtml ? \`<span class="launch-btn">🚀 Launch</span>\` : ''}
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
      container.innerHTML = \`<div class="tree-container">\${renderTree(TREE_DATA)}</div>\`;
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
console.log('Successfully regenerated index.html with pure Tree view!');
