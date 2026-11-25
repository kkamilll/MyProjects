<?php
session_start();
include 'config/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error_message = "Podane hasła nie są identyczne.";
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

            if ($stmt2->execute()) {
                session_regenerate_id(true);
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = $conn->insert_id;
                header("Location: home.php");
                exit();
            } else {
                $error_message = "Rejestracja nie powiodła się. Spróbuj ponownie.";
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
            <label for="username">Nazwa użytkownika:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Hasło:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">Powtórz hasło:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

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
