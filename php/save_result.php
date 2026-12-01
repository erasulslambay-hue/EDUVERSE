
<?php
session_start();
require_once "db.php";

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Сначала войдите в аккаунт"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$score = filter_var($data["score"] ?? null, FILTER_VALIDATE_INT);
$total = filter_var($data["total"] ?? null, FILTER_VALIDATE_INT);
$course = trim($data["course"] ?? "");

$allowedCourses = [
    "Web Development",
    "Artificial Intelligence",
    "UI/UX Design",
    "Database & SQL"
];

if (
    $score === false ||
    $total === false ||
    $total < 1 ||
    $score < 0 ||
    $score > $total ||
    !in_array($course, $allowedCourses, true)
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Некорректные данные"
    ]);
    exit;
}

$percentage = round(($score / $total) * 100, 2);

$stmt = $pdo->prepare(
    "INSERT INTO quiz_results
    (user_id, course_name, score, total_questions, percentage)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->execute([
    $_SESSION["user_id"],
    $course,
    $score,
    $total,
    $percentage
]);

echo json_encode([
    "success" => true,
    "percentage" => $percentage,
    "course" => $course
]);
