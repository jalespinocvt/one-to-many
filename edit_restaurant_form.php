<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM restaurants WHERE restaurant_id=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Restaurant</title>
</head>
<body>
    <h2>Edit Restaurant</h2>
    <form method="POST" action="update_restaurant.php">
        <input type="hidden" name="id" value="<?php echo $row['restaurant_id']; ?>">
        <label>Name:</label><input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
        <label>Location:</label><input type="text" name="location" value="<?php echo $row['location']; ?>"><br>
        <label>Contact:</label><input type="text" name="contact" value="<?php echo $row['contact_number']; ?>"><br>
        <button type="submit">Update Restaurant</button>
    </form>
</body>
</html>
