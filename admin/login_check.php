<?php
session_start();
require_once('../config.php');

if (isset($_POST['admin_username']) && isset($_POST['admin_password'])) {
    $admin_username = mysqli_real_escape_string($conn, $_POST['admin_username']);
    $admin_password = mysqli_real_escape_string($conn, $_POST['admin_password']);
    
    $select = "SELECT * FROM chocotales_admin_registrations WHERE admin_username = '$admin_username' AND admin_password = '$admin_password'";
    $query = mysqli_query($conn, $select);
    
    if ($query && mysqli_num_rows($query) > 0) {
        $res = mysqli_fetch_assoc($query);
        $_SESSION['user_admin_id'] = $res['admin_id'];
        $_SESSION['user_admin_username'] = $res['admin_username'];
        header("Location: dashboard.php?login_success=1");
        exit();
    } else {
        header("Location: index.php?login_error=1");
        exit();
    }
} else {
    header("Location: index.php?login_error=1");
    exit();
}
?>