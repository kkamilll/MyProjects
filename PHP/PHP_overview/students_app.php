<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista Uczniów</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      background: #0f0f1a;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;
      color: #e2e8f0;
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
    }

    .header h1 {
      font-size: 2.4rem;
      font-weight: 700;
      background: linear-gradient(135deg, #a78bfa, #60a5fa, #34d399);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 8px;
    }

    .header p {
      color: #64748b;
      font-size: 0.95rem;
    }

    .search-bar {
      width: 100%;
      max-width: 520px;
      margin-bottom: 28px;
      position: relative;
    }

    .search-bar input {
      width: 100%;
      padding: 14px 20px 14px 48px;
      background: #1e1e30;
      border: 1px solid #2d2d50;
      border-radius: 14px;
      color: #e2e8f0;
      font-family: 'Inter', sans-serif;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .search-bar input::placeholder { color: #475569; }

    .search-bar input:focus {
      border-color: #7c3aed;
      box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
    }

    .search-bar .icon {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: #475569;
      font-size: 1.1rem;
    }

    .stats {
      display: flex;
      gap: 16px;
      margin-bottom: 28px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .stat-card {
      background: linear-gradient(135deg, #1e1e30, #252540);
      border: 1px solid #2d2d50;
      border-radius: 12px;
      padding: 14px 24px;
      text-align: center;
    }

    .stat-card .num {
      font-size: 1.6rem;
      font-weight: 700;
      color: #a78bfa;
    }

    .stat-card .label {
      font-size: 0.78rem;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .table-wrapper {
      width: 100%;
      max-width: 680px;
      background: #1a1a2e;
      border: 1px solid #2d2d50;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background: linear-gradient(135deg, #1e1e40, #252550);
    }

    thead th {
      padding: 16px 20px;
      text-align: left;
      font-size: 0.78rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #7c3aed;
      border-bottom: 1px solid #2d2d50;
    }

    tbody tr {
      border-bottom: 1px solid #1e1e38;
      transition: background 0.15s;
    }

    tbody tr:last-child { border-bottom: none; }

    tbody tr:hover { background: rgba(124, 58, 237, 0.07); }

    tbody td {
      padding: 14px 20px;
      font-size: 0.92rem;
    }

    .nr-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      background: linear-gradient(135deg, #7c3aed, #4f46e5);
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.82rem;
      color: #fff;
    }

    .name { font-weight: 500; color: #e2e8f0; }
    .surname { color: #94a3b8; }

    .error-msg {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
      border-radius: 12px;
      padding: 20px 28px;
      color: #fca5a5;
      font-size: 0.92rem;
      max-width: 520px;
      text-align: center;
    }

    .empty-msg {
      padding: 40px 20px;
      text-align: center;
      color: #475569;
      font-size: 0.92rem;
    }

    .cors-notice {
      margin-top: 24px;
      background: rgba(251, 191, 36, 0.08);
      border: 1px solid rgba(251, 191, 36, 0.2);
      border-radius: 12px;
      padding: 16px 22px;
      max-width: 680px;
      font-size: 0.85rem;
      color: #fbbf24;
      display: none;
    }

    .cors-notice strong { display: block; margin-bottom: 4px; }
  </style>
</head>
<body>
  <div style="width:100%; max-width:680px; text-align:left; margin-bottom: 20px;">
    <a href="index.php" style="color: #a78bfa; text-decoration: none; font-weight: bold; font-size: 1.1rem;">&laquo; Wróć do menu głównego</a>
  </div>
  <div class="header">
    <h1>📋 Lista Uczniów</h1>
    <p>Dane wczytywane z <code>baza.json</code></p>
  </div>

  <div class="search-bar">
    <span class="icon">🔍</span>
    <input type="text" id="searchInput" placeholder="Szukaj po imieniu lub nazwisku…">
  </div>

  <div class="stats">
    <div class="stat-card">
      <div class="num" id="totalCount">—</div>
      <div class="label">Wszystkich</div>
    </div>
    <div class="stat-card">
      <div class="num" id="visibleCount">—</div>
      <div class="label">Widocznych</div>
    </div>
  </div>

  <div id="errorBox" class="error-msg" style="display:none;"></div>

  <div class="table-wrapper" id="tableWrapper" style="display:none;">
    <table>
      <thead>
        <tr>
          <th>Nr</th>
          <th>Imię</th>
          <th>Nazwisko</th>
        </tr>
      </thead>
      <tbody id="tbody"></tbody>
    </table>
  </div>

  <div class="cors-notice" id="corsNotice">
    <strong>⚠️ Błąd ładowania pliku (CORS)</strong>
    Otwierasz plik bezpośrednio z dysku (<code>file://</code>). Uruchom lokalny serwer — zobacz <strong>README.md</strong> jak to zrobić jednym kliknięciem.
  </div>

  <script>
    let allData = [];

    async function loadData() {
      try {
        const res = await fetch('baza.json');
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        allData = await res.json();
        document.getElementById('totalCount').textContent = allData.length;
        document.getElementById('visibleCount').textContent = allData.length;
        document.getElementById('tableWrapper').style.display = '';
        renderTable(allData);
      } catch (err) {
        if (err.message.includes('Failed to fetch') || err.name === 'TypeError') {
          document.getElementById('corsNotice').style.display = '';
          document.getElementById('errorBox').style.display = '';
          document.getElementById('errorBox').textContent =
            'Nie można wczytać baza.json. Otwórz przez lokalny serwer (patrz README).';
        } else {
          document.getElementById('errorBox').style.display = '';
          document.getElementById('errorBox').textContent = 'Błąd: ' + err.message;
        }
      }
    }

    function escapeHtml(value) {
      const div = document.createElement('div');
      div.textContent = value;
      return div.innerHTML;
    }

    function renderTable(data) {
      document.getElementById('visibleCount').textContent = data.length;
      const tbody = document.getElementById('tbody');
      if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="empty-msg">Brak wyników</td></tr>';
        return;
      }
      tbody.innerHTML = data.map(u => `
        <tr>
          <td><span class="nr-badge">${escapeHtml(u.nr)}</span></td>
          <td class="name">${escapeHtml(u.imie)}</td>
          <td class="surname">${escapeHtml(u.nazwisko)}</td>
        </tr>
      `).join('');
    }

    document.getElementById('searchInput').addEventListener('input', function () {
      const q = this.value.toLowerCase().trim();
      const filtered = allData.filter(u =>
        u.imie.toLowerCase().includes(q) ||
        u.nazwisko.toLowerCase().includes(q) ||
        u.nr.toString().includes(q)
      );
      renderTable(filtered);
    });

    loadData();
  </script>
</body>
</html>
