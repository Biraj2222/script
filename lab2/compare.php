<!--7-->
<?php
    $arr=array(12,15,6,32,19,20,5);
    $largest=$arr[0];
    $smallest=$arr[0];
    foreach($arr as $value){
        if($value>$largest){
            $largest=$value;
        }
        if($value<$smallest){
            $smallest=$value;
        }
    }
    echo "<title>Largest and Smallest Number</title>";
    echo "<h1>Array elements: </h1>";
    foreach($arr as $value){
        echo $value . " ";
    }
    echo "<br><br>";
    echo "Largest number: " . $largest;
    echo "<br>";
    echo "Smallest number: " . $smallest;
?>
