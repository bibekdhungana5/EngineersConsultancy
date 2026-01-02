<?php
session_start();
require "../../db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$q = mysqli_query($conn,
 "SELECT * FROM consultancies
  WHERE email='$email' AND status='approved'");

if (mysqli_num_rows($q) === 1) {
 $c = mysqli_fetch_assoc($q);
 if (password_verify($password, $c['password'])) {
   $_SESSION['consultancy_id'] = $c['id'];
   header("Location: /main/project/consultancy/dashboard.php");
   exit;
 }
}

$_SESSION['error'] = "Invalid login or not approved";
header("Location: login.php");
exit;
