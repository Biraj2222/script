<?php

if (isset($_COOKIE["last_visit"])) {

    echo "Your last visit was: " . $_COOKIE["last_visit"];

} else {

    echo "This is your first visit.";

}

// Set current date and time as cookie
setcookie("last_visit", date("Y-m-d H:i:s"), time() + 86400);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookie Example</title>
</head>
<body>

<h2>Cookie Demonstration</h2>

</body>
</html>