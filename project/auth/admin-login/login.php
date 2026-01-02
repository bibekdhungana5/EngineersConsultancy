<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Consultancy Connect</title>
    <link rel="stylesheet" href="/main/project/style.css">
</head>
<body>

<?php include "../../includes/header.php"; ?>

<section class="section light">
    <div class="container" style="max-width:420px">

        <h2>Admin Login</h2>
        <p>Authorized access only</p>

        <?php
        if (isset($_SESSION['error'])) {
            echo "<p style='color:red'>".$_SESSION['error']."</p>";
            unset($_SESSION['error']);
        }
        ?>

        <form method="POST" action="admin_login.php">
            <input type="email" name="email" placeholder="Admin Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button class="btn-primary">Login</button>
        </form>

         <hr style="margin:20px 0;">

        <div class="auth-links" style="display:flex; flex-direction:column; gap:10px;">
            
            <a class="btn-outline full-btn" href="/main/project/auth/login/login.php">
                User Login
            </a>

          
            <a class="btn-outline full-btn" href="/main/project/auth/consultancy-login/login.php">
                Consultancy Login
            </a>

          
            <a class="btn-outline full-btn" href="/main/project/auth/consultancy-request/consultancy_register.php">
                Register as Consultancy
            </a>
        </div>
       

    </div>
</section>

</body>
</html>
