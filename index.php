<?php include "includes/header.php"; ?>

<?php
    if (isset($_SESSION['user_id']))
    {
        header("Location: dashboard.php");
        exit;
    }
?>

<!-- It’s a web app that makes it easy to split costs on group trips -->
<div class="card">
    <h1>Split trip costs without the headache.</h1>
    <p>Create a trip, invite friends, and log expenses as you go.
       TabSplit tracks who paid for what, even in different currencies.;
       and figures out the simplest way to settle up.</p>
    <a class="btn" href="signup.php">Get Started</a>
    <a class="btn" href="login.php">Log In</a>
</div>

<?php include "includes/footer.php"; ?>
