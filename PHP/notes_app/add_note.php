<?php
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Nieprawidłowy token bezpieczeństwa.");
    }
    $topic = $_POST['topic'] ?? '';
    $content = $_POST['content'] ?? '';
    $user_id = (int)$_SESSION['user_id'];

    $stmt2 = $conn->prepare("INSERT INTO notes (user_id, topic, content) VALUES (?, ?, ?)");
    $stmt2->bind_param("iss", $user_id, $topic, $content);
    $stmt2->execute();
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Dodaj notatkę</title>
</head>
<body>
    <div class="container">
        <h2>Dodaj nową notatkę</h2>
        <a href="home.php">Powrót do listy</a>

        <form action="add_note.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

            <label for="topic">Tytuł:</label>
            <input type="text" id="topic" name="topic" required>

            <label for="content">Treść:</label>
            <textarea id="content" name="content" required></textarea>

            <button type="submit">Zapisz notatkę</button>
        </form>
    </div>
</body>
</html>
