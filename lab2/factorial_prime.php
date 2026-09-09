<!--8-->
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Factorial and Prime Number</title>
</head>

<body>
    <form method="get" action="#">
        <label for="num">Enter a number:</label>
        <input type="number" name="num" id="num" required><br><br>
        <input type="submit" name="submit" value="Calculate">
    </form>
    
        <?php
        function factorial($n)
        {
            $fact = 1;
            for ($i = 1; $i <= $n; $i++) {
                $fact *= $i;
            }
            return $fact;
        }
        function isPrime($n)
        {
            if ($n <= 1) {
                return false;
            }
            for ($i = 2; $i <= $n / 2; $i++) {
                if ($n % $i == 0) {
                    return false;
                }
            }
            return true;
        }
        if (isset($_GET['num'])) {
            $num = $_GET['num'];
            echo "Factorial of $num is: " . factorial($num) . "<br>";

            if (isPrime($num)) {
                echo "$num is a prime number.";
            } else {
                echo "$num is not a prime number.";
            }
        }
        ?>
</body>

</html>