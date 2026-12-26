<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(mixed $token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Zwraca pole formularza jako tekst; tablice, błędne kodowanie i brakujące pola traktuje jak pusty ciąg
function post_string(string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? $value : '';
}

// Sprawdza notatkę względem limitów kolumn w bazie; zwraca komunikat błędu lub null
function note_error(string $topic, string $content): ?string {
    if ($topic === '' || trim($content) === '') {
        return "Tytuł i treść notatki są wymagane.";
    }
    if (mb_strlen($topic) > 255) {
        return "Tytuł może mieć maksymalnie 255 znaków.";
    }
    if (strlen($content) > 65535) {
        return "Treść notatki jest zbyt długa.";
    }
    return null;
}

$servername = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$dbname = getenv('DB_NAME') ?: "notes_db";

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log("notes_app DB connection failed: " . $e->getMessage());
    http_response_code(503);
    die("Błąd połączenia z bazą danych. Spróbuj ponownie później.");
}
?>
