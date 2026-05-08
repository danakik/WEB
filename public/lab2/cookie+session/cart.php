<?php
session_start();

if (isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add'])) {
    $_SESSION['cart'][] = $_POST['product'];
    setcookie("last_product", $_POST['product'], time() + 3600);
}

echo "Cart:<br>";
foreach ($_SESSION['cart'] as $item) {
    echo $item . "<br>";
}

if (isset($_COOKIE['last_product'])) {
    echo "<br>Last: " . $_COOKIE['last_product'];
}

?>

<form method="post">
    <input name="product">
    <button name="add">Add</button>
</form>
