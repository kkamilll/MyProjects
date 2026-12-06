const http = require('http');
const fs = require('fs');
const path = require('path');

const PORT = 3000;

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
    // Odkodowanie URL w celu obsługi spacji i polskich znaków w nazwach plików
    let filePath = path.join(__dirname, decodeURIComponent(req.url));
    
    // Domyślny plik dla głównej ścieżki
    if (req.url === '/' || req.url === '') {
        filePath = path.join(__dirname, 'index.html');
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

server.listen(PORT, () => {
    console.log(`\n==================================================`);
    console.log(` Serwer KPS Skra Bełchatów uruchomiony pomyślnie!`);
    console.log(` Otwórz w przeglądarce: http://localhost:${PORT}`);
    console.log(`==================================================\n`);
});
