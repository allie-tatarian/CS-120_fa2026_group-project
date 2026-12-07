<?php
ob_start();
session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>TabSplit</title>
<link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<header class="site-header">
    <a href="signup.php" class="logo">TabSplit</a>
    <nav>
    <?php
        if (isset($_SESSION['user_id']))
        {
            echo "<a href='dashboard.php'>My Trips</a>";
            echo "<a href='logout.php'>Log Out</a>";
        }
        else
        {
            echo "<a href='login.php'>Log In</a>";
            echo "<a href='signup.php'>Sign Up</a>";
        }
    ?>
    </nav>
</header>
<main>
