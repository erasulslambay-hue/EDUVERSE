
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];
$userName = $_SESSION["user_name"] ?? "Студент";

$stmt = $pdo->prepare(
    "SELECT id, course_name, score, total_questions, percentage, created_at
     FROM quiz_results
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$userId]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalTests = count($results);
$average = 0;
$bestResult = 0;
$totalCorrect = 0;
$certificates = 0;

if ($totalTests > 0) {
    $sum = 0;

    foreach ($results as $result) {
        $sum += (float)$result["percentage"];
        $bestResult = max($bestResult, (float)$result["percentage"]);
        $totalCorrect += (int)$result["score"];

        if ((float)$result["percentage"] >= 80) {
            $certificates++;
        }
    }

    $average = round($sum / $totalTests);
}

$firstLetter = mb_strtoupper(mb_substr($userName, 0, 1, "UTF-8"), "UTF-8");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Личный кабинет | EDUVERSE</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #080d20;
    color: #ffffff;
    padding: 25px;
}

.container {
    max-width: 1050px;
    margin: auto;
}

/* HEADER */

.profile-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 30px;
}

.logo {
    font-size: 25px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #ffffff;
}

.logo span {
    color: #a78bfa;
}

.header-label {
    color: #a5b4d4;
    font-size: 12px;
    letter-spacing: 2px;
}

/* WELCOME */

.welcome {
    position: relative;
    overflow: hidden;
    padding: 38px;
    border-radius: 24px;
    background: linear-gradient(120deg, #312e81, #6d28d9, #9333ea);
    margin-bottom: 25px;
}

.welcome::after {
    content: "✦";
    position: absolute;
    right: 50px;
    top: 5px;
    font-size: 150px;
    color: rgba(255,255,255,0.08);
}

.welcome-content {
    position: relative;
    z-index: 1;
}

.welcome-label {
    display: inline-block;
    font-size: 11px;
    letter-spacing: 2px;
    color: #ddd6fe;
    margin-bottom: 15px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 18px;
}

.avatar {
    width: 65px;
    height: 65px;
    min-width: 65px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 27px;
    font-weight: bold;
}

.welcome h1 {
    font-size: 29px;
    margin-bottom: 9px;
}

.welcome p {
    color: #ddd6fe;
    font-size: 14px;
}

/* STATS */

.stats-title {
    margin: 30px 0 17px;
    font-size: 20px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 28px;
}

.stat-card {
    background: #151e38;
    border: 1px solid #283657;
    padding: 23px;
    border-radius: 18px;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-4px);
    border-color: #8b5cf6;
}

.stat-icon {
    font-size: 23px;
    margin-bottom: 17px;
}

.stat-card p {
    color: #a5b4d4;
    font-size: 13px;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 30px;
    color: #a78bfa;
}

/* ACHIEVEMENTS */

.achievement {
    background: linear-gradient(110deg, #171d3c, #252052);
    border: 1px solid #493a80;
    padding: 25px;
    border-radius: 20px;
    margin-bottom: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.achievement h3 {
    font-size: 19px;
    margin-bottom: 8px;
}

.achievement p {
    color: #a5b4d4;
    font-size: 13px;
    line-height: 1.5;
}

.achievement-icon {
    font-size: 42px;
}

/* HISTORY */

.history {
    background: #151e38;
    border: 1px solid #283657;
    padding: 28px;
    border-radius: 20px;
}

.history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.history-header h2 {
    font-size: 21px;
}

.history-count {
    color: #a78bfa;
    font-size: 12px;
}

.result {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 22px 0;
    border-bottom: 1px solid #283657;
}

.result:last-child {
    border-bottom: none;
}

.course-name {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 9px;
}

.date {
    color: #94a3b8;
    font-size: 12px;
}

.score {
    text-align: right;
    min-width: 115px;
}

.percent {
    color: #a78bfa;
    font-weight: bold;
    font-size: 23px;
    margin-bottom: 6px;
}

.correct {
    color: #a5b4d4;
    font-size: 12px;
}

.result-progress {
    width: 170px;
    max-width: 100%;
    height: 5px;
    background: #283657;
    border-radius: 10px;
    margin-top: 12px;
    overflow: hidden;
}

.result-progress div {
    height: 100%;
    background: linear-gradient(90deg, #7c3aed, #c084fc);
    border-radius: 10px;
}

.certificate-btn {
    display: inline-block;
    margin-top: 13px;
    padding: 10px 14px;
    background: #6d28d9;
    color: white;
    text-decoration: none;
    border-radius: 9px;
    font-size: 12px;
    transition: 0.2s;
}

.certificate-btn:hover {
    background: #8b5cf6;
}

.not-qualified {
    color: #94a3b8;
    font-size: 12px;
    margin-top: 12px;
}

.empty {
    padding: 25px 0;
    color: #a5b4d4;
    line-height: 1.7;
}

/* FOOTER */

.profile-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 25px;
    padding: 20px 0;
    color: #64748b;
    font-size: 12px;
}

.logout {
    color: #fca5a5;
    text-decoration: none;
}

.logout:hover {
    color: #ffffff;
}

/* RESPONSIVE */

@media(max-width: 800px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 550px) {
    body {
        padding: 15px;
    }

    .welcome {
        padding: 25px 20px;
    }

    .welcome h1 {
        font-size: 22px;
    }

    .avatar {
        width: 52px;
        height: 52px;
        min-width: 52px;
    }

    .stats-grid {
        gap: 10px;
    }

    .stat-card {
        padding: 17px;
    }

    .stat-card h2 {
        font-size: 25px;
    }

    .history {
        padding: 18px;
    }

    .result {
        align-items: flex-start;
        flex-direction: column;
    }

    .score {
        text-align: left;
    }

    .achievement {
        padding: 20px;
    }

    .header-label {
        display: none;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="profile-header">
        <div class="logo">EDUVERSE<span>.</span></div>
        <div class="header-label">PERSONAL STUDENT SPACE</div>
    </div>

    <!-- WELCOME -->
    <div class="welcome">
        <div class="welcome-content">

            <span class="welcome-label">WELCOME TO YOUR DASHBOARD</span>

            <div class="user-info">
                <div class="avatar">
                    <?= htmlspecialchars($firstLetter, ENT_QUOTES, "UTF-8") ?>
                </div>

                <div>
                    <h1>
                        Привет, <?= htmlspecialchars($userName, ENT_QUOTES, "UTF-8") ?>!
                    </h1>

                    <p>
                        Добро пожаловать в твой личный кабинет EDUVERSE.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- STATISTICS -->
    <h2 class="stats-title">Твоя статистика</h2>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <p>Пройдено тестов</p>
            <h2><?= $totalTests ?></h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <p>Средний результат</p>
            <h2><?= $average ?>%</h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🏆</div>
            <p>Лучший результат</p>
            <h2><?= $bestResult ?>%</h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🎓</div>
            <p>Доступно сертификатов</p>
            <h2><?= $certificates ?></h2>
        </div>

    </div>

    <!-- ACHIEVEMENTS -->
    <div class="achievement">
        <div>
            <h3>✦ Твои достижения</h3>
            <p>
                Всего правильных ответов: <?= $totalCorrect ?>.
                Продолжай учиться и открывай новые возможности!
            </p>
        </div>

        <div class="achievement-icon">🚀</div>
    </div>

    <!-- HISTORY -->
    <div class="history">

        <div class="history-header">
            <h2>История тестов</h2>
            <span class="history-count">
                <?= $totalTests ?> РЕЗУЛЬТАТОВ
            </span>
        </div>

        <?php if ($totalTests > 0): ?>

            <?php foreach ($results as $result): ?>

                <div class="result">

                    <div class="result-info">

                        <div class="course-name">
                            <?= htmlspecialchars($result["course_name"], ENT_QUOTES, "UTF-8") ?>
                        </div>

                        <div class="date">
                            <?= htmlspecialchars($result["created_at"], ENT_QUOTES, "UTF-8") ?>
                        </div>

                        <div class="result-progress">
                            <div style="width: <?= max(0, min(100, (float)$result["percentage"])) ?>%"></div>
                        </div>

                        <?php if ((float)$result["percentage"] >= 80): ?>

                            <a class="certificate-btn"
                               href="certificate.php?id=<?= (int)$result["id"] ?>"
                               target="_blank">
                                🏆 Получить сертификат
                            </a>

                        <?php else: ?>

                            <div class="not-qualified">
                                Для сертификата нужно набрать 80% или больше.
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="score">

                        <div class="percent">
                            <?= htmlspecialchars((string)$result["percentage"], ENT_QUOTES, "UTF-8") ?>%
                        </div>

                        <div class="correct">
                            <?= (int)$result["score"] ?>
                            из
                            <?= (int)$result["total_questions"] ?>
                            правильных
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty">
                Пока результатов нет. Пройди тест на EDUVERSE,
                и здесь автоматически появится твоя история обучения!
            </p>

        <?php endif; ?>

    </div>

    <!-- FOOTER -->
    <div class="profile-footer">
        <span>© 2026 EDUVERSE — SMART LEARNING</span>

        <a class="logout" href="logout.php">
            Выйти из аккаунта →
        </a>
    </div>

</div>

</body>
</html>
