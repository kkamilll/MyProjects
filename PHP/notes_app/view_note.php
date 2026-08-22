<?php
session_start();
include 'db_connection.php';

if (isset($_GET['id'])) {
    $noteId = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM notes WHERE id=?");
    $stmt->bind_param("i", $noteId);
    $stmt->execute();
    $noteResult = $stmt->get_result();
    $note = $noteResult->fetch_assoc();
} else {
    header("Location: home.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>View Note</title>
</head>
<body>
    <div class="container">
        <h2>View Note</h2>
        <a href="home.php">Back to Home</a>

        <h3><?php echo htmlspecialchars($note['topic'] ?? ''); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($note['content'] ?? '')); ?></p>
    </div>
</body>
</html>
