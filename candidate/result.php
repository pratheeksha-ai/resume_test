<?php
session_start();

if (!isset($_SESSION['candidate_id'])) {
    header("Location: login.php");
    exit();
}

$total_questions = $_SESSION['total_questions'] ?? 0;
$correct_answers = $_SESSION['correct_answers'] ?? 0;
$score = $_SESSION['score'] ?? 0;
$status = $_SESSION['status'] ?? "";

$status_class = "";
if ($status == "Verified") {
    $status_class = "status-verified";
} elseif ($status == "Moderate") {
    $status_class = "status-moderate";
} else {
    $status_class = "status-not-verified";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Result</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="page">
    <div class="container-sm">

        <div class="navbar">
            <a href="dashboard.php" class="brand">
                <div class="brand-logo">RV</div>
                Resume Verifier
            </a>

            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="result.php" class="active">Result</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="result-card">
            <h2>Assessment Result</h2>
            <p>Your latest system-generated test summary is shown below.</p>

            <div class="result-row">
                <div class="result-label">Total Questions</div>
                <div class="result-value"><?php echo $total_questions; ?></div>
            </div>

            <div class="result-row">
                <div class="result-label">Correct Answers</div>
                <div class="result-value"><?php echo $correct_answers; ?></div>
            </div>

            <div class="result-row">
                <div class="result-label">Score</div>
                <div class="result-value"><?php echo $score; ?>%</div>
            </div>

            <div class="result-row">
                <div class="result-label">Status</div>
                <div class="result-value <?php echo $status_class; ?>"><?php echo $status; ?></div>
            </div>

            <div style="margin-top:20px;">
                <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
            </div>
        </div>

    </div>
</div>
</body>
</html>