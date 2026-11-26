<?php
//20
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "college_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Create courses table
$sql = "CREATE TABLE IF NOT EXISTS courses (
    course_id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(100) NOT NULL
)";

$conn->query($sql);


// Create students table
$sql = "CREATE TABLE IF NOT EXISTS students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    course_id INT,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
)";

$conn->query($sql);


// Insert sample courses
$conn->query("INSERT INTO courses (course_name) VALUES
    ('BCA'),
    ('BIM'),
    ('BBS')
");


// Insert sample students
$conn->query("INSERT INTO students (student_name, course_id) VALUES
    ('Ram', 1),
    ('Shyam', 2),
    ('Hari', 1),
    ('Sita', 3)
");


// INNER JOIN query
$sql = "SELECT students.student_name, courses.course_name
        FROM students
        INNER JOIN courses
        ON students.course_id = courses.course_id";

$result = $conn->query($sql);


// Display report
echo "<h2>Student Course Report</h2>";

echo "<table border='1' cellpadding='10'>";

echo "<tr>";
echo "<th>Student Name</th>";
echo "<th>Course Name</th>";
echo "</tr>";

while ($row = $result->fetch_assoc()) {

    echo "<tr>";
    echo "<td>" . $row["student_name"] . "</td>";
    echo "<td>" . $row["course_name"] . "</td>";
    echo "</tr>";
}

echo "</table>";


// Close connection
$conn->close();

?>