<!--22-->
<!--CREATE DATABASE college_db;

USE college_db;

CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    faculty VARCHAR(100) NOT NULL
);-->

<?php

$conn = new mysqli("localhost", "root", "", "college_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = "";
$email = "";
$gender = "";
$faculty = "";

$nameError = "";
$emailError = "";
$genderError = "";
$facultyError = "";

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $gender = $_POST["gender"] ?? "";
    $faculty = $_POST["faculty"] ?? "";

    // Validate Name
    if (empty($name)) {
        $nameError = "Name is required";
    }

    // Validate Email
    if (empty($email)) {
        $emailError = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    // Validate Gender
    if (empty($gender)) {
        $genderError = "Please select gender";
    }

    // Validate Faculty
    if (empty($faculty)) {
        $facultyError = "Please select faculty";
    }

    // Insert data if there are no errors
    if (
        empty($nameError) && empty($emailError) &&
        empty($genderError) && empty($facultyError)
    ) {

        $sql = "INSERT INTO students (name, email, gender, faculty)
                VALUES ('$name', '$email', '$gender', '$faculty')";

        if ($conn->query($sql) === TRUE) {
            echo "Registration successful!";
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

    <h2>Student Registration Form</h2>

    <form method="post">

        Name:
        <input type="text" name="name"
            value="<?php echo $name; ?>">
        <span style="color:red;">
            <?php echo $nameError; ?>
        </span>

        <br><br>

        Email:
        <input type="text" name="email"
            value="<?php echo $email; ?>">
        <span style="color:red;">
            <?php echo $emailError; ?>
        </span>

        <br><br>

        Gender:
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female

        <span style="color:red;">
            <?php echo $genderError; ?>
        </span>

        <br><br>

        Education / Faculty:

        <select name="faculty">
            <option value="">Select Faculty</option>
            <option value="BCA">BCA</option>
            <option value="BIM">BIM</option>
            <option value="BBS">BBS</option>
            <option value="BBM">BBM</option>
        </select>

        <span style="color:red;">
            <?php echo $facultyError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit" value="Register">

    </form>

</body>

</html>

<?php
$conn->close();
?>