<?php
// Must use a database(SQL or NoSQL)
$db = 'dbjfoyo4y5uqmv';
$server = 'localhost';
$userid = 'udjsng0qf6csq';
$pw = ''; #hiding this in the GitHub, but it is included in the live site

$conn = new mysqli($server, $userid, $pw);

if (!$conn)
    die("Database connection failed: " . mysqli_connect_error());

$conn -> select_db($db);
?>


