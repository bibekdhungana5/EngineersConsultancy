<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Consultancy Connect</title>
    <link rel="stylesheet" href="/main/project/style.css">
    <link rel="stylesheet" href="about.css">
</head>
<body>


<header class="header">
    <div class="container header-flex">
        <div class="logo">
            <img src="/main/project/images/logo.png">
            <span>Consultancy Connect</span>
        </div>

        <nav class="nav">
            <a href="/main/project/index.php">Home</a>
            <a href="/main/project/pages/explore/explore.php">Consultancies</a>
            <a href="/main/project/pages/about/about.php" class="active">About</a>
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


<section class="about container">
    <h1>Our Purpose</h1>
    <p>
        Consultancy Connect is dedicated to bridging the gap between individuals and approved
        engineering consultancies across the Kathmandu Valley. Our platform simplifies the
        search process, enabling users to easily find verified professionals for essential
        services like building plan preparation, structural design, and municipality approval
        support.
    </p>
    <p>
        We aim to foster transparency and reliability within the consultancy sector,
        ensuring every project starts on a solid foundation.
    </p>
</section>


<section class="how-it-works container">
    <h2>How It Works</h2>

    <div class="how-grid">
        <div class="how-card">
            <img src="/main/project/images/search.png">
            <h3>1. Find Consultancies</h3>
            <p>
                Easily search through a comprehensive directory of approved engineering
                consultancies based on municipality, service, and ratings.
            </p>
        </div>

        <div class="how-card">
            <img src="/main/project/images/view.png">
            <h3>2. View Profiles</h3>
            <p>
                Access detailed profiles, including services offered, contact information,
                project portfolios, and genuine client reviews.
            </p>
        </div>

        <div class="how-card">
            <img src="/main/project/images/request.png">
            <h3>3. Request Services</h3>
            <p>
                Directly contact or submit service requests to your chosen consultancy
                through our secure platform.
            </p>
        </div>
    </div>
</section>


<section class="contact container">
    <h2>Contact Us</h2>

    <div class="contact-card">
        <a href="https://www.bibekdhungana5.com.np/"><img src="/main/project/images/team.png" alt="Bibek Dhungana / Ujjal Giri"></a>

        <div class="contact-info">
             <p> Developed by Bibek Dhungana & Ujjal Giri</p>
            <p>
                Have questions or need assistance? Our support team is here to help.
                Reach out to us through the following channels:
            </p>
           
            <p>📧 info@consultancyconnect.com</p>
            <p>📞 +977-9849406272</p>
            <p>📍 Kathmandu, Nepal</p>
        </div>
    </div>
</section>


<section class="disclaimer container">
    <h2>Important Disclaimer</h2>
    <div class="disclaimer-box">
        <p>
            <strong>This platform does NOT provide construction services.</strong><br><br>
            Consultancy Connect acts solely as a directory and connecting platform for
            approved engineering consultancies. We do not directly engage in or offer
            construction, design, supervision, or any other engineering services.
            Users are solely responsible for vetting and engaging with consultancies
            found through our platform.
        </p>
    </div>
</section>


<footer class="footer">
    <div class="container footer-grid">
        <div>
            <h4>Consultancy Connect</h4>
            <p>
                Connecting you with approved engineering consultancies in Kathmandu Valley.
                Find verified services for building plans, structural design, and
                municipality approvals.
            </p>
        </div>

        <div>
            <h4>Company</h4>
            <a href="#">About Us</a>
            <a href="#">Contact</a>
        </div>

        <div>
            <h4>Services</h4>
            <a href="#">Building Plan</a>
            <a href="#">Structural Design</a>
            <a href="#">Municipality Approval</a>
        </div>

        <div>
            <h4>Legal</h4>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </div>

    <div class="copyright">
        © 2025 Consultancy Connect. All rights reserved.
    </div>
</footer>

</body>
</html>
