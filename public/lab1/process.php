<?php
if (!empty($_POST['name']) && !empty($_POST['surname'])) {
    $name = $_POST['name'];
    $surname = $_POST['surname'];

    echo "Hi, $name $surname!";
} else {
    echo "Erorr";
}
?>