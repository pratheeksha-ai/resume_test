<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['candidate_id'])) {
    header("Location: login.php");
    exit();
}

$candidate_id = $_SESSION['candidate_id'];

$sql = "SELECT skills FROM resume_details WHERE candidate_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $candidate_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

$skills = $data['skills'] ?? "";
$skills_array = array_map('trim', explode(',', $skills));

$questions = [];

foreach ($skills_array as $skill) {
    $q_sql = "SELECT * FROM question_bank WHERE category_type = 'skill' AND category_name = ?";
    $q_stmt = $conn->prepare($q_sql);
    $q_stmt->bind_param("s", $skill);
    $q_stmt->execute();

    $q_result = $q_stmt->get_result();

    while ($row = $q_result->fetch_assoc()) {
        $questions[] = $row;
    }

    $q_stmt->close();
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto Test</title>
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
                <a href="auto_test.php" class="active">Assessment</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="topbar">
            <div class="topbar-title">
                <h2>Auto Generated Test</h2>
                <p>Questions are generated from your declared technical skills.</p>
            </div>
        </div>

        <form method="POST" action="submit_test.php">
            <?php if (count($questions) > 0) { ?>
                <?php $i = 1; foreach ($questions as $q) { ?>
                    <div class="question-card">
                        <div class="question-badge">Question <?php echo $i; ?></div>
                        <div class="question-text"><?php echo $q['question_text']; ?></div>

                        <div class="option-list">
                            <div class="option-item">
                                <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="<?php echo $q['option1']; ?>"> <?php echo $q['option1']; ?></label>
                            </div>
                            <div class="option-item">
                                <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="<?php echo $q['option2']; ?>"> <?php echo $q['option2']; ?></label>
                            </div>
                            <div class="option-item">
                                <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="<?php echo $q['option3']; ?>"> <?php echo $q['option3']; ?></label>
                            </div>
                            <div class="option-item">
                                <label><input type="radio" name="q<?php echo $q['question_id']; ?>" value="<?php echo $q['option4']; ?>"> <?php echo $q['option4']; ?></label>
                            </div>
                        </div>

                        <input type="hidden" name="correct_<?php echo $q['question_id']; ?>" value="<?php echo $q['correct_answer']; ?>">
                    </div>
                <?php $i++; } ?>

            <div class="assessment-actions">
                <button type="submit" class="btn btn-primary btn-block">Submit Test</button>
            </div>
            <?php } else { ?>
                <div class="alert alert-info">No questions found. Please add matching questions in the admin panel.</div>
            <?php } ?>
        </form>

    </div>
</div>
</body>
</html>