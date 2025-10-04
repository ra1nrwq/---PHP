<?php
echo "<h2>Задание 1: Побитовые операции</h2>";

$a = 5;
$b = 6;

$andResult = $a & $b;
$orResult  = $a | $b;
$xorResult = $a ^ $b;

echo "a & b = $andResult<br>";
echo "a | b = $orResult<br>";
echo "a ^ b = $xorResult<br>";
echo "<p>Объяснение: 5 = 0101, 6 = 0110<br>";
echo "a & b = 0100 = 4<br>";
echo "a | b = 0111 = 7<br>";
echo "a ^ b = 0011 = 3</p>";

echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
