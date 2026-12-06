<?php
include "includes/header.php";
include "includes/db_connect.php";

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = "";

if (isset($_POST['submit']))
{
    extract($_POST);

    if(empty($trip_nickname) || empty($start_date) || empty($end_date)){
        $error = "Please fill in the trip name and dates.";
    } elseif($end_date < $start_date){
        $error = "End date cannot be earlier than the start date.";
    } 
    else
    {
        $sql = "INSERT INTO trips (trip_nickname, start_date, end_date, home_currency)
        VALUES ('" . mysqli_real_escape_string($conn, $trip_nickname) . "', '$start_date', '$end_date', '$home_currency')";
        mysqli_query($conn, $sql);
        // IDs set automatically at back end
        $trip_id = mysqli_insert_id($conn);

        // Users can be part of multiple groups
        mysqli_query($conn, "INSERT INTO trip_members (user_id, trip_id) VALUES ($user_id, $trip_id)");

        // invite other members by email, one per line
        if (!empty($member_emails))
        {
            $emails = explode("\n", $member_emails);
            foreach ($emails as $email)
            {
                $email = trim($email);
                if (empty($email))
                    continue;

                $result = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");
                $member = mysqli_fetch_assoc($result);

                if ($member)
                    mysqli_query($conn, "INSERT IGNORE INTO trip_members (user_id, trip_id) VALUES (" . $member['user_id'] . ", $trip_id)");
            }
        }

        header("Location: trip.php?trip_id=$trip_id");
        exit;
    }
}
?>

<div class="card">
    <h1>Create a Trip</h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post" action="create_trip.php" onsubmit="return requireFilled(['trip_nickname'])">
        <label>Trip Name</label>
        <input type="text" name="trip_nickname" id="trip_nickname" placeholder="e.g. Spring Break Lisbon">
        <div class="trip_info">
            <div>
                <label>Start Date</label>
                <input type="date" name="start_date" id="start_date">
            </div>
            <div>
                <label>End Date</label>
                <input type="date" name="end_date" id="end_date">
            </div>
        </div>
        <label>Invite Members (one email per line, they must already have a TabSplit account)</label>
        <textarea name="member_emails" rows="4" style="width:100%; padding:8px; margin-top:4px; border:1px solid #ccc; border-radius:4px;"></textarea>

        <div class="actions">
            <a href="dashboard.php">Cancel</a>
            <input type="submit" name="submit" value="Create Trip">
        </div>
    </form>
</div>

<?php include "includes/footer.php"; ?>
