<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Konfiguracja połączenia z bazą danych
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = 'test';

// Próba nawiązania połączenia z bazą 'test'
$polaczenie = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$db_online = true;

if (mysqli_connect_errno()) {
    $db_online = false;
}

$message = '';
$message_class = '';

// Odbieranie i przetwarzanie formularza metodą POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_post = $_POST['csrf_token'] ?? '';
    if (!is_string($csrf_post) || !hash_equals($_SESSION['csrf_token'], $csrf_post)) {
        $message = "Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.";
        $message_class = "alert-error";
    } else {
    $imie = isset($_POST['imie']) ? trim($_POST['imie']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $wiek_raw = isset($_POST['wiek']) ? trim($_POST['wiek']) : '';
    $wiek = is_numeric($wiek_raw) ? intval($wiek_raw) : null;
    $haslo = isset($_POST['haslo']) ? $_POST['haslo'] : '';
    $nazwisko = isset($_POST['nazwisko']) ? trim($_POST['nazwisko']) : '';
    $telefon = isset($_POST['telefon']) ? trim($_POST['telefon']) : '';
    $miejscowosc = isset($_POST['miejscowosc']) ? trim($_POST['miejscowosc']) : '';

    // Walidacja czy wszystkie pola zostały uzupełnione
    if ($imie !== '' && $email !== '' && $wiek !== null && $haslo !== '' && $nazwisko !== '' && $telefon !== '' && $miejscowosc !== '') {
        if ($db_online) {
            // Dodawanie rekordu przy użyciu bezpiecznych Prepared Statements i hashowania hasła
            $haslo_hash = password_hash($haslo, PASSWORD_DEFAULT);
            $zapytanie_insert = "INSERT INTO test (imie, email, wiek, haslo, nazwisko, telefon, miejscowosc) VALUES (?, ?, ?, ?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($polaczenie, $zapytanie_insert)) {
                mysqli_stmt_bind_param($stmt, "ssissss", $imie, $email, $wiek, $haslo_hash, $nazwisko, $telefon, $miejscowosc);
                
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Rekord został dodany poprawnie!";
                    $message_class = "alert-success";
                } else {
                    $message = "Błąd: nie udało się dodać nowego rekordu.";
                    $message_class = "alert-error";
                }
                mysqli_stmt_close($stmt);
            } else {
                $message = "Błąd bazy danych przy tworzeniu zapytania.";
                $message_class = "alert-error";
            }
        } else {
            $message = "Błąd: Brak połączenia z serwerem MySQL. Rekord nie został zapisany.";
            $message_class = "alert-error";
        }
    } else {
        $message = "Wszystkie pola są wymagane!";
        $message_class = "alert-error";
    }
    }
}

// Pobieranie wszystkich rekordów z bazy danych
$uzytkownicy = [];
if ($db_online) {
    $zapytanie_select = "SELECT * FROM test ORDER BY id DESC";
    $wynik = mysqli_query($polaczenie, $zapytanie_select);
    if ($wynik) {
        while ($wiersz = mysqli_fetch_assoc($wynik)) {
            $uzytkownicy[] = $wiersz;
        }
        mysqli_free_result($wynik);
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Zarządzanie Bazą Danych MySQL</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <!-- Pasek Nawigacji -->
    <nav class="navbar">
        <div class="nav-brand">
            🚀 Dashboard
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link">Licznik</a></li>
            <li><a href="rejestracja.php" class="nav-link active">Zarządzanie Bazą</a></li>
        </ul>
        <div class="db-status" title="Status połączenia z bazą 'test'">
            <span class="status-dot <?php echo $db_online ? 'online' : 'offline'; ?>"></span>
            <span>Baza: <?php echo $db_online ? 'Połączono' : 'Rozłączono'; ?></span>
        </div>
    </nav>

    <!-- Kontener Główny -->
    <main class="container">
        <!-- Tytuł podstrony -->
        <h1 class="page-title">Rejestracja Użytkowników</h1>
        <p class="page-subtitle">Wypełnij poniższy formularz, aby dodać nowego użytkownika do lokalnej bazy danych.</p>

        <!-- Wyświetlanie alertu informacyjnego -->
        <?php if ($message !== ''): ?>
            <div class="alert <?php echo $message_class; ?>">
                <span><?php echo ($message_class === 'alert-success') ? '✅' : '⚠️'; ?></span>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php endif; ?>

        <!-- Układ kafelkowy (formularz + tabela) -->
        <div class="dashboard-grid">
            
            <!-- Karta Formularza -->
            <section class="card">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem;">Dodaj Użytkownika</h2>
                <form action="rejestracja.php" method="post" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"/>
                    <div class="form-group">
                        <label class="form-label" for="imie">Imię</label>
                        <input type="text" id="imie" name="imie" class="form-control" placeholder="np. Jan" required/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="nazwisko">Nazwisko</label>
                        <input type="text" id="nazwisko" name="nazwisko" class="form-control" placeholder="np. Kowalski" required/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="np. jan@domena.pl" required/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="wiek">Wiek</label>
                        <input type="number" id="wiek" name="wiek" class="form-control" min="1" max="150" placeholder="np. 25" required/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="haslo">Hasło</label>
                        <input type="password" id="haslo" name="haslo" class="form-control" placeholder="Wpisz bezpieczne hasło" required/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="telefon">Telefon</label>
                        <input type="tel" id="telefon" name="telefon" class="form-control" pattern="[0-9]{9,12}" placeholder="np. 123456789" required/>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="miejscowosc">Miejscowość</label>
                        <input type="text" id="miejscowosc" name="miejscowosc" class="form-control" placeholder="np. Warszawa" required/>
                    </div>
                    <button type="submit" class="btn" style="margin-top: 1rem;">Dodaj użytkownika</button>
                </form>
            </section>

            <!-- Karta Listy Użytkowników -->
            <section class="card" style="display: flex; flex-direction: column;">
                <h2 style="font-size: 1.3rem; margin-bottom: 1.5rem;">Zapisane rekordy (<?php echo count($uzytkownicy); ?>)</h2>
                
                <?php if (!$db_online): ?>
                    <div class="alert alert-error" style="margin-bottom: 0;">
                        <span>⚠️</span>
                        <span>Baza danych nie jest dostępna. Upewnij się, że serwer MySQL działa i zaimportowano plik SQL.</span>
                    </div>
                <?php elseif (empty($uzytkownicy)): ?>
                    <div class="alert alert-error" style="margin-bottom: 0; background: rgba(255, 255, 255, 0.02); border-color: rgba(255, 255, 255, 0.05); color: var(--text-muted);">
                        <span>ℹ️</span>
                        <span>Brak zapisanych rekordów w bazie danych. Użyj formularza po lewej stronie, aby dodać pierwszy rekord.</span>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Imię</th>
                                    <th>Nazwisko</th>
                                    <th>E-mail</th>
                                    <th>Telefon</th>
                                    <th>Miejscowość</th>
                                    <th>Wiek</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($uzytkownicy as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['imie']); ?></td>
                                        <td><?php echo htmlspecialchars($user['nazwisko']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['telefon']); ?></td>
                                        <td><?php echo htmlspecialchars($user['miejscowosc']); ?></td>
                                        <td><?php echo htmlspecialchars($user['wiek']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <!-- Stopka -->
    <footer class="footer">
        &copy; <?php echo date("Y"); ?> Zarządzanie Bazą Użytkowników. Wszystkie prawa zastrzeżone.
    </footer>
</body>
</html>
<?php
// Zamknięcie połączenia na samym końcu skryptu
if ($db_online && $polaczenie) {
    mysqli_close($polaczenie);
}
?>
