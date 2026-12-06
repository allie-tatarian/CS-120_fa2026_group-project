<?php
include "includes/header.php";
include "includes/db_connect.php";
include "includes/functions.php";

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

if (!isset($_GET['trip_id']) && !isset($_POST['trip_id']))
{
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$trip_id = isset($_POST['trip_id']) ? intval($_POST['trip_id']) : intval($_GET['trip_id']);
$error = "";

$check = mysqli_query($conn, "SELECT * FROM trip_members WHERE trip_id = $trip_id AND user_id = $user_id");
if (mysqli_num_rows($check) == 0)
{
    header("Location: dashboard.php");
    exit;
}

//every member of the group has the same home currency
$home_result = mysqli_query($conn, "SELECT home_currency FROM users WHERE user_id = $user_id");
$home = mysqli_fetch_assoc($home_result);
$home_currency = $home['home_currency'];

if (isset($_POST['submit']))
{
    extract($_POST);

    if (empty($purchase_nickname) || empty($trip_cost) || empty($purchase_currency) || empty($purchase_date))
        $error = "Please fill in all fields.";
    else if (!is_numeric($trip_cost) || floatval($trip_cost) <= 0)
        $error = "Cost must be a positive number.";
    else
    {
        $trip_cost = floatval($trip_cost);
        $rate = get_exchange_rate($purchase_currency, $home_currency);

        if ($rate === false)
            $error = "Couldn't reach the exchange rate service. Please try again.";
        else
        {
            // The server looks up the rates for purchase_currency and multiplies by the rate for the group's home_currency.
            $home_cost = $trip_cost * $rate;

            // The server saves trip_cost, home_cost and the rate it used to MySQL.
            $sql = "INSERT INTO purchases
                    (user_id, trip_id, purchase_nickname, purchase_currency, purchase_date, exchange_rate, trip_cost, home_cost)
                    VALUES ($user_id, $trip_id,
                            '" . mysqli_real_escape_string($conn, $purchase_nickname) . "',
                            '" . mysqli_real_escape_string($conn, $purchase_currency) . "',
                            '" . mysqli_real_escape_string($conn, $purchase_date) . "',
                            $rate, $trip_cost, $home_cost)";

            if (mysqli_query($conn, $sql))
            {
                header("Location: trip.php?trip_id=$trip_id");
                exit;
            }
            else
                $error = "Something went wrong saving that expense.";
        }
    }
}
?>

<div class="card">
    <h1>Add an Expense</h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <!-- a user adds a purchase and enters trip cost plus currency of purchase -->
    <form method="post" action="add_purchase.php" onsubmit="return requireFilled(['purchase_nickname','trip_cost','purchase_date'])">
        <input type="hidden" name="trip_id" value="<?php echo $trip_id; ?>">

        <label>What was it for?</label>
        <input type="text" name="purchase_nickname" id="purchase_nickname" placeholder="e.g. Airbnb, dinner, groceries">
        <div class="trip_info">
            <div>
                <label>Cost</label>
                <input type="number" step="0.01" min="0.01" name="trip_cost" id="trip_cost">
            </div>
            <div>
                <label>Currency</label>
                <select name="purchase_currency" id="purchase_currency">
                    <option value="USD">USD</option>
                    <option value="EUR">EUR</option>
                    <option value="GBP">GBP</option>
                    <option value="CAD">CAD</option>
                    <option value="JPY">JPY</option>
                    <option value="AUD">AUD</option>
                </select>
            </div>
        </div>
        <label>Date</label>
        <input type="date" name="purchase_date" id="purchase_date">

        <div class="actions">
            <a href="trip.php?trip_id=<?php echo $trip_id; ?>">Cancel</a>
            <input type="submit" name="submit" value="Save Expense">
        </div>
    </form>
</div>

<?php include "includes/footer.php"; ?>
