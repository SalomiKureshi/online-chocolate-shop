<?php
require_once('../config.php');
$users_id = $_POST['users_id'];
$delivery_date = $_POST['delivery_date'];
 
$total_amount = $_POST['total_amount'];
$hidden_id = $_POST['hidden_orders'];
$update = "UPDATE chocotales_orders SET users_id = '$users_id', delivery_date = '$delivery_date', total_amount = '$total_amount' where orders_id = $hidden_id";
mysqli_query($conn, $update);
header('Location: view_orders.php?edit_msg=1');
?>