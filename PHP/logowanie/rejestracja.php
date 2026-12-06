<?php
require_once 'db_connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $haslo = trim($_POST['haslo'] ?? '');
    $haslo2 = trim($_POST['haslo2'] ?? '');
    $imie = trim($_POST['imie'] ?? '');
    $nazwisko = trim($_POST['nazwisko'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $stanowisko = trim($_POST['stanowisko'] ?? 'Młodszy Specjalista');
    $rola = 'Pracownik';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.';
    } elseif (empty($login) || empty($haslo) || empty($imie) || empty($nazwisko) || empty($email)) {
        $error = 'Wypełnij wszystkie wymagane pola.';
    } elseif ($haslo !== $haslo2) {
        $error = 'Podane hasła nie są identyczne.';
    } elseif (strlen($haslo) < 4) {
        $error = 'Hasło musi mieć co najmniej 4 znaki.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Podano nieprawidłowy adres e-mail.';
    } else {
        // Sprawdź unikalność loginu i emaila
        $stmt = $conn->prepare("SELECT id FROM `uzytkownicy` WHERE login = ? OR email = ?");
        $stmt->bind_param("ss", $login, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Użytkownik o takim loginie lub adresie e-mail już istnieje.';
            $stmt->close();
        } else {
            $stmt->close();
            $hash = password_hash($haslo, PASSWORD_DEFAULT);

            $insert = $conn->prepare("INSERT INTO `uzytkownicy` (`login`, `haslo`, `imie`, `nazwisko`, `email`, `rola`, `stanowisko`) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert->bind_param("sssssss", $login, $hash, $imie, $nazwisko, $email, $rola, $stanowisko);

            if ($insert->execute()) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                error_log("logowanie registration failed: " . $conn->error);
                $error = 'Wystąpił błąd podczas rejestracji. Spróbuj ponownie.';
            }
            $insert->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rejestracja Pracownika | Portal Pracowniczy</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="auth-container">
    <div class="auth-card" style="max-width: 520px;">
      <div class="auth-header">
        <div class="brand-badge">🏢 Portal Pracowniczy</div>
        <h2>Nowe Konto Pracownika</h2>
        <p>Zarejestruj profil pracownika w bazie danych.</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
          <span>⚠️</span> <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="rejestracja.php" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="form-row">
          <div class="form-group">
            <label for="imie">Imię *</label>
            <input type="text" id="imie" name="imie" required placeholder="np. Piotr" value="<?php echo htmlspecialchars($_POST['imie'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label for="nazwisko">Nazwisko *</label>
            <input type="text" id="nazwisko" name="nazwisko" required placeholder="np. Wiśniewski" value="<?php echo htmlspecialchars($_POST['nazwisko'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-group">
          <label for="email">Adres E-mail *</label>
          <input type="email" id="email" name="email" required placeholder="piotr.wisniewski@firma.pl" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="stanowisko">Stanowisko</label>
          <input type="text" id="stanowisko" name="stanowisko" placeholder="np. Frontend Developer" value="<?php echo htmlspecialchars($_POST['stanowisko'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="login">Login *</label>
          <input type="text" id="login" name="login" required placeholder="np. piotr.wisniewski" value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="haslo">Hasło *</label>
            <input type="password" id="haslo" name="haslo" required placeholder="Min. 4 znaki">
          </div>
          <div class="form-group">
            <label for="haslo2">Powtórz Hasło *</label>
            <input type="password" id="haslo2" name="haslo2" required placeholder="Powtórz hasło">
          </div>
        </div>

        <button type="submit" class="btn btn-primary">Zarejestruj konto</button>
      </form>

      <div class="auth-footer">
        Masz już konto? <a href="login.php">Zaloguj się tutaj</a>
      </div>
    </div>
  </div>

</body>
</html>
