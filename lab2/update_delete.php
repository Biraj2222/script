
<?php 
    $conn = new mysqli("localhost", "root", "", "student_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql="UPDATE students 
           SET name='Biraj Tamrakar', age=22, course='BCA', fees=45000
           WHERE id=1";

    if($conn->query($sql)==TRUE){
        echo "Record updated successfully.";
    }
    else{
        echo "Error updating record: " . $conn->error;
    }

    $sql = "DELETE FROM students
        WHERE id = 2";

if ($conn->query($sql) === TRUE) {
    echo "Student record deleted successfully.";
} else {
    echo "Error deleting record: " . $conn->error;
}




// Close connection
$conn->close();
require __DIR__ ."/display_students.php"
?>
