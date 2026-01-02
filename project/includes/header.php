<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<header class="header">
    <div class="container header-flex">
        <div class="logo">
            <img src="/main/project/images/logo.png" alt="Logo">
            <span>Consultancy Connect</span>
        </div>

        <nav class="nav">
            <a href="/main/project/index.php">Home</a>
            <a href="/main/project/pages/explore/explore.php">Consultancies</a>
            <a href="/main/project/pages/about/about.php">About</a>
        </nav>

        <div class="auth">
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a class="btn-outline" href="/main/project/dashboard.php">Dashboard</a>
                <a class="btn-primary" href="/main/project/auth/logout.php">Logout</a>
            <?php } else { ?>
                <a class="btn-outline" href="/main/project/auth/login/login.php">Login</a>
                <a class="btn-primary" href="/main/project/auth/register-user/register.php">Register</a>
            <?php } ?>
        </div>
    </div>
</header>
