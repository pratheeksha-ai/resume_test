<?php
session_start();
session_unset();
session_destroy();

header("Location: /resume_verifier/candidate/login.php");
exit();
?>