<?php
session_start();
if (isset($_GET['val_i'])) {
    $i = $_GET['val_i'];
    unset($_SESSION['cart'][$i]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}
header("Location: cart.php?remove_success=1");
?>