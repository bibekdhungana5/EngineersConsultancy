<?php
session_start();
require_once "../../db.php";

/* ================= FILTERS ================= */
$municipality = $_GET['municipality'] ?? '';
$service      = $_GET['service'] ?? '';
$rating       = $_GET['rating'] ?? '';

$where = "WHERE status='approved'";

if ($municipality != '') {
    $municipality = mysqli_real_escape_string($conn, $municipality);
    $where .= " AND municipality='$municipality'";
}

if ($service != '') {
    $service = mysqli_real_escape_string($conn, $service);
    $where .= " AND services LIKE '%$service%'";
}

if ($rating != '') {
    $rating = (float)$rating;
    $where .= " AND rating >= $rating";
}

/* ================= FETCH CONSULTANCIES ================= */
$consultancies = mysqli_query(
    $conn,
    "SELECT id, consultancy_name, municipality, description, services, rating, profile_image
     FROM consultancies
     $where
     ORDER BY rating DESC"
);

/* ================= MUNICIPALITIES ================= */
$municipalities = mysqli_query(
    $conn,
    "SELECT DISTINCT municipality_name FROM municipalities ORDER BY municipality_name"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Explore Engineering Consultancies</title>
    <link rel="stylesheet" href="/main/project/style.css">
    <link rel="stylesheet" href="explore.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="container header-flex">
        <div class="logo">
            <img src="/main/project/images/logo.png">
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

<!-- ================= EXPLORE ================= -->
<section class="explore container">

    <h1>Explore Engineering Consultancies</h1>

    <!-- FILTERS -->
    <form class="filters" method="GET">
        <select name="municipality">
            <option value="">All Municipalities</option>
            <?php while ($m = mysqli_fetch_assoc($municipalities)) { ?>
                <option value="<?= $m['municipality_name']; ?>"
                    <?= ($municipality == $m['municipality_name']) ? 'selected' : '' ?>>
                    <?= $m['municipality_name']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="service">
            <option value="">All Services</option>
            <option value="Building Plan">Building Plan</option>
            <option value="Structural Design">Structural Design</option>
            <option value="Municipality Approval">Municipality Approval</option>
            <option value="Site Supervision">Site Supervision</option>
        </select>

        <select name="rating">
            <option value="">Any Rating</option>
            <option value="4">4+ Stars</option>
            <option value="3">3+ Stars</option>
        </select>

        <button class="btn-primary">Filter</button>
    </form>

    <!-- CONSULTANCY GRID -->
    <div class="explore-grid">
        <?php while ($c = mysqli_fetch_assoc($consultancies)) { ?>
            <div class="explore-card">

                <img src="/main/project/uploads/<?= $c['profile_image']; ?>">

                <h3><?= htmlspecialchars($c['consultancy_name']); ?></h3>
                <p class="muted"><?= htmlspecialchars($c['municipality']); ?></p>

                <p class="desc">
                    <?= substr(strip_tags($c['description']), 0, 120); ?>...
                </p>

                <div class="tags">
                    <?php foreach (explode(",", $c['services']) as $s) { ?>
                        <span><?= trim($s); ?></span>
                    <?php } ?>
                </div>

                <div class="rating">
                    ⭐ <?= number_format($c['rating'],1); ?>
                </div>

                <a class="btn-primary full"
                   href="/main/project/pages/profile/profile.php?id=<?= $c['id']; ?>">
                    View Profile
                </a>
            </div>
        <?php } ?>
    </div>

</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="container footer-grid">
        <div>
            <h4>Consultancy Connect</h4>
            <p>Connecting you with approved engineering consultancies in Kathmandu Valley.</p>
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
</footer>

</body>
</html>
