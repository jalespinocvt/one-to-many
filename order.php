<?php
class Order {
    public $id;
    public $restaurant_id;
    public $customer_name;
    public $order_date;
    public $total_amount;

    public function __construct($restaurant_id, $customer_name, $order_date, $total_amount) {
        $this->restaurant_id = $restaurant_id;
        $this->customer_name = $customer_name;
        $this->order_date = $order_date;
        $this->total_amount = $total_amount;
    }
}
?>
