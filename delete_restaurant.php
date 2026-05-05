<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM restaurants WHERE restaurant_id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Restaurant deleted successfully! <br>";
        echo "<a href='view_restaurant.php'>Back to list</a>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
