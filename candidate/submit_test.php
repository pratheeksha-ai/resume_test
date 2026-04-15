<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['candidate_id'])) {
    header("Location: login.php");
    exit();
}

$candidate_id = $_SESSION['candidate_id'];
$total_questions = 0;
$correct_answers = 0;

foreach ($_POST as $key => $value) {
    if (strpos($key, 'q') === 0) {
        $question_id = substr($key, 1);
        $selected_answer = trim($value);
        $correct_key = "correct_" . $question_id;

        if (isset($_POST[$correct_key])) {
            $correct_answer = trim($_POST[$correct_key]);
            $total_questions++;

            if ($selected_answer == $correct_answer) {
                $correct_answers++;
            }
        }
    }
}

$score = 0;
if ($total_questions > 0) {
    $score = ($correct_answers / $total_questions) * 100;
}
$score = round($score, 2);

$status = "";
if ($score >= 75) {
    $status = "Verified";
} elseif ($score >= 50) {
    $status = "Moderate";
} else {
    $status = "Not Verified";
}

$_SESSION['total_questions'] = $total_questions;
$_SESSION['correct_answers'] = $correct_answers;
$_SESSION['score'] = $score;
$_SESSION['status'] = $status;

$sql = "INSERT INTO test_results (candidate_id, total_questions, correct_answers, score, status) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiids", $candidate_id, $total_questions, $correct_answers, $score, $status);

if (!$stmt->execute()) {
    die("Insert failed: " . $stmt->error);
}

$stmt->close();

header("Location: result.php");
exit();
?>