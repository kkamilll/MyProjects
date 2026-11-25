<?php
session_start();
include 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = (int)$_SESSION['user_id'];

if (isset($_GET['id'])) {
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
    <title>Podgląd notatki</title>
</head>
<body>
    <div class="container">
        <h2>Podgląd notatki</h2>
        <a href="home.php">Powrót do listy</a>

        <h3><?php echo htmlspecialchars($note['topic'], ENT_QUOTES, 'UTF-8'); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($note['content'], ENT_QUOTES, 'UTF-8')); ?></p>
    </div>
</body>
</html>
