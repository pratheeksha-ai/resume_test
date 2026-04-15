<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['candidate_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";
$candidate_id = $_SESSION['candidate_id'];

if (isset($_POST['save_resume'])) {
    $education = trim($_POST['education']);
    $skills = trim($_POST['skills']);
    $certificates = trim($_POST['certificates']);
    $projects = trim($_POST['projects']);
    $experience = trim($_POST['experience']);

    $check_sql = "SELECT * FROM resume_details WHERE candidate_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $candidate_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $update_sql = "UPDATE resume_details 
                       SET education = ?, skills = ?, certificates = ?, projects = ?, experience = ?
                       WHERE candidate_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssssi", $education, $skills, $certificates, $projects, $experience, $candidate_id);

        if ($update_stmt->execute()) {
            header("Location: profile.php");
            exit();
        } else {
            $message = "Error updating profile.";
            $message_type = "alert-error";
        }

        $update_stmt->close();
    } else {
        $insert_sql = "INSERT INTO resume_details (candidate_id, education, skills, certificates, projects, experience)
                       VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("isssss", $candidate_id, $education, $skills, $certificates, $projects, $experience);

        if ($insert_stmt->execute()) {
            header("Location: profile.php");
            exit();
        } else {
            $message = "Error saving profile.";
            $message_type = "alert-error";
        }

        $insert_stmt->close();
    }

    $check_stmt->close();
}

$resume_data = null;

$fetch_sql = "SELECT * FROM resume_details WHERE candidate_id = ?";
$fetch_stmt = $conn->prepare($fetch_sql);
$fetch_stmt->bind_param("i", $candidate_id);
$fetch_stmt->execute();
$result = $fetch_stmt->get_result();

if ($result->num_rows > 0) {
    $resume_data = $result->fetch_assoc();
}

$fetch_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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
                <a href="profile.php" class="active">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="form-card">
            <h2>Edit Profile</h2>
            <p>Update your resume details below.</p>

            <?php if ($message != "") { ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Education</label>
                    <textarea name="education"><?php echo htmlspecialchars($resume_data['education'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Skills</label>
                    <textarea name="skills"><?php echo htmlspecialchars($resume_data['skills'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Certificates</label>
                    <textarea name="certificates"><?php echo htmlspecialchars($resume_data['certificates'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Projects</label>
                    <textarea name="projects"><?php echo htmlspecialchars($resume_data['projects'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Experience</label>
                    <textarea name="experience"><?php echo htmlspecialchars($resume_data['experience'] ?? ''); ?></textarea>
                </div>

                <button type="submit" name="save_resume" class="btn btn-primary btn-block">Save Changes</button>
            </form>
        </div>

    </div>
</div>
</body>
</html>