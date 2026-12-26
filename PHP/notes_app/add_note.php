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
    $topic = trim(post_string('topic'));
    $content = post_string('content');
    $user_id = (int)$_SESSION['user_id'];

    $error_message = note_error($topic, $content);
    if ($error_message === null) {
        $stmt = $conn->prepare("INSERT INTO notes (user_id, topic, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $topic, $content);
        $stmt->execute();
        header("Location: home.php");
        exit();
    }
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

        <?php if (isset($error_message)): ?>
            <p class="error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <form action="add_note.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

            <label for="topic">Tytuł:</label>
            <input type="text" id="topic" name="topic" maxlength="255" value="<?php echo htmlspecialchars($topic ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>

            <label for="content">Treść:</label>
            <textarea id="content" name="content" required><?php echo htmlspecialchars($content ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">Zapisz notatkę</button>
        </form>
    </div>
</body>
</html>
