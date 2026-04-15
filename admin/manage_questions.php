<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

if (isset($_POST['add_question'])) {
    $category_type = trim($_POST['category_type']);
    $category_name = trim($_POST['category_name']);
    $question_text = trim($_POST['question_text']);
    $option1 = trim($_POST['option1']);
    $option2 = trim($_POST['option2']);
    $option3 = trim($_POST['option3']);
    $option4 = trim($_POST['option4']);
    $correct_answer = trim($_POST['correct_answer']);
    $difficulty_level = trim($_POST['difficulty_level']);

    if (
        $category_type != "" &&
        $category_name != "" &&
        $question_text != "" &&
        $option1 != "" &&
        $option2 != "" &&
        $option3 != "" &&
        $option4 != "" &&
        $correct_answer != "" &&
        $difficulty_level != ""
    ) {
        $sql = "INSERT INTO question_bank (category_type, category_name, question_text, option1, option2, option3, option4, correct_answer, difficulty_level)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssss",
            $category_type,
            $category_name,
            $question_text,
            $option1,
            $option2,
            $option3,
            $option4,
            $correct_answer,
            $difficulty_level
        );

        if ($stmt->execute()) {
            $message = "Question added successfully!";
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
    <title>Manage Questions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="page">
    <div class="container-sm">

        <div class="navbar">
            <a href="manage_questions.php" class="brand">
                <div class="brand-logo">RV</div>
                Admin Panel
            </a>

            <div class="nav-links">
                <a href="manage_questions.php" class="active">Questions</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="form-card">
            <h2>Add Question</h2>
            <p>Manage the system question bank for dynamic candidate assessments.</p>

            <?php if ($message != "") { ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Category Type</label>
                    <select name="category_type">
                        <option value="">Select Type</option>
                        <option value="skill">Skill</option>
                        <option value="certificate">Certificate</option>
                        <option value="project">Project</option>
                        <option value="experience">Experience</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="category_name" placeholder="Example: Java">
                </div>

                <div class="form-group">
                    <label>Question Text</label>
                    <textarea name="question_text"></textarea>
                </div>

                <div class="form-group">
                    <label>Option 1</label>
                    <input type="text" name="option1">
                </div>

                <div class="form-group">
                    <label>Option 2</label>
                    <input type="text" name="option2">
                </div>

                <div class="form-group">
                    <label>Option 3</label>
                    <input type="text" name="option3">
                </div>

                <div class="form-group">
                    <label>Option 4</label>
                    <input type="text" name="option4">
                </div>

                <div class="form-group">
                    <label>Correct Answer</label>
                    <input type="text" name="correct_answer">
                </div>

                <div class="form-group">
                    <label>Difficulty Level</label>
                    <select name="difficulty_level">
                        <option value="">Select Difficulty</option>
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="hard">Hard</option>
                    </select>
                </div>

                <button type="submit" name="add_question" class="btn btn-primary btn-block">Add Question</button>
            </form>
        </div>

    </div>
</div>
</body>
</html>