<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $location = $_POST['location'];
    $contact = $_POST['contact'];

    $sql = "UPDATE restaurants 
            SET name='$name', location='$location', contact_number='$contact' 
            WHERE restaurant_id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Restaurant updated successfully! <br>";
        echo "<a href='view_restaurant.php'>Back to list</a>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
