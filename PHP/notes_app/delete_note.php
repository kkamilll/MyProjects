<?php
session_start();
include 'db_connection.php';

if (isset($_GET['id'])) {
    $noteId = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM notes WHERE id=?");
    $stmt->bind_param("i", $noteId);
    $stmt->execute();
}

header("Location: home.php");
?>
