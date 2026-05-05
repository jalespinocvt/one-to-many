<!DOCTYPE html>
<html>
<head>
    <title>Add Order</title>
</head>
<body>
    <h2>Add Order</h2>
    <form method="POST" action="orderController.php">
        <label>Restaurant ID:</label><input type="number" name="restaurant_id"><br>
        <label>Customer Name:</label><input type="text" name="customer_name"><br>
        <label>Order Date:</label><input type="date" name="order_date"><br>
        <label>Total Amount:</label><input type="number" step="0.01" name="total_amount"><br>
        <button type="submit">Add Order</button>
    </form>
</body>
</html>
