<?php
if (isset($_POST['name'])) {
    setcookie("username", $_POST['name'], time() + (7 * 24 * 60 * 60));
}

if (isset($_POST['delete'])) {
    setcookie("username", "", time() - 3600);
}

if (isset($_COOKIE['username'])) {
    echo "Hi, " . $_COOKIE['username'];
}
?>

<form method="post">
    <input type="text" name="name">
    <button type="submit">save</button>
</form>

<form method="post">
    <button name="delete">Delete cookie</button>
</form>