<?php
echo "<h2>Задание 5: Валидация email</h2>";

$emails = "user123@example.com, ab@x.y, user@domain, @domain.com, user@.com";

// Разделяем строки
$emailList = explode(", ", $emails);

$validCount = 0;
$invalids = [];

foreach ($emailList as $email) {
    $valid = true;
    $reason = "";

    if (substr_count($email, '@') != 1) {
        $valid = false;
        $reason = "Нет или более одного символа @";
    } else {
        [$login,$domain] = explode("@", $email);
        if (strlen($login) < 3) { $valid=false; $reason="Имя пользователя слишком короткое"; }
        elseif (strlen($domain) < 5) { $valid=false; $reason="Домен слишком короткий"; }
        elseif (strpos($domain, ".") === false) { $valid=false; $reason="Домен не содержит точку"; }
        elseif (substr($email,0,1)=='.' || substr($email,-1)=='.') { $valid=false; $reason="Email начинается или заканчивается точкой"; }
    }

    if ($valid) $validCount++;
    else $invalids[$email]=$reason;
}

echo "Общий анализ:<br>";
echo "Всего email-адресов: ".count($emailList)."<br>";
echo "Валидных: $validCount<br>";
echo "Невалидных: ".count($invalids)."<br>";
if ($invalids) {
    echo "<br>Список невалидных email-адресов:<br>";
    foreach ($invalids as $e=>$r) {
        echo "$e - $r<br>";
    }
}

echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
