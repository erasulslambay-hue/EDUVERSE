
<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT id, name, email, password_hash
         FROM users
         WHERE email = ?"
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $message = "Пользователь с таким email не найден.";
    } elseif (!password_verify($password, $user["password_hash"])) {
        $message = "Email найден, но пароль не совпадает.";
    } else {
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];

        header("Location: profile.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход | EDUVERSE</title>
</head>
<body>

<h1>Вход в EDUVERSE</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <input type="email" name="email"
           placeholder="Email" required>

    <input type="password" name="password"
           placeholder="Пароль" required>

    <button type="submit">Войти</button>
</form>

<a href="register.php">Регистрация</a>

</body>
</html>
