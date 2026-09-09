<!--2-->
<?php
    $a=20;
    $b=30;
    echo "Before Swapping: a=$a, b=$b<br>";
    $temp=$a;
    $a=$b;
    $b=$temp;
    echo "After Swapping using  third variable: a=$a, b=$b<br>";

    $a=20;
    $b=30;  
    $a=$a+$b;
    $b=$a-$b;
    $a=$a-$b;
    echo "After Swapping without using third variable: a=$a, b=$b<br>";
    
?>