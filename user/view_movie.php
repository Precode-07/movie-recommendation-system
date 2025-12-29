<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['genre'])) {
    $_SESSION['last_genre'] = $_GET['genre'];
}

// Redirect to recommendations page
header("Location: recommendations.php");
exit();
?>
