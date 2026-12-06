<?php
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Nieprawidłowy token bezpieczeństwa.");
    }
    $noteId = (int)$_POST['id'];
    $userId = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $noteId, $userId);
    $stmt->execute();
}

header("Location: home.php");
exit();
?>
