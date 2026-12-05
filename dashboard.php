<?php
include "includes/header.php";
include "includes/db_connect.php";

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT trips.trip_id, trips.trip_nickname
        FROM trips
        JOIN trip_members ON trips.trip_id = trip_members.trip_id
        WHERE trip_members.user_id = $user_id";

$result = mysqli_query($conn, $sql);
$trips = array();
while ($row = mysqli_fetch_assoc($result))
    $trips[] = $row;
?>

<!-- Users can create a trip, invite their friends, and log expenses as they go (Airbnbs, hotels, dinners, groceries and more!). -->
<div class="card">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['given_name']); ?>!</h1>
    <a class="btn" href="create_trip.php">+ New Trip</a>
</div>

<div class="card">
    <h2>My Trips</h2>
    <?php
        if (count($trips) == 0)
            echo "<p>You're not part of any trips yet.</p>";
        else
        {
            echo "<ul class='trip-list'>";
            foreach ($trips as $trip)
                echo "<li><span>" . htmlspecialchars($trip['trip_nickname']) . "</span>"
                   . "<a href='trip.php?trip_id=" . $trip['trip_id'] . "'>View Trip &rarr;</a></li>";
            echo "</ul>";
        }
    ?>
</div>

<?php include "includes/footer.php"; ?>
