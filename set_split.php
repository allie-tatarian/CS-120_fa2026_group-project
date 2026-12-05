<?php
session_start();
include "includes/db_connect.php";
include "includes/functions.php";

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

if (!isset($_POST['trip_id']) || !is_numeric($_POST['trip_id']))
{
    header("Location: dashboard.php");
    exit;
}

$trip_id = intval($_POST['trip_id']);
$user_id = $_SESSION['user_id'];

$check = mysqli_query($conn, "SELECT * FROM trip_members WHERE trip_id = $trip_id AND user_id = $user_id");
if (mysqli_num_rows($check) == 0)
{
    header("Location: dashboard.php");
    exit;
}

$result = mysqli_query($conn, "SELECT user_id FROM trip_members WHERE trip_id = $trip_id");
$member_ids = array();
while ($row = mysqli_fetch_assoc($result))
    $member_ids[] = $row['user_id'];

if (isset($_POST['evenly']))
{
    // If not used, costs will be split evenly by default.
    mysqli_query($conn, "UPDATE trip_members SET contribution = NULL WHERE trip_id = $trip_id");
    set_flash("Split set back to even shares.");
    header("Location: trip.php?trip_id=$trip_id");
    exit;
}

$contributions = array();
$total = 0;
foreach ($member_ids as $uid)
{
    $field = "contrib_" . $uid;
    $value = isset($_POST[$field]) ? floatval($_POST[$field]) : 0;
    $contributions[$uid] = $value;
    $total += $value;
}

// If used, all contribution percentages for a group must total 100%.
if (!contribution_total_is_valid($total))
{
    set_flash("Contribution percentages must add up to 100% (currently " . number_format($total, 2) . "%).");
    header("Location: trip.php?trip_id=$trip_id");
    exit;
}

foreach ($contributions as $uid => $value)
    mysqli_query($conn, "UPDATE trip_members SET contribution = $value WHERE trip_id = $trip_id AND user_id = $uid");

set_flash("Split updated.");
header("Location: trip.php?trip_id=$trip_id");
exit;
?>
