<?php
require_once 'db.php';

$sql = "SELECT * FROM restaurants";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Restaurants</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        a {
            margin: 0 5px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Registered Restaurants</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Location</th>
            <th>Contact</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['restaurant_id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['location']."</td>
                        <td>".$row['contact_number']."</td>
                        <td>
                            <a href='delete_restaurant.php?id=".$row['restaurant_id']."'>Delete</a> |
                            <a href='edit_restaurant_form.php?id=".$row['restaurant_id']."'>Edit</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No restaurants found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
