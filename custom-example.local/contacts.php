<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Контакты</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <a href="index.php">Главная</a> |
    <a href="about.php">О нас</a> |
    <a href="contacts.php">Контакты</a>
  </nav>
  <h1>Контакты</h1>
  <p>Напишите нам сообщение:</p>

  <form method="post" action="contacts.php">
    <label>Имя:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Сообщение:</label><br>
    <textarea name="message" rows="5" required></textarea><br><br>

    <button type="submit">Отправить</button>
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
      $name = htmlspecialchars($_POST["name"]);
      $email = htmlspecialchars($_POST["email"]);
      $message = htmlspecialchars($_POST["message"]);

      $to = "admin@example.com"; // ← сюда впиши свою почту
      $subject = "Новое сообщение с сайта";
      $body = "Имя: $name\nEmail: $email\nСообщение:\n$message";
      $headers = "From: $email";

      if (mail($to, $subject, $body, $headers)) {
          echo "<p style='color:green;'><b>Сообщение успешно отправлено!</b></p>";
      } else {
          echo "<p style='color:red;'><b>Ошибка при отправке сообщения.</b></p>";
      }
  }
  ?>
</body>
</html>
