<?php
session_start();
include 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic = $_POST['topic'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $stmt2 = $conn->prepare("INSERT INTO notes (user_id, topic, content) VALUES (?, ?, ?)");
    $stmt2->bind_param("iss", $user_id, $topic, $content);
    $stmt2->execute();
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Add Note</title>
</head>
<body>
    <div class="container">
        <h2>Add New Note</h2>
        <a href="home.php">Back to Home</a>

        <form action="add_note.php" method="post">
            <label for="topic">Topic:</label>
            <input type="text" name="topic" required>

            <label for="content">Content:</label>
            <textarea name="content" required></textarea>

            <button type="submit">Add Note</button>
        </form>
    </div>
</body>
</html>
