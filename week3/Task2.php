<?php
echo "<h2>Задание 2: Проверка пароля</h2>";

function validatePassword($password) {
    $isValid = true;
    echo "Проверка пароля:<br>";

    // Длина
    if (mb_strlen($password) >= 8) {
        echo "Длина пароля: достаточная.<br>";
    } else {
        echo "Длина пароля: менее 8 символов.<br>";
        $isValid = false;
    }

    // Заглавные буквы
    if (preg_match('/[A-ZА-Я]/u', $password)) {
        echo "Заглавные буквы: присутствуют.<br>";
    } else {
        echo "Заглавные буквы: отсутствуют.<br>";
        $isValid = false;
    }

    // Строчные буквы
    if (preg_match('/[a-zа-я]/u', $password)) {
        echo "Строчные буквы: присутствуют.<br>";
    } else {
        echo "Строчные буквы: отсутствуют.<br>";
        $isValid = false;
    }

    // Цифры
    if (preg_match('/\d/u', $password)) {
        echo "Цифры: присутствуют.<br>";
    } else {
        echo "Цифры: отсутствуют.<br>";
        $isValid = false;
    }

    echo "Результат проверки: " . ($isValid ? "Пароль надёжен" : "Пароль не соответствует требованиям") . "<br>";
    return $isValid;
}

// Пример использования
$password = "WeakPass1";
$isValid = validatePassword($password);

echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
