<?php
include "includes/header.php";
include "includes/db_connect.php";

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

$given_name = htmlspecialchars($_SESSION['given_name']);
$is_new_user = !empty($_SESSION['is_new_user']);

if ($is_new_user) {
    $greeting = "Welcome, " . $given_name . "!";
    unset($_SESSION['is_new_user']);
} else {
    $greeting = "Welcome back, " . $given_name . "!";
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT trips.trip_id, trips.trip_nickname, trips.start_date, trips.end_date
        FROM trips
        JOIN trip_members ON trips.trip_id = trip_members.trip_id
        WHERE trip_members.user_id = $user_id
        ORDER BY trips.start_date ASC";

$result = mysqli_query($conn, $sql);
$trips = array();

$active_count = 0;
$planned_count = 0;
$past_count = 0;
$today = date('Y-m-d');

while ($row = mysqli_fetch_assoc($result)) {
    if (!empty($row['end_date']) && $row['end_date'] < $today) {
        $row['status'] = 'Past';
        $past_count++;
    } elseif (!empty($row['start_date']) && $row['start_date'] > $today) {
        $row['status'] = 'Planned';
        $planned_count++;
    } else {
        $row['status'] = 'Active';
        $active_count++;
    }
    $trips[] = $row;
}
?>

<!--users can create a trip, invite their friends, and log expenses as they go -->
<div class="welcome_card">
    <div>
        <h1><?php echo $greeting; ?></h1>
        <p>Create a trip, invite your friends, and log expenses as you go.</p>
    </div>
    <a class="btn" href="create_trip.php">+ New Trip</a>
</div>

<div class="trip_overview">
    <h2> Trip Overview</h2>
    <div class="active">
        <div class="trip_label"> Active Trips </div>
        <div class="trip_count"><?php echo $active_count; ?></div>
    </div>
    <div class="planned">
        <div class="trip_label"> Planned Trips </div>
        <div class="trip_count"><?php echo $planned_count; ?></div>
    </div>
    <div class="past">
        <div class="trip_label"> Past Trips </div>
        <div class="trip_count"><?php echo $past_count; ?></div>
    </div>
</div>

<div class="trip_card">
    <h2>My Trips</h2> 
    <?php
        if (count($trips) == 0){
            $btn_text = $is_new_user ? "+ Create Your First Trip" : "+ Create a New Trip";
            echo "<div class='empty-state'>
                    <h3>No trips planned yet</h3>
                    <p>You're not part of any trips yet. Create one to start logging expenses with your group.</p>
                    <a href='create_trip.php' class='btn'> $btn_text </a>
                  </div>";
        }
        else{
            echo "<ul class='trip-list'>";
            foreach ($trips as $trip)
                echo "<li><span>" . htmlspecialchars($trip['trip_nickname']) . "</span>"
                   . "<a href='trip.php?trip_id=" . $trip['trip_id'] . "'>View Trip &rarr;</a></li>";
            echo "</ul>";
        }
    ?>
</div>

<?php include "includes/footer.php"; ?>
