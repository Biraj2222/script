<!--25-->
<!--CREATE DATABASE college_db;

USE college_db;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(40) NOT NULL,
    email VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);-->

<?php

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullNameError = "";
$emailError = "";
$usernameError = "";
$passwordError = "";

if (isset($_POST["submit"])) {

    $fullName = $_POST["full_name"];
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    // a) Full name validation
    if (empty($fullName)) {
        $fullNameError = "Full name is required";
    } elseif (strlen($fullName) > 40) {
        $fullNameError = "Full name must not exceed 40 characters";
    }

    // b) Email validation
    if (empty($email)) {
        $emailError = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    // c) Username validation
    if (empty($username)) {
        $usernameError = "Username is required";
    } elseif (!preg_match("/^[A-Za-z]+[0-9]+$/", $username)) {
        $usernameError = "Username must start with letters followed by numbers";
    }

    // d) Password validation
    if (empty($password)) {
        $passwordError = "Password is required";
    } elseif (strlen($password) <= 8) {
        $passwordError = "Password must be more than 8 characters";
    }

    // Insert if there are no errors
    if (
        empty($fullNameError) &&
        empty($emailError) &&
        empty($usernameError) &&
        empty($passwordError)
    ) {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
                (full_name, email, username, password)
                VALUES ('$fullName', '$email', '$username', '$password')";

        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green;'>Registration successful!</p>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Registration Form</title>
</head>

<body>

    <h2>Registration Form</h2>

    <form method="post">

        Full Name:
        <input type="text" name="full_name">
        <span style="color:red;">
            <?php echo $fullNameError; ?>
        </span>

        <br><br>

        Email:
        <input type="text" name="email">
        <span style="color:red;">
            <?php echo $emailError; ?>
        </span>

        <br><br>

        Username:
        <input type="text" name="username">
        <span style="color:red;">
            <?php echo $usernameError; ?>
        </span>

        <br><br>

        Password:
        <input type="password" name="password">
        <span style="color:red;">
            <?php echo $passwordError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit" value="Register">

    </form>

</body>

</html>

<?php
$conn->close();
?>