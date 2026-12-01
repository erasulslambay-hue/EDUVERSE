
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];
$resultId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$resultId || $resultId < 1) {
    exit("Некорректный номер сертификата.");
}

$stmt = $pdo->prepare(
    "SELECT course_name, score, total_questions, percentage, created_at
     FROM quiz_results
     WHERE id = ? AND user_id = ?
     LIMIT 1"
);

$stmt->execute([$resultId, $userId]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    http_response_code(404);
    exit("Результат не найден.");
}

if ((float)$result["percentage"] < 80) {
    exit("Для получения сертификата необходимо набрать минимум 80%.");
}

$userName = $_SESSION["user_name"] ?? "Студент";
$courseName = $result["course_name"];
$percentage = round((float)$result["percentage"]);
$certificateNumber = "EV-" . str_pad($resultId, 5, "0", STR_PAD_LEFT);

$date = date(
    "d.m.Y",
    strtotime($result["created_at"])
);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Сертификат EDUVERSE</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    min-height: 100vh;
    background: #080d20;
    font-family: Georgia, serif;
    color: #1e1b4b;
}

.actions {
    text-align: center;
    margin-bottom: 25px;
}

.actions a,
.actions button {
    display: inline-block;
    padding: 12px 20px;
    margin: 5px;
    border: none;
    border-radius: 9px;
    background: #6d28d9;
    color: white;
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
}

.certificate {
    max-width: 950px;
    min-height: 650px;
    margin: auto;
    padding: 15px;
    background: #f8f7ff;
    border: 8px double #6d28d9;
    box-shadow: 0 15px 50px rgba(0,0,0,0.35);
}

.inner {
    min-height: 610px;
    border: 1px solid #c4b5fd;
    padding: 55px 35px;
    text-align: center;
    position: relative;
}

.logo {
    color: #6d28d9;
    font-family: Arial, sans-serif;
    font-size: 28px;
    font-weight: bold;
    letter-spacing: 4px;
}

.line {
    width: 110px;
    height: 3px;
    background: #a78bfa;
    margin: 20px auto;
}

.subtitle {
    font-family: Arial, sans-serif;
    font-size: 13px;
    color: #64748b;
    letter-spacing: 4px;
    margin-top: 35px;
}

h1 {
    font-size: 43px;
    color: #312e81;
    margin: 15px 0 25px;
}

.description {
    font-size: 17px;
    color: #475569;
    line-height: 1.8;
}

.student {
    font-size: 34px;
    color: #6d28d9;
    font-weight: bold;
    margin: 20px 0;
    overflow-wrap: anywhere;
}

.course {
    font-size: 25px;
    color: #312e81;
    font-weight: bold;
    margin: 20px 0;
}

.achievement {
    font-family: Arial, sans-serif;
    color: #475569;
    font-size: 15px;
    margin-top: 25px;
}

.achievement strong {
    color: #6d28d9;
    font-size: 21px;
}

.bottom {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-top: 65px;
    font-family: Arial, sans-serif;
}

.bottom div {
    text-align: center;
    font-size: 13px;
    color: #475569;
}

.signature {
    border-top: 1px solid #6d28d9;
    padding-top: 10px;
    min-width: 170px;
}

.number {
    font-size: 12px;
    color: #64748b;
    margin-top: 30px;
    font-family: Arial, sans-serif;
}

@media(max-width: 650px) {
    body {
        padding: 12px;
    }

    .inner {
        padding: 35px 15px;
    }

    h1 {
        font-size: 32px;
    }

    .student {
        font-size: 25px;
    }

    .course {
        font-size: 20px;
    }

    .bottom {
        flex-direction: column;
        align-items: center;
        margin-top: 40px;
    }
}

@media print {
    @page {
        size: landscape;
        margin: 8mm;
    }

    body {
        background: white;
        padding: 0;
    }

    .actions {
        display: none;
    }

    .certificate {
        box-shadow: none;
        max-width: none;
        width: 100%;
    }

    .inner {
        min-height: 610px;
    }
}
</style>
</head>

<body>

<div class="actions">
    <a href="profile.php">← В личный кабинет</a>
    <button onclick="window.print()">🖨 Распечатать / PDF</button>
</div>

<div class="certificate">

    <div class="inner">

        <div class="logo">EDUVERSE</div>

        <div class="line"></div>

        <div class="subtitle">SMART LEARNING PLATFORM</div>

        <h1>СЕРТИФИКАТ</h1>

        <div class="description">
            Настоящий сертификат подтверждает, что
        </div>

        <div class="student">
            <?= htmlspecialchars($userName, ENT_QUOTES, "UTF-8") ?>
        </div>

        <div class="description">
            успешно завершил(а) проверочный тест по направлению
        </div>

        <div class="course">
            <?= htmlspecialchars($courseName, ENT_QUOTES, "UTF-8") ?>
        </div>

        <div class="achievement">
            Результат тестирования:
            <br>
            <strong><?= $percentage ?>%</strong>
            <br>
            <?= (int)$result["score"] ?>
            из
            <?= (int)$result["total_questions"] ?>
            правильных ответов
        </div>

        <div class="bottom">

            <div>
                <div class="signature">
                    <?= htmlspecialchars($date, ENT_QUOTES, "UTF-8") ?>
                </div>
                <p>Дата выдачи</p>
            </div>

            <div>
                <div class="signature">
                    EDUVERSE
                </div>
                <p>Smart Learning Platform</p>
            </div>

        </div>

        <div class="number">
            Сертификат № <?= htmlspecialchars($certificateNumber) ?>
        </div>

    </div>

</div>

</body>
</html>
