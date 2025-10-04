<?php
echo "<h2>Задание 3: Арифметическая прогрессия</h2>";

$a1 = 3;
$d = 4;
$n = 15;
$sum = 0;
$evenCount = 0;

echo "Последовательность: ";
for ($i = 0; $i < $n; $i++) {
    $term = $a1 + $i * $d;
    echo $term . " ";
    $sum += $term;
    if ($term % 2 == 0) $evenCount++;
}

echo "<br>Сумма элементов: $sum<br>";
echo "Количество четных элементов: $evenCount<br>";
echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
