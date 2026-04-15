<?php
session_start();

if (!isset($_SESSION['recruiter_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruiter Dashboard</title>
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
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="candidates.php">Candidates</a>
                <a href="add_questions.php">Custom Questions</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="topbar">
            <div class="topbar-title">
                <h2>Welcome, <?php echo $_SESSION['recruiter_name']; ?></h2>
                <p>Company: <?php echo $_SESSION['company_name']; ?></p>
            </div>
            <a href="candidates.php" class="btn btn-primary">View Candidates</a>
        </div>

        <div class="hero">
            <div class="hero-content">
                <h1>Candidate Verification Panel</h1>
                <p>
                    Access candidate records, review dynamic assessment results,
                    and support hiring decisions through structured validation.
                </p>
                <div class="hero-actions">
                    <a href="candidates.php" class="btn btn-light">Candidate List</a>
                    <a href="add_questions.php" class="btn btn-secondary">Add Questions</a>
                </div>
            </div>
        </div>
        

        <div class="grid auto-grid section-space">
            <a href="candidates.php" class="dashboard-card">
                <div class="card-icon">👥</div>
                <h3>View Candidates</h3>
                <p>See all registered candidates and access their profiles.</p>
            </a>

            <a href="add_questions.php" class="dashboard-card">
                <div class="card-icon">❓</div>
                <h3>Add Custom Questions</h3>
                <p>Create recruiter-specific validation questions for candidates.</p>
            </a>
            <a href="create_job.php" class="dashboard-card">
                <div class="card-icon">💼</div>
                    <h3>Create Job</h3>
                <p>Create a new role and define its hiring criteria.</p>
            </a>

            <a href="logout.php" class="dashboard-card">
                <div class="card-icon">🚪</div>
                <h3>Logout</h3>
                <p>Sign out securely from the recruiter panel.</p>
            </a>
        </div>

    </div>
</div>
</body>
</html>