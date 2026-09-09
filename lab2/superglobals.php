<!--21-->
<!DOCTYPE html>
<html>

<head>
    <title>GET and POST Example</title>
</head>

<body>

    <h2>GET Method</h2>

    <form method="get">
        Name:
        <input type="text" name="get_name">

        <input type="submit" value="Submit">
    </form>

    <?php

    if (isset($_GET["get_name"])) {
        echo "GET Name: " . $_GET["get_name"];
    }

    ?>

    <hr>

    <h2>POST Method</h2>

    <form method="post">
        Name:
        <input type="text" name="post_name">

        <input type="submit" value="Submit">
    </form>

    <?php

    if (isset($_POST["post_name"])) {
        echo "POST Name: " . $_POST["post_name"];
    }

    ?>

</body>

</html>