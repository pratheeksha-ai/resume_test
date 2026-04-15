<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['candidate_id'])) {
    header("Location: login.php");
    exit();
}

$candidate_id = $_SESSION['candidate_id'];

$sql = "SELECT * FROM resume_details WHERE candidate_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $candidate_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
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
                <a href="profile.php" class="active">Profile</a>
                <a href="result.php">Results</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="topbar">
            <div class="topbar-title">
                <h2>My Resume Profile</h2>
                <p>Review the information you have submitted to the system.</p>
            </div>
            <a href="resume_details.php" class="btn btn-primary">Edit Profile</a>
        </div>

        <?php if ($data): ?>
            <div class="detail-grid">
                <div class="detail-block">
                    <h4>Education</h4>
                    <p><?php echo $data['education']; ?></p>
                </div>

                <div class="detail-block">
                    <h4>Skills</h4>
                    <p><?php echo $data['skills']; ?></p>
                </div>

                <div class="detail-block">
                    <h4>Certificates</h4>
                    <p><?php echo $data['certificates']; ?></p>
                </div>

                <div class="detail-block">
                    <h4>Projects</h4>
                    <p><?php echo $data['projects']; ?></p>
                </div>

                <div class="detail-block">
                    <h4>Experience</h4>
                    <p><?php echo $data['experience']; ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No resume details found. Please add details first.</div>
        <?php endif; ?>

    </div>
</div>
</body>
</html>