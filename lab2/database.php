<?php
//15
// Connect to MySQL server
$conn = new mysqli("localhost", "root", "");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL successfully.<br>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS college_db";

if ($conn->query($sql) === TRUE) {
    echo "Database created successfully.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db("college_db");

// Create students table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    dob DATE,
    marks DECIMAL(5,2)
)";

if ($conn->query($sql) === TRUE) {
    echo "Students table created successfully.";
} else {
    echo "Error creating table: " . $conn->error;
}

// Close connection
$conn->close();

?>