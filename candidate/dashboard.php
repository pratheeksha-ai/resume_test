<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['recruiter_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

$candidates_sql = "SELECT candidate_id, full_name FROM candidates";
$candidates_result = $conn->query($candidates_sql);

if (isset($_POST['add_question'])) {
    $recruiter_id = $_SESSION['recruiter_id'];
    $candidate_id = intval($_POST['candidate_id']);
    $category_type = trim($_POST['category_type']);
    $category_name = trim($_POST['category_name']);
    $question_text = trim($_POST['question_text']);

    if ($candidate_id > 0 && $category_type != "" && $category_name != "" && $question_text != "") {
        $sql = "INSERT INTO recruiter_questions (recruiter_id, candidate_id, category_type, category_name, question_text)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $recruiter_id, $candidate_id, $category_type, $category_name, $question_text);

        if ($stmt->execute()) {
            $message = "Custom question added successfully!";
            $message_type = "alert-success";
        } else {
            $message = "Error: " . $stmt->error;
            $message_type = "alert-error";
        }

        $stmt->close();
    } else {
        $message = "Please fill all fields.";
        $message_type = "alert-warning";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Custom Question</title>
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
                <a href="candidates.php">Candidates</a>
                <a href="add_questions.php" class="active">Custom Questions</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="topbar">
            <div class="topbar-title">
                <h2>Add Custom Question</h2>
                <p>Create recruiter-specific questions for targeted candidate evaluation.</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <div class="form-card recruiter-question-card">
            <div class="form-card-header">
                <div class="form-card-icon">❓</div>
                <div>
                    <h3>Recruiter Question Form</h3>
                    <p>Assign a custom question to a candidate based on skill, project, certificate, or experience.</p>
                </div>
            </div>

            <?php if ($message != "") { ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="candidate_id">Select Candidate</label>
                    <select name="candidate_id" id="candidate_id">
                        <option value="">Select Candidate</option>
                        <?php while ($row = $candidates_result->fetch_assoc()) { ?>
                            <option value="<?php echo $row['candidate_id']; ?>">
                                <?php echo $row['full_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label for="category_type">Category Type</label>
                        <select name="category_type" id="category_type">
                            <option value="">Select Type</option>
                            <option value="skill">Skill</option>
                            <option value="certificate">Certificate</option>
                            <option value="project">Project</option>
                            <option value="experience">Experience</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="category_name">Category Name</label>
                        <input type="text" name="category_name" id="category_name" placeholder="Example: Java or Project">
                    </div>
                </div>

                <div class="form-group">
                    <label for="question_text">Question Text</label>
                    <textarea name="question_text" id="question_text" placeholder="Write your custom question here..."></textarea>
                </div>

                <div class="recruiter-question-actions">
                    <button type="submit" name="add_question" class="btn btn-primary">Add Question</button>
                    <a href="candidates.php" class="btn btn-outline">View Candidates</a>
                </div>
            </form>
        </div>

    </div>
</div>
</body>
</html>