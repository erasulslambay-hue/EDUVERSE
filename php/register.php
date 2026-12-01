
<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = "Проверь имя, email и пароль (минимум 8 символов).";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hash]);

            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["user_name"] = $name;

            header("Location: login.php");
            exit;

        } catch (PDOException $e) {
            $message = "Этот email уже зарегистрирован или произошла ошибка.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | EDUVERSE</title>
</head>
<body>

<h1>Регистрация EDUVERSE</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <input type="text" name="name" placeholder="Ваше имя" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password"
           placeholder="Пароль (минимум 8 символов)"
           minlength="8" required>

    <button type="submit">Зарегистрироваться</button>
</form>

<p>Уже есть аккаунт? <a href="login.php">Войти</a></p>

</body>
</html>
