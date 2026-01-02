<?php
require "../../db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    header("Location: register.php?error=Email already exists");
    exit;
}

mysqli_query($conn,
"INSERT INTO users (full_name,email,phone,password)
 VALUES ('$name','$email','$phone','$pass')");

header("Location: /main/project/auth/login/login.php");
exit;
