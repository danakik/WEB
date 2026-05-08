<?php
require_once "db.php";


if (!empty($_POST['username']) && !empty($_POST['email']) && !empty($_POST['password'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];

    $password = md5($_POST['password']);


    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        echo "Реєстрація успішна!";
    } else {
        echo "Помилка: користувач вже існує або інша проблема";
    }

    $stmt->close();
} else {
    echo "Заповніть всі поля";
}
?>