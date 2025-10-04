<?php

$correctLogin = "admin";
$correctPassword = "Admin@123";


$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

$errors = [];

if (empty($login) || empty($password)) {
    $errors[] = "Заполните все поля";
}

if (!preg_match("/^[a-zA-Z0-9_]+$/", $login)) {
    $errors[] = "Логин может содержать только буквы, цифры и символ '_'";
}

if (strlen($password) < 8) {
    $errors[] = "Пароль должен содержать не менее 8 символов";
}
if (!preg_match("/[A-Z]/", $password)) {
    $errors[] = "Пароль должен содержать хотя бы одну заглавную букву";
}
if (!preg_match("/\d/", $password)) {
    $errors[] = "Пароль должен содержать хотя бы одну цифру";
}
if (!preg_match("/[!@#$%^&*()\-_=+]/", $password)) {
    $errors[] = "Пароль должен содержать хотя бы один специальный символ (!@#$%^&*()-_=+)";
}

if (empty($errors)) {
    if ($login === $correctLogin && $password === $correctPassword) {
        header("Location: welcome.php?user=" . urlencode($login));
        exit;
    } else {
        $errors[] = "Неверный логин или пароль";
    }
}

if (!empty($errors)) {
    echo "<h3>Ошибки авторизации:</h3><ul>";
    foreach ($errors as $err) {
        echo "<li>$err</li>";
    }
    echo "</ul>";
    echo "<a href='index.html'>← Вернуться на форму</a>";
}
