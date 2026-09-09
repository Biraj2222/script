<?php
session_start();

if (isset($_POST["login"])) {

    $username = $_POST["username"];

    $_SESSION["username"] = $username;

    header("Location: welcome.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login Form</h2>

<form method="post">

    Username:
    <input type="text" name="username">

    <br><br>

    <input type="submit" name="login" value="Login">

</form>

</body>
</html>