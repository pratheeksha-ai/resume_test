<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['recruiter_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";
$recruiter_id = $_SESSION['recruiter_id'];

if (isset($_POST['create_job'])) {
    $job_title = trim($_POST['job_title']);
    $description = trim($_POST['description']);
    $required_skills = trim($_POST['required_skills']);
    $required_certificates = trim($_POST['required_certificates']);
    $required_education = trim($_POST['required_education']);
    $required_experience = trim($_POST['required_experience']);
    $min_score = trim($_POST['min_score']);

    if ($job_title != "" && $description != "") {
        $sql = "INSERT INTO jobs 
                (recruiter_id, job_title, description, required_skills, required_certificates, required_education, required_experience, min_score)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "issssssd",
            $recruiter_id,
            $job_title,
            $description,
            $required_skills,
            $required_certificates,
            $required_education,
            $required_experience,
            $min_score
        );

        if ($stmt->execute()) {
            $message = "Job created successfully!";
            $message_type = "alert-success";
        } else {
            $message = "Error creating job: " . $stmt->error;
            $message_type = "alert-error";
        }

        $stmt->close();
    } else {
        $message = "Job title and description are required.";
        $message_type = "alert-warning";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Job</title>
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
                <a href="create_job.php" class="active">Create Job</a>
                <a href="candidates.php">Candidates</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="form-card">
            <h2>Create Job</h2>
            <p>Create a job post with role-specific requirements.</p>

            <?php if ($message != "") { ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" name="job_title" placeholder="Example: Java Developer Intern">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe the role and responsibilities"></textarea>
                </div>

                <div class="form-group">
                    <label>Required Skills</label>
                    <textarea name="required_skills" placeholder="Example: Java, MySQL, HTML"></textarea>
                </div>

                <div class="form-group">
                    <label>Required Certificates</label>
                    <textarea name="required_certificates" placeholder="Example: Azure AI, Cyber Security Fundamentals"></textarea>
                </div>

                <div class="form-group">
                    <label>Required Education</label>
                    <input type="text" name="required_education" placeholder="Example: MCA">
                </div>

                <div class="form-group">
                    <label>Required Experience</label>
                    <input type="text" name="required_experience" placeholder="Example: Internship preferred">
                </div>

                <div class="form-group">
                    <label>Minimum Score</label>
                    <input type="number" step="0.01" name="min_score" placeholder="Example: 70">
                </div>

                <button type="submit" name="create_job" class="btn btn-primary btn-block">Create Job</button>
            </form>
        </div>

    </div>
</div>
</body>
</html>