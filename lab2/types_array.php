<!--6-->
<?php
echo "<title>Types of Arrays</title>";

echo "<h1>Indexed Array</h1>";
$color = array("Red", "Blue", "Purple");

foreach($color as $value) {
    echo $value . "<br>";
}

echo "<h1>Associative Array</h1>";
$student=array("Name"=>"Biraj Tamrakar", "Roll"=>101,"Age"=>21);

foreach($student as $key=>$value) {
    echo $key . ": " . $value . "<br>";
}

echo "<h1>Multidimensional Array</h1>";
$students=array(
    array("Biraj", 101, 21),
    array("Sujan", 102, 20),
    array("Sujal", 103, 20)
);

foreach($students as $value) {
    echo "Name: " . $value[0];
    echo "<br>Roll: " . $value[1];
    echo "<br>Age: " . $value[2] . "<br><br>";
}
?>