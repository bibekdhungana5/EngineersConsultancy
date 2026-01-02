<?php
session_start();
require "../../db.php";

$email = $_POST['email'];
$pass = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($q) === 1) {
    $u = mysqli_fetch_assoc($q);
    if (password_verify($pass, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        header("Location: /main/project/index.php");
        exit;
    }
}

$_SESSION['error'] = "Invalid login";
header("Location: login.php");
exit;
