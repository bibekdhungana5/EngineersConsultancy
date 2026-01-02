<?php
session_start();
require_once "db.php";


$municipalities = mysqli_query(
    $conn,
    "SELECT municipality_name, image FROM municipalities ORDER BY municipality_name ASC"
);


/* ================= FETCH TOP APPROVED CONSULTANCIES ================= */
$consultancies = mysqli_query(
    $conn,
    "SELECT id, consultancy_name, municipality, services, rating, total_reviews, profile_image
     FROM consultancies
     WHERE status = 'approved'
     ORDER BY rating DESC
     LIMIT 6"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consultancy Connect</title>
    <link rel="stylesheet" href="/main/project/style.css">
</head>
<body>

<!-- ================= HEADER ================= -->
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

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="container">
        <h1>Find Approved Engineering Consultancies Near You</h1>
        <p>Search verified consultancies for building plan (Naksa), design, and municipality approval</p>

        <form class="hero-search" method="GET" action="/main/project/pages/explore/explore.php">
            <select name="municipality">
                <option value="">Select Municipality</option>
                <?php
                mysqli_data_seek($municipalities, 0);
                while ($m = mysqli_fetch_assoc($municipalities)) { ?>
                    <option value="<?= htmlspecialchars($m['municipality_name']); ?>">
                        <?= htmlspecialchars($m['municipality_name']); ?>
                    </option>
                <?php } ?>
            </select>

            <select name="service">
                <option value="">Select Service</option>
                <option value="Building Plan">Building Plan (Naksa)</option>
                <option value="Structural Design">Structural Design</option>
                <option value="Municipality Approval">Municipality Approval</option>
                <option value="Site Supervision">Site Supervision</option>
            </select>

            <button class="btn-primary">Search Consultancies</button>
        </form>
    </div>
</section>


<section class="section">
    <div class="container">
        <h2>Top Approved Consultancies</h2>

        <div class="consultancy-grid">
            <?php while ($c = mysqli_fetch_assoc($consultancies)) { ?>
                <div class="consultancy-card">
                    <img src="/main/project/uploads/<?= htmlspecialchars($c['profile_image']); ?>" alt="">
                    <h3><?= htmlspecialchars($c['consultancy_name']); ?></h3>
                    <p><?= htmlspecialchars($c['municipality']); ?></p>

                    <div class="tags">
                        <?php
                        $services = explode(",", $c['services']);
                        foreach ($services as $s) {
                            echo "<span>" . htmlspecialchars(trim($s)) . "</span>";
                        }
                        ?>
                    </div>

                    <div class="rating">
                        ⭐ <?= number_format($c['rating'], 1); ?>
                        (<?= (int)$c['total_reviews']; ?> reviews)
                    </div>

                    <a class="btn-outline small"
                       href="/main/project/pages/profile/profile.php?id=<?= (int)$c['id']; ?>">
                        View Profile
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>


<section class="section light">
    <div class="container">
        <h2>Browse by Municipality</h2>

        <div class="municipality-grid">
            <?php
            mysqli_data_seek($municipalities, 0);
            while ($m = mysqli_fetch_assoc($municipalities)) { ?>
                <div class="municipality-card">
<img src="/main/project/uploads/municipalities/<?= htmlspecialchars($m['image']); ?>" 
     alt="<?= htmlspecialchars($m['municipality_name']); ?>">
                    <h4><?= htmlspecialchars($m['municipality_name']); ?></h4>
                    <a href="/main/project/pages/explore/explore.php?municipality=<?= urlencode($m['municipality_name']); ?>">
                        View approved consultancies
                    </a>
                </div>
            <?php } ?>
        </div>

        <a class="btn-primary center-btn"
           href="/main/project/pages/explore/explore.php">
            Explore All Consultancies
        </a>
    </div>
</section>


<section class="section">
    <div class="container">
        <h2>Services</h2>

        <div class="services-grid">
            <div class="service-card">
                <h4>Building Plan (Naksa)</h4>
                <p>Expert planning and architectural design</p>
            </div>
            <div class="service-card">
                <h4>Structural Design</h4>
                <p>Safe and earthquake-resistant structures</p>
            </div>
            <div class="service-card">
                <h4>Municipality Approval</h4>
                <p>Fast and verified approval support</p>
            </div>
            <div class="service-card">
                <h4>Site Supervision</h4>
                <p>Construction quality monitoring</p>
            </div>
        </div>
    </div>
</section>


<footer class="footer">
    <div class="container footer-grid">
        <div>
            <h4>Consultancy Connect</h4>
            <p>Connecting you with approved engineering consultancies across Nepal.</p>
        </div>

        <div>
            <h4>Company</h4>
            <a href="/main/project/pages/about/about.php">About Us</a>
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

    <p class="copyright">
        © 2025 Consultancy Connect. All rights reserved.
    </p>
</footer>

</body>
</html>
