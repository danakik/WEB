<?php
session_start();

if (isset($_POST['login'])) {
    if ($_POST['login'] == "admin" && $_POST['pass'] == "123") {
        $_SESSION['user'] = $_POST['login'];
    }
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: session.php");
    exit;
}

if (isset($_SESSION['user'])) {
    echo "You are logged in as " . $_SESSION['user'];
    echo '<form method="post"><button name="logout">Выход</button></form>';
} else {
?>
<form method="post">
    Login: <input name="login"><br>
    Password: <input name="pass" type="password"><br>
    <button type="submit">Login</button>
</form>
<?php } ?>