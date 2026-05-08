<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

echo "Ласкаво просимо, " . $_SESSION['user'] . "!<br>";
echo '<a href="logout.php">Вийти</a>';
?>