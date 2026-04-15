<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['candidate_id'])) {
    header("Location: login.php");
    exit();
}

$candidate_id = $_SESSION['candidate_id'];
$message = "";
$message_type = "";

/* Apply for job */
if (isset($_GET['apply_id'])) {
    $job_id = intval($_GET['apply_id']);

    $check_sql = "SELECT * FROM job_applications WHERE job_id = ? AND candidate_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $job_id, $candidate_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows == 0) {
        $insert_sql = "INSERT INTO job_applications (job_id, candidate_id) VALUES (?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ii", $job_id, $candidate_id);

        if ($insert_stmt->execute()) {
            $message = "Applied successfully!";
            $message_type = "alert-success";
        } else {
            $message = "Error applying for job.";
            $message_type = "alert-error";
        }

        $insert_stmt->close();
    } else {
        $message = "You have already applied for this job.";
        $message_type = "alert-warning";
    }

    $check_stmt->close();
}

$sql = "SELECT j.*, r.recruiter_name, r.company_name
        FROM jobs j
        JOIN recruiters r ON j.recruiter_id = r.recruiter_id
        ORDER BY j.created_at DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Jobs</title>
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
                <a href="jobs.php" class="active">Jobs</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="topbar">
            <div class="topbar-title">
                <h2>Available Jobs</h2>
                <p>Browse jobs and apply to the ones that match your profile.</p>
            </div>
        </div>

        <?php if ($message != "") { ?>
            <div class="alert <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <div class="grid auto-grid">
            <?php if ($result->num_rows > 0) { ?>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="dashboard-card">
                        <div class="card-icon">💼</div>
                        <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
                        <p><strong>Company:</strong> <?php echo htmlspecialchars($row['company_name']); ?></p>
                        <p><strong>Recruiter:</strong> <?php echo htmlspecialchars($row['recruiter_name']); ?></p>
                        <p><strong>Description:</strong> <?php echo htmlspecialchars($row['description']); ?></p>
                        <p><strong>Skills:</strong> <?php echo htmlspecialchars($row['required_skills']); ?></p>
                        <p><strong>Certificates:</strong> <?php echo htmlspecialchars($row['required_certificates']); ?></p>
                        <p><strong>Education:</strong> <?php echo htmlspecialchars($row['required_education']); ?></p>
                        <p><strong>Experience:</strong> <?php echo htmlspecialchars($row['required_experience']); ?></p>
                        <p><strong>Minimum Score:</strong> <?php echo htmlspecialchars($row['min_score']); ?></p>

                        <div style="margin-top: 16px;">
                            <a href="jobs.php?apply_id=<?php echo $row['job_id']; ?>" class="btn btn-primary btn-block">Apply</a>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="alert alert-info">No jobs available right now.</div>
            <?php } ?>
        </div>

    </div>
</div>
</body>
</html>