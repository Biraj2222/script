<!--3-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Number</title>
</head>
<body>
    <form method="get" action="#">
        <label for="num">Enter a number:</label>
        <input type="number" name="num" id="num" required><br><br>
        <input type="submit" name="submit" value="Check">
    </form>
    <?php
    if(isset($_GET['num'])){
        $num=$_GET['num'];
   
    if($num<0){
        echo "The number is negative.<br>";
    }
    else if($num>0){
        echo "The number is positive.<br>";
    }
    else{
        echo "The number is zero.<br>";
    }
    if($num%2==0){
        echo "The number is even.<br>";
    }
    else{
        echo "The number is odd.<br>";
    }
    }
?>
</body>
</html>
