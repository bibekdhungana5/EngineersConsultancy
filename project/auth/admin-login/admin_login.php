<?php
session_start();
require "../../db.php";

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];


$q = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' LIMIT 1");

if (mysqli_num_rows($q) === 1) {
    $admin = mysqli_fetch_assoc($q);

   
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: /main/project/admin/dashboard.php");
        exit;
    }
}


$_SESSION['error'] = "Invalid admin credentials";
header("Location: login.php");
exit;
