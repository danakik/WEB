<?php

$host = "mysql";
$user = "started-user";
$pass = "started-password";
$db = "started";

$conn = new mysqli($host, $user, $pass, $db);

if (!$conn) {
    die("Помилка підключення: " . $conn->connect_error);
}
?>