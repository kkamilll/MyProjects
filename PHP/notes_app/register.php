<?php
require_once 'config/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error_message = "Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.";
    } else {
        $username = trim(post_string('username'));
        $password = post_string('password');
        $confirm_password = post_string('confirm_password');

        if ($username === '' || mb_strlen($username) > 50) {
            $error_message = "Nazwa użytkownika musi mieć od 1 do 50 znaków.";
        } elseif ($password !== $confirm_password) {
            $error_message = "Podane hasła nie są identyczne.";
        } elseif (strlen($password) < 8) {
            $error_message = "Hasło musi mieć co najmniej 8 znaków.";
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error_message = "Taka nazwa użytkownika już istnieje.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt2 = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt2->bind_param("ss", $username, $hashed_password);

                try {
                    $stmt2->execute();
                    session_regenerate_id(true);
                    $_SESSION['username'] = $username;
                    $_SESSION['user_id'] = $conn->insert_id;
                    header("Location: home.php");
                    exit();
                } catch (mysqli_sql_exception $e) {
                    error_log("notes_app registration failed: " . $e->getMessage());
                    $error_message = "Rejestracja nie powiodła się. Spróbuj ponownie.";
                }
            }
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
    <title>Rejestracja</title>
</head>
<body>
    <div class="container">
        <h2>Rejestracja</h2>
        <form action="register.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

            <label for="username">Nazwa użytkownika:</label>
            <input type="text" id="username" name="username" maxlength="50" required>

            <label for="password">Hasło (min. 8 znaków):</label>
            <input type="password" id="password" name="password" minlength="8" required>

            <label for="confirm_password">Powtórz hasło:</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>

            <button type="submit">Zarejestruj się</button>
        </form>

        <p>Masz już konto? <a href="login.php">Zaloguj się tutaj</a>.</p>

        <?php
        if (isset($error_message)) {
            echo "<p class='error'>" . htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') . "</p>";
        }
        ?>
    </div>
</body>
</html>
