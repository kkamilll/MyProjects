<?php
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$userId = (int)$_SESSION['user_id'];
$csrf = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');

// Pobierz notatki użytkownika
$stmt = $conn->prepare("SELECT * FROM notes WHERE user_id = ? ORDER BY modified_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Moje notatki</title>
</head>
<body>
    <div class="container">
        <h2>Witaj, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <form action="logout.php" method="post" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <button type="submit" class="btn-link">Wyloguj się</button>
        </form>

        <h3>Twoje notatki:</h3>
        <ul>
            <?php
            while ($row = $result->fetch_assoc()) {
                $noteId = (int)$row['id'];
                $topic = htmlspecialchars($row['topic'], ENT_QUOTES, 'UTF-8');
                $modifiedAt = htmlspecialchars($row['modified_at'], ENT_QUOTES, 'UTF-8');
                echo "<li>{$topic} - {$modifiedAt} 
                      <a href='view_note.php?id={$noteId}'>Podgląd</a>
                      <a href='edit_note.php?id={$noteId}'>Edytuj</a>
                      <form action='delete_note.php' method='post' class='inline-form' onsubmit=\"return confirm('Czy na pewno usunąć tę notatkę?');\">
                        <input type='hidden' name='csrf_token' value='{$csrf}'>
                        <input type='hidden' name='id' value='{$noteId}'>
                        <button type='submit' class='btn-delete'>Usuń</button>
                      </form></li>";
            }
            ?>
        </ul>

        <a href="add_note.php">Dodaj nową notatkę</a>
        <a href="change_password.php">Zmień hasło</a>
    </div>
</body>
</html>
