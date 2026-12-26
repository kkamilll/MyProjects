<?php
require_once 'config/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error_message = "Nieprawidłowy token bezpieczeństwa. Odśwież stronę i spróbuj ponownie.";
    } else {
        $username = trim(post_string('username'));
        $password = post_string('password');

        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        $row = $result->fetch_assoc();

        // Hash zastępczy wyrównuje czas odpowiedzi, gdy konto nie istnieje
        $hash = $row['password'] ?? '$2y$10$lnpo8Gwd17apfroxA3AHM.WfEfwOD4yYtWTa91PG/xTT490QWeYqS';

        if (password_verify($password, $hash) && $row) {
            session_regenerate_id(true);
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];
            header("Location: home.php");
            exit();
        } else {
            $error_message = "Nieprawidłowa nazwa użytkownika lub hasło.";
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
    <title>Logowanie</title>
</head>
<body>
    <div class="container">
        <h2>Logowanie</h2>
        <form action="login.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

            <label for="username">Nazwa użytkownika:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Hasło:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Zaloguj się</button>
        </form>

        <p>Nie masz jeszcze konta? <a href="register.php">Zarejestruj się tutaj</a>.</p>

        <?php
        if (isset($error_message)) {
            echo "<p class='error'>" . htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') . "</p>";
        }
        ?>
    </div>
</body>
</html>
