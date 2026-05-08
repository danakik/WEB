<?php
session_start();
require_once "db.php";

if (!empty($_POST['username']) && !empty($_POST['password'])) {

    $username = $_POST['username'];
    $password = md5($_POST['password']); 


    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        if ($password === $user['password']) {

            $_SESSION['user'] = $user['username'];

            header("Location: welcome.php");
            exit;

        } else {
            echo "Невірний пароль";
        }

    } else {
        echo "Користувача не знайдено";
    }

    $stmt->close();

} else {
    echo "Заповніть всі поля";
}
?>