<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['recruiter_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Candidate ID not provided.";
    exit();
}

$candidate_id = intval($_GET['id']);

$candidate_sql = "SELECT * FROM candidates WHERE candidate_id = ?";
$candidate_stmt = $conn->prepare($candidate_sql);
$candidate_stmt->bind_param("i", $candidate_id);
$candidate_stmt->execute();
$candidate_result = $candidate_stmt->get_result();
$candidate = $candidate_result->fetch_assoc();
$candidate_stmt->close();

$resume_sql = "SELECT * FROM resume_details WHERE candidate_id = ?";
$resume_stmt = $conn->prepare($resume_sql);
$resume_stmt->bind_param("i", $candidate_id);
$resume_stmt->execute();
$resume_result = $resume_stmt->get_result();
$resume = $resume_result->fetch_assoc();
$resume_stmt->close();

$result_sql = "SELECT * FROM test_results WHERE candidate_id = ? ORDER BY created_at DESC LIMIT 1";
$result_stmt = $conn->prepare($result_sql);
$result_stmt->bind_param("i", $candidate_id);
$result_stmt->execute();
$result_data = $result_stmt->get_result();
$test_result = $result_data->fetch_assoc();
$result_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="page">
    <div class="container">

        <div class="navbar">
            <a href="dashboard.php" class="brand">
                <div class="brand-logo">RV</div>
                Resume Verifier
            </a>

            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="candidates.php" class="active">Candidates</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="topbar">
            <div class="topbar-title">
                <h2>Candidate Profile</h2>
                <p>Detailed candidate profile and latest test result.</p>
            </div>
            <a href="candidates.php" class="btn btn-secondary">Back to List</a>
        </div>

        <?php if ($candidate): ?>
            <div class="detail-grid">
                <div class="detail-block">
                    <h4>Basic Details</h4>
                    <p><strong>Name:</strong> <?php echo $candidate['full_name']; ?></p>
                    <p><strong>Email:</strong> <?php echo $candidate['email']; ?></p>
                </div>

                <?php if ($resume): ?>
                    <div class="detail-block">
                        <h4>Education</h4>
                        <p><?php echo $resume['education']; ?></p>
                    </div>

                    <div class="detail-block">
                        <h4>Skills</h4>
                        <p><?php echo $resume['skills']; ?></p>
                    </div>

                    <div class="detail-block">
                        <h4>Certificates</h4>
                        <p><?php echo $resume['certificates']; ?></p>
                    </div>

                    <div class="detail-block">
                        <h4>Projects</h4>
                        <p><?php echo $resume['projects']; ?></p>
                    </div>

                    <div class="detail-block">
                        <h4>Experience</h4>
                        <p><?php echo $resume['experience']; ?></p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No resume details found.</div>
                <?php endif; ?>

                <?php if ($test_result): ?>
                    <div class="result-card">
                        <h3>Latest Test Result</h3>

                        <div class="result-row">
                            <div class="result-label">Total Questions</div>
                            <div class="result-value"><?php echo $test_result['total_questions']; ?></div>
                        </div>

                        <div class="result-row">
                            <div class="result-label">Correct Answers</div>
                            <div class="result-value"><?php echo $test_result['correct_answers']; ?></div>
                        </div>

                        <div class="result-row">
                            <div class="result-label">Score</div>
                            <div class="result-value"><?php echo $test_result['score']; ?>%</div>
                        </div>

                        <div class="result-row">
                            <div class="result-label">Status</div>
                            <div class="result-value"><?php echo $test_result['status']; ?></div>
                        </div>

                        <div class="result-row">
                            <div class="result-label">Test Date</div>
                            <div class="result-value"><?php echo $test_result['created_at']; ?></div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No test result found.</div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-error">Candidate not found.</div>
        <?php endif; ?>

    </div>
</div>
</body>
</html>