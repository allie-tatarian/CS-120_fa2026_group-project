<?php
include "includes/header.php";
include "includes/db_connect.php";

$error = "";

if (isset($_POST['submit']))
{
    extract($_POST);

    if (empty($given_name) || empty($family_name) || empty($email) || empty($password))
        $error = "All fields are required.";
    else
    {
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");

        if (mysqli_num_rows($check) > 0)
            $error = "An account with that email already exists.";
        else
        {
            // Since the app stores user accounts, each user has an email and password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (given_name, family_name, email, password, home_currency)
                    VALUES ('" . mysqli_real_escape_string($conn, $given_name) . "',
                            '" . mysqli_real_escape_string($conn, $family_name) . "',
                            '" . mysqli_real_escape_string($conn, $email) . "',
                            '" . $hashed . "',
                            '" . mysqli_real_escape_string($conn, $home_currency) . "')";

            if (mysqli_query($conn, $sql))
            {
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['given_name'] = $given_name;
                header("Location: dashboard.php");
                exit;
            }
            else
                $error = "Something went wrong creating your account.";
        }
    }
}
?>

<div class="card">
    <h1>Sign Up</h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post" action="signup.php" onsubmit="return requireFilled(['given_name','family_name','email','password'])">
        <label>First Name</label>
        <input type="text" name="given_name" id="given_name">

        <label>Last Name</label>
        <input type="text" name="family_name" id="family_name">

        <label>Email</label>
        <input type="email" name="email" id="email">

        <label>Password</label>
        <input type="password" name="password" id="password">

        <label>Home Currency</label>
        <select name="home_currency" id="home_currency">
            <option value="USD">USD</option>
            <option value="EUR">EUR</option>
            <option value="GBP">GBP</option>
            <option value="CAD">CAD</option>
            <option value="JPY">JPY</option>
            <option value="AUD">AUD</option>
        </select>

        <input type="submit" name="submit" value="Create Account">
    </form>
</div>

<?php include "includes/footer.php"; ?>
