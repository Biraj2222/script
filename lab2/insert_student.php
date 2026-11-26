<?php
//16
// Connect to database
$conn = new mysqli("localhost", "root", "", "student_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert data when form is submitted
if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $age = $_POST["age"];
    $course = $_POST["course"];
    $fees = $_POST["fees"];

    $sql = "INSERT INTO students (name, age, course, fees)
            VALUES ('$name', '$age', '$course', '$fees')";

    if ($conn->query($sql) === TRUE) {
        echo "Student record inserted successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Close connection
$conn->close();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="post">

    Name:
    <input type="text" name="name">

    <br><br>

    Age:
    <input type="number" name="age">

    <br><br>

    Course:
    <input type="text" name="course">

    <br><br>

    Fees:
    <input type="number" name="fees" step="0.01">

    <br><br>

    <input type="submit" name="submit" value="Insert Student">

</form>

</body>
</html>

<!--Table Content
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    age INT,
    course VARCHAR(100),
    fees DECIMAL(10,2)
);-->