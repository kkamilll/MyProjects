<?php
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error_message = "Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.";
    } else {
        $currentPassword = post_string('current_password');
        $newPassword = post_string('new_password');
        $confirmedPassword = post_string('confirm_password');
        $userId = (int)$_SESSION['user_id'];

        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $userResult = $stmt->get_result();

        if ($userResult->num_rows > 0) {
            $row = $userResult->fetch_assoc();
            if (strlen($newPassword) < 8) {
                $error_message = "Nowe hasło musi mieć co najmniej 8 znaków.";
            } elseif (password_verify($currentPassword, $row['password']) && $newPassword === $confirmedPassword) {
                $hashed_new_password = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt2 = $conn->prepare("UPDATE users SET password=? WHERE id=?");
                $stmt2->bind_param("si", $hashed_new_password, $userId);
                $stmt2->execute();
                session_regenerate_id(true);
                $success_message = "Hasło zostało pomyślnie zmienione!";
            } else {
                $error_message = "Nieprawidłowe obecne hasło lub nowe hasła nie są identyczne.";
            }
        } else {
            $error_message = "Nie znaleziono użytkownika.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Zmiana hasła</title>
</head>
<body>
    <div class="container">
        <h2>Zmiana hasła</h2>
        <a href="home.php">Powrót do listy</a>

        <form action="change_password.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

            <label for="current_password">Obecne hasło:</label>
            <input type="password" id="current_password" name="current_password" required>

            <label for="new_password">Nowe hasło (min. 8 znaków):</label>
            <input type="password" id="new_password" name="new_password" minlength="8" required>

            <label for="confirm_password">Powtórz nowe hasło:</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>

            <button type="submit">Zmień hasło</button>
        </form>

        <?php
        if (isset($success_message)) {
            echo "<p class='success'>" . htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8') . "</p>";
        } elseif (isset($error_message)) {
            echo "<p class='error'>" . htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') . "</p>";
        }
        ?>
    </div>
</body>
</html>
