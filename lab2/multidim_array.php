<?php
//24
$students = [
    "Ram" => [
        "Operating System" => 75,
        "Scripting" => 80,
        "Numerical Method" => 70,
        "DBMS" => 85,
        "Software Engineering" => 78
    ],

    "Shyam" => [
        "Operating System" => 65,
        "Scripting" => 72,
        "Numerical Method" => 68,
        "DBMS" => 75,
        "Software Engineering" => 70
    ],

    "Sita" => [
        "Operating System" => 85,
        "Scripting" => 90,
        "Numerical Method" => 88,
        "DBMS" => 92,
        "Software Engineering" => 86
    ]
];

foreach ($students as $name => $marks) {

    $total = array_sum($marks);
    $average = $total / count($marks);

    echo "Student: " . $name . "<br>";
    echo "Average Marks: " . $average . "<br><br>";
}

?>