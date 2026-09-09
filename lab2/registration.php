<!--9-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>

    <!--using get method-->
    <h1>Registration Form (GET Method)</h1>
    <form method="get" action="#">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>
        
        <label for="gender">Gender:</label>
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female" required> Female<br><br>
        
        <label for="course">Course:</label>
        <select name="course" id="course" required>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="BBS">BBS</option>
        </select><br><br>
        <input type="submit" name="submit" value="Register">
    </form>
    <?php 
    if(isset($_GET['submit'])) {
        echo "<h2>Registration Details (GET Method)</h2>";
        echo "Name: " . $_GET['name'] . "<br>";
        echo "Email: " . $_GET['email'] . "<br>";
        echo "Password: " . $_GET['password'] . "<br>";
        echo "Gender: " . $_GET['gender']
    . "<br>";
        echo "Course: " . $_GET['course'] . "<br>";
    }
    ?>

    <!--using post method-->
    <br><br><br>
    <h1>Registration Form (POST Method)</h1>
    <form method="post" action="#">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>
        
        <label for="gender">Gender:</label>
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female" required> Female<br><br>

        <label for="course">Course:</label>
        <select name="course" id="course" required>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="BBS">BBS</option>
        </select><br><br>
        <input type="submit" name="submit" value="Register">
    </form>

    <?php 
    if(isset($_POST['submit'])) {
        echo "<h2>Registration Details (POST Method)</h2>";
        echo "Name: " . $_POST['name'] . "<br>";
        echo "Email: " . $_POST['email'] . "<br>";
        echo "Password: " . $_POST['password'] . "<br>";
        echo "Gender: " . $_POST['gender'] . "<br>";
        echo "Course: " . $_POST['course'] . "<br>";
    
    }
    ?>
</body>
</html>