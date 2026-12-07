<?php include "includes/header.php"; ?>

<?php
    if (isset($_SESSION['user_id']))
    {
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: signup.php");
    }
    exit;
?>

