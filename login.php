<?php
include "includes/header.php";
include "includes/db_connect.php";

$error = "";

if (isset($_POST['submit']))
{
    extract($_POST);

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");
    $user = mysqli_fetch_assoc($result);

    //https://www.php.net/manual/en/function.password-hash.php
    //https://www.php.net/manual/en/function.password-verify.php
    if ($user && password_verify($password, $user['password']))
    {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['given_name'] = $user['given_name'];
        header("Location: dashboard.php");
        exit;
    }
    else
        $error = "Incorrect email or password.";
}
?>

<div class="card">
    <h1>Log In</h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post" action="login.php" onsubmit="return requireFilled(['email','password'])">
        <label>Email</label>
        <input type="email" name="email" id="email">

        <label>Password</label>
        <input type="password" name="password" id="password">

        <input type="submit" name="submit" value="Log In">
    </form>
</div>

<?php include "includes/footer.php"; ?>
