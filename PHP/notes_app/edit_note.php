<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noteId = $_POST['note_id'];
    $newTopic = $_POST['new_topic'];
    $newContent = $_POST['new_content'];

    $stmt = $conn->prepare("UPDATE notes SET topic=?, content=?, modified_at=NOW() WHERE id=?");
    $stmt->bind_param("ssi", $newTopic, $newContent, $noteId);
    $stmt->execute();
    header("Location: home.php");
}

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
    <title>Edit Note</title>
</head>
<body>
    <div class="container">
        <h2>Edit Note</h2>
        <a href="home.php">Back to Home</a>

        <form action="edit_note.php" method="post">
            <input type="hidden" name="note_id" value="<?php echo $noteId; ?>">

            <label for="new_topic">New Topic:</label>
            <input type="text" name="new_topic" value="<?php echo htmlspecialchars($note['topic'] ?? ''); ?>" required>

            <label for="new_content">New Content:</label>
            <textarea name="new_content" required><?php echo htmlspecialchars($note['content'] ?? ''); ?></textarea>

            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
