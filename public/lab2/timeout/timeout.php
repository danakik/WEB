<?php
session_start();

$timeout = 300;

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        echo "Session end";
        exit;
    }
}

$_SESSION['last_activity'] = time();

echo "Session live";
?>