<?php
require_once 'db_connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim(post_string('login'));
    $haslo = post_string('haslo');
    $haslo2 = post_string('haslo2');
    $imie = trim(post_string('imie'));
    $nazwisko = trim(post_string('nazwisko'));
    $email = trim(post_string('email'));
    $stanowisko = trim(post_string('stanowisko')) ?: 'Młodszy Specjalista';
    $rola = 'Pracownik';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.';
    } elseif (in_array('', [$login, $haslo, $imie, $nazwisko, $email], true)) {
        $error = 'Wypełnij wszystkie wymagane pola.';
    } elseif ($haslo !== $haslo2) {
        $error = 'Podane hasła nie są identyczne.';
    } elseif (strlen($haslo) < 8) {
        $error = 'Hasło musi mieć co najmniej 8 znaków.';
    } elseif (mb_strlen($login) > 50 || mb_strlen($imie) > 50 || mb_strlen($nazwisko) > 50 || mb_strlen($email) > 100 || mb_strlen($stanowisko) > 100) {
        $error = 'Jedno z pól jest zbyt długie.';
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

            try {
                $insert->execute();
                header("Location: login.php?registered=1");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("logowanie registration failed: " . $e->getMessage());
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
            <input type="text" id="imie" name="imie" required placeholder="np. Piotr" value="<?php echo htmlspecialchars(post_string('imie')); ?>">
          </div>
          <div class="form-group">
            <label for="nazwisko">Nazwisko *</label>
            <input type="text" id="nazwisko" name="nazwisko" required placeholder="np. Wiśniewski" value="<?php echo htmlspecialchars(post_string('nazwisko')); ?>">
          </div>
        </div>

        <div class="form-group">
          <label for="email">Adres E-mail *</label>
          <input type="email" id="email" name="email" required placeholder="piotr.wisniewski@firma.pl" value="<?php echo htmlspecialchars(post_string('email')); ?>">
        </div>

        <div class="form-group">
          <label for="stanowisko">Stanowisko</label>
          <input type="text" id="stanowisko" name="stanowisko" placeholder="np. Frontend Developer" value="<?php echo htmlspecialchars(post_string('stanowisko')); ?>">
        </div>

        <div class="form-group">
          <label for="login">Login *</label>
          <input type="text" id="login" name="login" required placeholder="np. piotr.wisniewski" value="<?php echo htmlspecialchars(post_string('login')); ?>">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="haslo">Hasło *</label>
            <input type="password" id="haslo" name="haslo" minlength="8" required placeholder="Min. 8 znaków">
          </div>
          <div class="form-group">
            <label for="haslo2">Powtórz Hasło *</label>
            <input type="password" id="haslo2" name="haslo2" minlength="8" required placeholder="Powtórz hasło">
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
