<?php
// Must use a database(SQL or NoSQL)
// Fill these in to match your local/hosted MySQL setup.
$db_host = "localhost";
$db_user = "root";
$db_pass = "root";
$db_name = "tabsplit";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn)
    die("Database connection failed: " . mysqli_connect_error());
?>
