<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>

<?php

if (isset($_SESSION["username"])) {
    echo "Welcome " . $_SESSION["username"];
} else {
    echo "No user is logged in.";
}

?>

</body>
</html>