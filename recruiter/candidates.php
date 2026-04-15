<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['recruiter_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM candidates";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate List</title>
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
                <a href="add_questions.php">Custom Questions</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h2>All Candidates</h2>
                <p>Browse and review all registered candidates.</p>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Candidate Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0) { ?>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['candidate_id']; ?></td>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <a href="candidate_profile.php?id=<?php echo $row['candidate_id']; ?>" class="btn btn-secondary">View</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4">No candidates found.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</body>
</html>