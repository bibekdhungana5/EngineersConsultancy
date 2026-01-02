<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Consultancy Connect</title>
    <link rel="stylesheet" href="/main/project/auth/auth.css">
</head>
<body>

<?php include "../../includes/header.php"; ?>

<section class="auth-section">
<div class="auth-card">

    <h2>User Login</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<p style='color:red'>".$_SESSION['error']."</p>";
        unset($_SESSION['error']);
    }
    ?>

    <form method="POST" action="user_login.php">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn-primary full-btn">Login</button>
    </form>

   
    <hr style="margin:20px 0;">

    <div class="auth-links" style="display:flex; flex-direction:column; gap:10px;">

     
        <a class="btn-outline full-btn" href="/main/project/auth/register-user/register.php">
            Create User Account
        </a>

     
        <a class="btn-outline full-btn" href="/main/project/auth/consultancy-login/login.php">
            Consultancy Login
        </a>

        
        <a class="btn-outline full-btn" href="/main/project/auth/admin-login/login.php">
            Admin Login
        </a>

    </div>

</div>
</section>

</body>
</html>
