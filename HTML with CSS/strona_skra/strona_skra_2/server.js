const http = require('http');
const fs = require('fs');
const path = require('path');

const PORT = 3000;
const HOST = '127.0.0.1';
const ROOT = __dirname;

const MIME_TYPES = {
    '.html': 'text/html; charset=utf-8',
    '.css': 'text/css',
    '.js': 'text/javascript',
    '.json': 'application/json',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.gif': 'image/gif',
    '.ico': 'image/x-icon',
    '.svg': 'image/svg+xml'
};

const server = http.createServer((req, res) => {
    // Odkodowanie URL (bez parametrów) w celu obsługi spacji i polskich znaków
    let urlPath;
    try {
        urlPath = decodeURIComponent(req.url.split('?')[0]);
    } catch {
        urlPath = null;
    }
    if (urlPath === null || urlPath.includes('\0')) {
        res.writeHead(400, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('400 - Nieprawidłowy adres');
        return;
    }

    const filePath = path.join(ROOT, urlPath === '/' ? 'index.html' : urlPath);

    // Blokada wyjścia poza katalog strony (np. /../../plik)
    if (!filePath.startsWith(ROOT + path.sep)) {
        res.writeHead(403, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('403 - Brak dostępu');
        return;
    }

    // Sprawdzenie czy plik istnieje
    fs.stat(filePath, (err, stats) => {
        if (err || !stats.isFile()) {
            res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
            res.end('404 - Nie znaleziono pliku');
            return;
        }

        // Pobranie rozszerzenia i odpowiedniego typu MIME
        const ext = path.extname(filePath).toLowerCase();
        const contentType = MIME_TYPES[ext] || 'application/octet-stream';

        // Odczytanie i wysłanie pliku
        fs.readFile(filePath, (error, content) => {
            if (error) {
                res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
                res.end('500 - Błąd wewnętrzny serwera');
            } else {
                res.writeHead(200, { 'Content-Type': contentType });
                res.end(content);
            }
        });
    });
});

server.listen(PORT, HOST, () => {
    console.log(`\n==================================================`);
    console.log(` Serwer KPS Skra Bełchatów uruchomiony pomyślnie!`);
    console.log(` Otwórz w przeglądarce: http://localhost:${PORT}`);
    console.log(`==================================================\n`);
});
