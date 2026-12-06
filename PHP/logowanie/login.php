<?php
require_once 'db_connection.php';

$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = 'Konto zostało pomyślnie zarejestrowane! Możesz się zalogować.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $haslo = trim($_POST['haslo'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.';
    } elseif (empty($login) || empty($haslo)) {
        $error = 'Wypełnij wszystkie pola formularza.';
    } else {
        $stmt = $conn->prepare("SELECT id, login, haslo, imie, nazwisko, email, rola, stanowisko FROM `uzytkownicy` WHERE login = ? OR email = ?");
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            // Bezpieczna weryfikacja hasła bcrypt
            if (password_verify($haslo, $user['haslo'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['login'] = $user['login'];
                $_SESSION['imie'] = $user['imie'];
                $_SESSION['nazwisko'] = $user['nazwisko'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['rola'] = $user['rola'];
                $_SESSION['stanowisko'] = $user['stanowisko'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Nieprawidłowe hasło.';
            }
        } else {
            $error = 'Użytkownik o podanym loginie lub adresie e-mail nie istnieje.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logowanie do Systemu | Portal Pracowniczy</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <div class="brand-badge">🏢 Portal Pracowniczy</div>
        <h2>Zaloguj się</h2>
        <p>Wprowadź dane logowania, aby uzyskać dostęp do panelu.</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
          <span>⚠️</span> <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success">
          <span>✅</span> <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="form-group">
          <label for="login">Login lub Adres E-mail</label>
          <input type="text" id="login" name="login" required placeholder="np. admin lub jan.kowalski" value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>">
        </div>

        <div class="form-group">
          <label for="haslo">Hasło</label>
          <input type="password" id="haslo" name="haslo" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-primary">Zaloguj się</button>
      </form>

      <div class="test-accounts">
        <div class="test-title">💡 Szybkie konta testowe (kliknij, aby uzupełnić):</div>
        <div class="test-btn-group">
          <button type="button" class="btn-pill" onclick="fillForm('admin', 'admin123')">
            👑 Admin (admin / admin123)
          </button>
          <button type="button" class="btn-pill" onclick="fillForm('jan.kowalski', 'pracownik1')">
            💼 Pracownik (jan.kowalski / pracownik1)
          </button>
        </div>
      </div>

      <div class="auth-footer">
        Nie masz jeszcze konta pracowniczego? 
        <a href="rejestracja.php">Zarejestruj się</a>
      </div>
    </div>
  </div>

  <script>
    function fillForm(user, pass) {
      document.getElementById('login').value = user;
      document.getElementById('haslo').value = pass;
    }
  </script>
</body>
</html>
