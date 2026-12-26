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

$host = getenv('DB_HOST') ?: "localhost";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$dbname = getenv('DB_NAME') ?: "pracownicy";

// 1. Sprawdź połączenie z serwerem MySQL
try {
    $conn = new mysqli($host, $user, $pass);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log("logowanie DB connection failed: " . $e->getMessage());
    http_response_code(503);
    die("<div style='font-family:sans-serif; padding:2rem; background:#111726; color:#f8fafc; border-radius:12px; margin:2rem auto; max-width:600px;'>
        <h2 style='color:#ef4444;'>❌ Błąd połączenia z bazą MySQL</h2>
        <p>Nie udało się połączyć z serwerem bazy danych.</p>
        <p style='color:#94a3b8;'>Upewnij się, że serwer MySQL (Docker, XAMPP lub Laragon) jest uruchomiony.</p>
    </div>");
}

// 2. Utwórz bazę jeśli nie istnieje
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbname);

// 3. Utwórz tabelę uzytkownicy jeśli nie istnieje
$createTableSql = "CREATE TABLE IF NOT EXISTS `uzytkownicy` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `login` VARCHAR(50) NOT NULL UNIQUE,
  `haslo` VARCHAR(255) NOT NULL,
  `imie` VARCHAR(50) NOT NULL,
  `nazwisko` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `rola` ENUM('Administrator', 'Pracownik', 'Kierownik') DEFAULT 'Pracownik',
  `stanowisko` VARCHAR(100) DEFAULT 'Specjalista',
  `data_utworzenia` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$conn->query($createTableSql);

// 4. Jeśli brak użytkowników, dodaj domyślne konta testowe
$checkUsers = $conn->query("SELECT COUNT(*) as count FROM `uzytkownicy`");
$userCount = $checkUsers ? $checkUsers->fetch_assoc()['count'] : 0;

if ($userCount == 0) {
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $userPass = password_hash('pracownik1', PASSWORD_DEFAULT);
    $managerPass = password_hash('pracownik2', PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO `uzytkownicy` (`login`, `haslo`, `imie`, `nazwisko`, `email`, `rola`, `stanowisko`) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $l1 = 'admin'; $im1 = 'Administrator'; $nz1 = 'Systemu'; $em1 = 'admin@firma.pl'; $r1 = 'Administrator'; $st1 = 'Główny Administrator IT';
    $stmt->bind_param('sssssss', $l1, $adminPass, $im1, $nz1, $em1, $r1, $st1);
    $stmt->execute();
    
    $l2 = 'jan.kowalski'; $im2 = 'Jan'; $nz2 = 'Kowalski'; $em2 = 'jan.kowalski@firma.pl'; $r2 = 'Pracownik'; $st2 = 'Programista PHP';
    $stmt->bind_param('sssssss', $l2, $userPass, $im2, $nz2, $em2, $r2, $st2);
    $stmt->execute();

    $l3 = 'anna.nowak'; $im3 = 'Anna'; $nz3 = 'Nowak'; $em3 = 'anna.nowak@firma.pl'; $r3 = 'Kierownik'; $st3 = 'Kierownik Projektu';
    $stmt->bind_param('sssssss', $l3, $managerPass, $im3, $nz3, $em3, $r3, $st3);
    $stmt->execute();
}
?>
