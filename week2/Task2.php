<?php
echo "<h2>Задание 2: Кодировка символов</h2>";

$ch = 'A';
$code = ord($ch);

echo "Код символа 'A': $code<br>";
echo "Символ с кодом (65 + 5): " . chr($code + 5) . "<br>";
echo "Символ с кодом (97 - 2): " . chr(ord('a') - 2) . "<br>";

echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
