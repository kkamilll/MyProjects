<?php
require_once 'db_connection.php';

// Sprawdź czy użytkownik jest zalogowany
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$imie = $_SESSION['imie'];
$nazwisko = $_SESSION['nazwisko'];
$email = $_SESSION['email'];
$rola = $_SESSION['rola'];
$stanowisko = $_SESSION['stanowisko'];

// Lista pracowników zawiera dane osobowe, dlatego widzą ją tylko administrator i kierownik
$moze_widziec_liste = in_array($rola, ['Administrator', 'Kierownik'], true);
$pracownicy = !$moze_widziec_liste ? null : $conn->query("SELECT id, login, imie, nazwisko, email, rola, stanowisko, data_utworzenia FROM `uzytkownicy` ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Pracownika | Portal Pracowniczy</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="dashboard-container">
    <header class="dash-header">
      <div class="dash-brand">
        <span class="brand-icon">🏢</span>
        <div>
          <h1>Portal Pracowniczy</h1>
          <span class="dash-subtitle">System Zarządzania Personelem</span>
        </div>
      </div>

      <div class="dash-user">
        <div class="user-avatar"><?php
          $initials = function_exists('mb_substr')
            ? mb_strtoupper(mb_substr($imie, 0, 1, 'UTF-8') . mb_substr($nazwisko, 0, 1, 'UTF-8'), 'UTF-8')
            : strtoupper(substr($imie, 0, 1) . substr($nazwisko, 0, 1));
          echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');
        ?></div>
        <div class="user-info">
          <div class="user-name"><?php echo htmlspecialchars($imie . ' ' . $nazwisko); ?></div>
          <span class="badge badge-<?php echo strtolower($rola); ?>"><?php echo htmlspecialchars($rola); ?></span>
        </div>
        <form method="POST" action="logout.php">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit" class="btn btn-outline">Wyloguj</button>
        </form>
      </div>
    </header>

    <div class="dash-grid">
      <!-- Karta profilu -->
      <div class="card profile-card">
        <h3>👤 Twój Profil</h3>
        <div class="profile-details">
          <div class="detail-row">
            <span class="detail-label">Imię i Nazwisko:</span>
            <span class="detail-value"><?php echo htmlspecialchars($imie . ' ' . $nazwisko); ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Adres E-mail:</span>
            <span class="detail-value"><?php echo htmlspecialchars($email); ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Rola w systemie:</span>
            <span class="detail-value"><?php echo htmlspecialchars($rola); ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Stanowisko:</span>
            <span class="detail-value"><?php echo htmlspecialchars($stanowisko); ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Status sesji:</span>
            <span class="detail-value" style="color: #10b981;">🟢 Zalogowano pomyślnie</span>
          </div>
        </div>
      </div>

      <!-- Karta statystyk -->
      <div class="card stats-card">
        <h3>📊 Informacje o Systemie</h3>
        <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
          System logowania wykorzystuje bezpieczne hashowanie <strong>bcrypt</strong> (<code>password_hash</code> i <code>password_verify</code>) oraz ochronę sesji za pomocą tokenów sesyjnych PHP.
        </p>
        <div style="margin-top: 1.25rem; background: rgba(0,0,0,0.25); padding: 0.85rem; border-radius: 8px; border: 1px solid var(--border-subtle);">
          <small style="color: var(--text-dim); display: block; margin-bottom: 0.3rem;">Baza danych:</small>
          <code style="color: var(--accent-blue);">MySQL: pracownicy.uzytkownicy</code>
        </div>
      </div>
    </div>

    <?php if ($pracownicy): ?>
    <!-- Tabela pracowników -->
    <div class="card" style="margin-top: 1.5rem;">
      <div class="card-header-flex">
        <h3>👥 Lista Zarejestrowanych Pracowników</h3>
        <span class="badge"><?php echo $pracownicy->num_rows; ?> kont w bazie</span>
      </div>

      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Pracownik</th>
              <th>Login</th>
              <th>E-mail</th>
              <th>Stanowisko</th>
              <th>Rola</th>
              <th>Data utworzenia</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $pracownicy->fetch_assoc()): ?>
              <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['imie'] . ' ' . $row['nazwisko']); ?></strong></td>
                <td><code><?php echo htmlspecialchars($row['login']); ?></code></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['stanowisko']); ?></td>
                <td>
                  <span class="badge badge-<?php echo strtolower($row['rola']); ?>">
                    <?php echo htmlspecialchars($row['rola']); ?>
                  </span>
                </td>
                <td style="color: var(--text-dim); font-size: 0.82rem;"><?php echo $row['data_utworzenia']; ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>

</body>
</html>
