<!DOCTYPE html>
<!--13-->
<html>
<head>
    <title>File Upload</title>
</head>
<body>

<h2>Upload a File</h2>

<form method="post" enctype="multipart/form-data">
    Select File:
    <input type="file" name="myfile">

    <br><br>

    <input type="submit" name="upload" value="Upload">
</form>

<?php

if (isset($_POST["upload"])) {

    $file = $_FILES["myfile"];

    if ($file["error"] == 0) {

        echo "<h3>File Details:</h3>";
        echo "File Name: " . $file["name"] . "<br>";
        echo "File Type: " . $file["type"] . "<br>";
        echo "File Size: " . $file["size"] . " bytes<br>";

        // Move uploaded file to the uploads folder
        move_uploaded_file(
            $file["tmp_name"],
            "uploads/" . $file["name"]
        );

        echo "File uploaded successfully.";

    } else {
        echo "Please select a file.";
    }
}

?>

</body>
</html>