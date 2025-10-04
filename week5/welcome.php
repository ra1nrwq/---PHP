<?php
$user = $_GET['user'] ?? '';
$user = htmlspecialchars($user, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добро пожаловать</title>
</head>
<body>
    <h2>Добро пожаловать, <?php echo $user; ?>!</h2>
    <p><a href="index.html">Выйти</a></p>
</body>
</html>
