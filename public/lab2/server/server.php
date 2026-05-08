<?php
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.html");
    exit;
}

echo "IP: " . $_SERVER['REMOTE_ADDR'] . "<br>";
echo "Browser: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
echo "Script: " . $_SERVER['PHP_SELF'] . "<br>";
echo "Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "Path: " . $_SERVER['SCRIPT_FILENAME'] . "<br>";
?>