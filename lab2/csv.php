<?php
//23
// Open CSV file for writing
$file = fopen("students.csv", "w");

// Write data into CSV file
fputcsv($file, ["Name", "Age", "Course"]);

fputcsv($file, ["Ram", 20, "BCA"]);
fputcsv($file, ["Shyam", 21, "BIM"]);
fputcsv($file, ["Sita", 20, "BBS"]);

// Close the file
fclose($file);


// Open CSV file for reading
$file = fopen("students.csv", "r");

echo "<h3>Student Records</h3>";

echo "<table border='1' cellpadding='10'>";

while (($row = fgetcsv($file)) !== false) {

    echo "<tr>";

    foreach ($row as $data) {
        echo "<td>" . $data . "</td>";
    }

    echo "</tr>";
}

echo "</table>";

// Close the file
fclose($file);

?>