<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Consultancy Login</title>
<link rel="stylesheet" href="/main/project/style.css">
</head>
<body>

<?php include "../../includes/header.php"; ?>

<section class="section light">
<div class="container" style="max-width:420px">

<h2>Consultancy Login</h2>

<?php
if (isset($_SESSION['error'])) {
 echo "<p style='color:red'>".$_SESSION['error']."</p>";
 unset($_SESSION['error']);
}
?>

<form method="POST" action="consultancy_login.php">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button class="btn-primary">Login</button>
</form>
<hr style="margin:20px 0;">

    <div class="auth-links" style="display:flex; flex-direction:column; gap:10px;">

        
        <a class="btn-outline full-btn" href="/main/project/auth/login/login.php">
            User Login
        </a>

        <a class="btn-outline full-btn" href="/main/project/auth/consultancy-request/consultancy_register.php">
            Register as a Consultancy
        </a>

    
      
        <a class="btn-outline full-btn" href="/main/project/auth/admin-login/login.php">
            Admin Login
        </a>

    </div>

</div>
</section>

</body>
</html>
