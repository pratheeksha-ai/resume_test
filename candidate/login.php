<?php
session_start();
include("../includes/db.php");

$message = "";
$message_type = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email != "" && $password != "") {
        $sql = "SELECT * FROM candidates WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $candidate = $result->fetch_assoc();

            if (password_verify($password, $candidate['password'])) {
                $_SESSION['candidate_id'] = $candidate['candidate_id'];
                $_SESSION['candidate_name'] = $candidate['full_name'];
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Invalid password.";
                $message_type = "alert-error";
            }
        } else {
            $message = "Email not found.";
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
    <title>Candidate Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-layout simple-auth-layout">
        <div class="auth-card simple-auth-card">
            <h2>Candidate Login</h2>
            <p class="subtext">Sign in to continue.</p>

            <?php if ($message != "") { ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password">
                </div>

                <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
            </form>

            <div class="auth-footer">
                Don’t have an account? <a href="register.php">Register here</a>
            </div>
        </div>
    </div>
</body>
</html>