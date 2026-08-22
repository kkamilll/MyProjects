<?php
session_start();
include 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$userId = $_SESSION['user_id'];

// Pobierz notatki użytkownika
$stmt = $conn->prepare("SELECT * FROM notes WHERE user_id = ? ORDER BY modified_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Home</title>
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <a href="logout.php">Logout</a>

        <h3>Your Notes:</h3>
        <ul>
            <?php
            while ($row = $result->fetch_assoc()) {
                echo "<li>" . htmlspecialchars($row['topic']) . " - {$row['modified_at']} 
                      <a href='view_note.php?id={$row['id']}'>View</a>
                      <a href='edit_note.php?id={$row['id']}'>Edit</a> 
                      <a href='delete_note.php?id={$row['id']}'>Delete</a></li>";
            }
            ?>
        </ul>

        <a href="add_note.php">Add New Note</a>
        <a href="change_password.php">Change Password</a>
    </div>
</body>
</html>
