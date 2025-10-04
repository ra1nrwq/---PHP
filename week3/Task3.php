<?php
echo "<h2>Задание 3: Анализ логов на email</h2>";

function analyzeLogForEmails($logText) {
    preg_match_all('/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/u', $logText, $matches);
    $emails = $matches[0];

    echo "Найденные email-адреса:<br>";
    echo "------------------------<br>";
    foreach ($emails as $i => $email) {
        echo ($i+1) . ". $email<br>";
    }
    echo "------------------------<br>";

    return count($emails);
}

// Пример логов
$logText = <<<LOG
[2023-11-15 09:23:45] ERROR: Login failed for user john.doe@example.com
[2023-11-15 09:24:12] SUCCESS: User admin@company.org logged in successfully
[2023-11-15 09:25:33] WARNING: Password reset requested for alice.smith@gmail.com
[2023-11-15 09:26:47] INFO: New registration from bob.johnson@mail.ru
[2023-11-15 09:27:19] ERROR: Invalid credentials for support@mycompany.com
[2023-11-15 09:28:05] DEBUG: Session started for user123@yahoo.com
LOG;

$count = analyzeLogForEmails($logText);
echo "<br>Количество найденных email-адресов: $count<br>";

echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
