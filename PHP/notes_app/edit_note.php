<?php
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Nieprawidłowy token bezpieczeństwa.");
    }
    $noteId = isset($_POST['note_id']) ? (int)$_POST['note_id'] : 0;
    $newTopic = trim(post_string('new_topic'));
    $newContent = post_string('new_content');

    $error_message = note_error($newTopic, $newContent);
    if ($error_message === null) {
        $stmt = $conn->prepare("UPDATE notes SET topic = ?, content = ?, modified_at = NOW() WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ssii", $newTopic, $newContent, $noteId, $userId);
        $stmt->execute();
        header("Location: home.php");
        exit();
    }
    // Zachowaj wpisany tekst, aby użytkownik mógł go poprawić
    $note = ['topic' => $newTopic, 'content' => $newContent];
} elseif (isset($_GET['id'])) {
    $noteId = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $noteId, $userId);
    $stmt->execute();
    $noteResult = $stmt->get_result();
    $note = $noteResult->fetch_assoc();

    if (!$note) {
        header("Location: home.php");
        exit();
    }
} else {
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
    <title>Edytuj notatkę</title>
</head>
<body>
    <div class="container">
        <h2>Edytuj notatkę</h2>
        <a href="home.php">Powrót do listy</a>

        <?php if (isset($error_message)): ?>
            <p class="error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <form action="edit_note.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="note_id" value="<?php echo $noteId; ?>">

            <label for="new_topic">Nowy tytuł:</label>
            <input type="text" id="new_topic" name="new_topic" maxlength="255" value="<?php echo htmlspecialchars($note['topic'], ENT_QUOTES, 'UTF-8'); ?>" required>

            <label for="new_content">Nowa treść:</label>
            <textarea id="new_content" name="new_content" required><?php echo htmlspecialchars($note['content'], ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">Zapisz zmiany</button>
        </form>
    </div>
</body>
</html>
