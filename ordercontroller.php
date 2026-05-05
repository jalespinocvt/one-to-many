<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $restaurant_id = $_POST['restaurant_id'];
    $customer_name = $_POST['customer_name'];
    $order_date = $_POST['order_date'];
    $total_amount = $_POST['total_amount'];

    $sql = "INSERT INTO orders (restaurant_id, customer_name, order_date, total_amount) 
            VALUES ('$restaurant_id', '$customer_name', '$order_date', '$total_amount')";
    if ($conn->query($sql) === TRUE) {
        echo "Order added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
