<?php
    echo "<title>Fibonacci Series</title>";

    echo "<h1>Using for loop</h1>";
    $a=0;
    $b=1;

    for($i=0;$i<10;$i++){
        echo $a . " ";

        $c=$a+$b;
        $a=$b;
        $b=$c;
    }

    echo "<h1>Using while loop</h1>";
    $a=0;
    $b=1;
    $i=1;
    while($i<=10){
        echo $a . " ";

        $c=$a+$b;
        $a=$b;
        $b=$c;
        $i++;
    }

    echo "<h1>Using do while loop</h1>";
    $a=0;
    $b=1;
    $i=1;
    do{
        echo $a . " ";

        $c=$a+$b;
        $a=$b;
        $b=$c;
        $i++;
    }while($i<=10);
?>