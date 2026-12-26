<?php
require_once 'config/db_connection.php';
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
