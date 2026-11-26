<?php

$usernameError = "";
$passwordError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values using $_REQUEST
    $username = $_REQUEST["username"] ?? "";
    $password = $_REQUEST["password"] ?? "";

    // Validate username
    if (empty($username)) {
        $usernameError = "Username is required";
    }

    // Validate password
    if (empty($password)) {
        $passwordError = "Password is required";
    }

    // If no errors
    if (empty($usernameError) && empty($passwordError)) {
        echo "<p style='color:green;'>Login successful!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
</head>
<body>

<h2>Login Form</h2>

<form method="post" action="">

    <label>Username:</label>
    <input type="text" name="username"
           value="<?php echo htmlspecialchars($username); ?>">
    <span style="color:red;">
        <?php echo $usernameError; ?>
    </span>

    <br><br>

    <label>Password:</label>
    <input type="password" name="password">
    <span style="color:red;">
        <?php echo $passwordError; ?>
    </span>

    <br><br>

    <input type="submit" value="Login">

</form>

</body>
</html>