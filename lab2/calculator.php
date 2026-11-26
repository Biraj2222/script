<!--4-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
</head>
<body>
    <form method="post" action="#">
        <label for="num1">Number 1:</label>
        <input type="number" name="num1" id="num1" required><br><br>

        <label for="num2">Number 2:</label>
        <input type="number" name="num2" id="num2" required><br><br>

        <label for="operation">Operation:</label>
        <select name="operation" id="operation" required>
            <option value="+">Addition(+)</option>
            <option value="-">Subtraction(-)</option>
            <option value="*">Multiplication(*)</option>
            <option value="/">Division(/)</option>
        </select><br><br>

        <input type="submit" name="submit" value="Calculate">
    </form>
    <?php
     if(isset($_POST['num1']) && isset($_POST['num2']) && isset($_POST['operation'])){
        $num1=$_POST['num1'];
        $num2=$_POST['num2'];
        $operator=$_POST['operation'];
        
        echo "<h2>Result:</h2>";
        switch($operator){
            case '+':
                echo "$num1 + $num2 = " . ($num1 + $num2);
                break;
            case '-':
                echo "$num1 - $num2 = " . ($num1 - $num2);
                break;
            case '*':
                echo "$num1 * $num2 = " . ($num1 * $num2);
                break;
            case '/':
                if($num2 != 0){
                    echo "$num1 / $num2 = " . ($num1 / $num2);
                } else {
                    echo "Division by zero is not allowed.";
                }
                break;
            default:
                echo "Invalid operator.";
        }
     }
    ?>
</body>
</html>

