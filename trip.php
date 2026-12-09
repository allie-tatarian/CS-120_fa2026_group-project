<?php
include "includes/header.php";
include "includes/db_connect.php";
include "includes/functions.php";

if (!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

if (!isset($_GET['trip_id']) || !is_numeric($_GET['trip_id']))
{
    header("Location: dashboard.php");
    exit;
}


$trip_id = intval($_GET['trip_id']);
$user_id = $_SESSION['user_id'];

//make sure the current user actually belongs to this trip
$check = mysqli_query($conn, "SELECT * FROM trip_members WHERE trip_id = $trip_id AND user_id = $user_id");
if (mysqli_num_rows($check) == 0)
{
    header("Location: dashboard.php");
    exit;
}

$trip_result = mysqli_query($conn, "SELECT * FROM trips WHERE trip_id = $trip_id");
$trip = mysqli_fetch_assoc($trip_result);

$members_result = mysqli_query($conn, "SELECT users.user_id, users.given_name, trip_members.contribution
                                        FROM trip_members
                                        JOIN users ON trip_members.user_id = users.user_id
                                        WHERE trip_members.trip_id = $trip_id");
$members = array();
while ($row = mysqli_fetch_assoc($members_result))
    $members[] = $row;

$purchases_result = mysqli_query($conn, "SELECT purchases.*, users.given_name
                                          FROM purchases
                                          JOIN users ON purchases.user_id = users.user_id
                                          WHERE purchases.trip_id = $trip_id
                                          ORDER BY purchase_date DESC");
$purchases = array();
while ($row = mysqli_fetch_assoc($purchases_result))
    $purchases[] = $row;

$balances = calculate_balances($members, $purchases);
$transactions = simplify_debts($balances);
$message = "";
if (isset($_GET['msg']))
{
    if ($_GET['msg'] == "even")
        $message = "Split set back to even shares.";
    else if ($_GET['msg'] == "updated")
        $message = "Split updated.";
    else if ($_GET['msg'] == "invalid" && isset($_GET['total']))
        $message = "Contribution percentages must add up to 100% (currently " . number_format(floatval($_GET['total']), 2) . "%).";
}

$member_ids = array();
foreach ($members as $m)
    $member_ids[] = $m['user_id'];
?>

<?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

<div class="trip_header">
    <div>
        <h1><?php echo htmlspecialchars($trip['trip_nickname']); ?></h1>
        <p>
        <?php
            $names = array();
            foreach ($members as $m)
                $names[] = $m['given_name'];
            echo "Members: " . implode(', ', $names);
        ?>
        </p>
    </div>
    <a class="btn" href="add_purchase.php?trip_id=<?php echo $trip_id; ?>">+ Add Expense</a>
</div>

<div class="expenses_overview">
    <div class="left_side">
        <div class="card">
            <h2>Expenses</h2>
            <?php
                if (count($purchases) == 0)
                    echo "<p>No expenses logged yet.</p>";
                else
                {
                    echo "<table><tr><th>Date</th><th>What</th><th>Paid By</th><th>Cost</th></tr>";
                    foreach ($purchases as $p)
                    {
                        echo "<tr><td>" . $p['purchase_date'] . "</td>";
                        echo "<td>" . htmlspecialchars($p['purchase_nickname']) . "</td>";
                        echo "<td>" . htmlspecialchars($p['given_name']) . "</td>";
                        echo "<td>" . number_format($p['trip_cost'], 2) . " " . $p['purchase_currency']
                        . " (" . number_format($p['home_cost'], 2) . " home)</td></tr>";
                    }
                    echo "</table>";
                }
            ?>
        </div>
    </div>

    <!-- "contribution" is an optional addition - users can set a unique contribution percentage for each group member. If used, all contribution percentages for a group must total 100%. If not used, costs will be split evenly by default. -->
    <div class="right_side">
        <!-- trip dashboard adds up home cost so everyone's totals are in one currency for settling up. -->
        <div class="card">
            <h2>Balances</h2>
            <table>
                <tr><th>Member</th><th>Paid</th><th>Owes</th><th>Net</th></tr>
                <?php foreach ($balances as $b): ?>
                <tr>
                    <td><?php echo htmlspecialchars($b['name']); ?></td>
                    <td><?php echo number_format($b['paid'], 2); ?></td>
                    <td><?php echo number_format($b['owes'], 2); ?></td>
                    <td class="<?php echo ($b['net'] >= 0) ? 'positive' : 'negative'; ?>">
                        <?php echo number_format($b['net'], 2); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- tracks who paid and identifies the simplest way to settle up -->
        <div class="card">
            <h2>Settle Up</h2>
            <?php
                if (count($transactions) == 0)
                    echo "<p>Everyone is settled up!</p>";
                else
                {
                    echo "<ul>";
                    foreach ($transactions as $t)
                        echo "<li>" . htmlspecialchars($t['from']) . " owes " . htmlspecialchars($t['to'])
                        . " " . number_format($t['amount'], 2) . "</li>";
                    echo "</ul>";
                }
            ?>
        </div>

        <div class="card">
            <h2>Split Settings</h2>
            <p>Costs are split evenly unless you set a percentage for each member. Percentages must add up to 100%.</p>
            <form class="split-form" method="post" action="set_split.php">
                <input type="hidden" name="trip_id" value="<?php echo $trip_id; ?>">
                <?php foreach ($members as $m): ?>
                <div class="contrib-row">
                    <label for="contrib_<?php echo $m['user_id']; ?>"><?php echo htmlspecialchars($m['given_name']); ?></label>
                    <span>
                        <input type="number" step="0.01" min="0" max="100"
                            name="contrib_<?php echo $m['user_id']; ?>"
                            id="contrib_<?php echo $m['user_id']; ?>"
                            value="<?php echo ($m['contribution'] !== null) ? $m['contribution'] : ''; ?>"
                            oninput="updateSplitTotal(tripMemberIds)"> %
                    </span>
                </div>
                <?php endforeach; ?>
                <p>Total: <span id="split-total">0.00</span>%</p>
                <input type="submit" name="save" value="Save Split" onclick="return validateSplit(tripMemberIds)">
                <input type="submit" name="evenly" value="Split Evenly">
            </form>
            <script>
                var tripMemberIds = [<?php echo implode(",", $member_ids); ?>];
                window.onload = function() { updateSplitTotal(tripMemberIds); };
            </script>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
