<!--12-->
<?php

// Create and open file for writing
$file = fopen("data.txt", "w");

// Write data into the file
fwrite($file, "Hello, this is a PHP file handling program.\n");
fwrite($file, "We are learning PHP.");
echo "Data written to the file successfully.<br>";
// Close the file
fclose($file);


// Open the file for reading
$file = fopen("data.txt", "r");

// Read the content
$content = fread($file, filesize("data.txt"));

// Display the content
echo $content;

// Close the file
fclose($file);

?>