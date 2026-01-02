<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register | Consultancy Connect</title>
    <link rel="stylesheet" href="/main/project/auth/auth.css">
</head>
<body>

<?php include "../../includes/header.php"; ?>

<section class="auth-section">
<div class="auth-card">

    <h2>Create Account</h2>
    <p class="subtitle">Join Consultancy Connect</p>

    <?php
    if (isset($_GET['error'])) {
        echo "<p style='color:red'>".$_GET['error']."</p>";
    }
    ?>

    <form method="POST" action="user_register.php">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn-primary full-btn">Register</button>
    </form>

    <!-- 🔹 EXTRA OPTIONS -->
    <hr style="margin:20px 0;">

    <div class="auth-links" style="display:flex; flex-direction:column; gap:10px;">

        <!-- User Login -->
        <a class="btn-outline full-btn" href="/main/project/auth/login/login.php">
            Already have an account? User Login
        </a>

        <!-- Consultancy Register -->
        <a class="btn-outline full-btn" href="/main/project/auth/consultancy-request/consultancy_register.php">
            Register as a Consultancy
        </a>

        <!-- Consultancy Login -->
        <a class="btn-outline full-btn" href="/main/project/auth/consultancy-login/login.php">
            Consultancy Login
        </a>

        <!-- Admin Login -->
        <a class="btn-outline full-btn" href="/main/project/auth/admin-login/login.php">
            Admin Login
        </a>

    </div>

</div>
</section>

</body>
</html>
