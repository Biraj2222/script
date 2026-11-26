<?php 
    //19
    $conn = new mysqli("localhost", "root", "", "college_db");

    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

    //TOTAL STUDENTS
    $sql = "SELECT COUNT(*) AS total_students FROM students";
    $result = $conn->query($sql);

    $row = $result->fetch_assoc();

    echo "Total Students: " . $row["total_students"] . "<br><br>";

    //AVERAGE AGE
    $sql = "SELECT AVG(age) AS average_age FROM students";
    $result = $conn->query($sql);

    $row = $result->fetch_assoc();

    echo "Average Age: " . $row["average_age"] . "<br><br>";

    //GROUPED BY COURSE AND SORTED
    $sql= "SELECT course, COUNT(*) AS total_studensts
            FROM students
            GROUP BY course
            ORDER BY course ASC";

    $result = $conn->query($sql);

    echo "<h3>Students Grouped by Course:</h3>";

    echo "<table border='1' cellpadding='10'>";
    echo "<tr>";
    echo "<th>Course</th>";
    echo "<th>Total Students</th>";
    echo "</tr>";

    while($row = $result->fetch_assoc()){
        echo "<tr>";
        echo "<td>" . $row["course"] . "</td>";
        echo "<td>" . $row["total_studensts"] . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    $conn->close();  
?>
