<?php
session_start();
require_once "../../db.php";

/* ================= GET CONSULTANCY ================= */
if (!isset($_GET['id'])) {
    die("Consultancy not found.");
}

$consultancy_id = (int) $_GET['id'];

$q = mysqli_query(
    $conn,
    "SELECT * FROM consultancies 
     WHERE id = $consultancy_id AND status='approved'"
);

if (mysqli_num_rows($q) == 0) {
    die("Consultancy not found.");
}

$c = mysqli_fetch_assoc($q);

/* ================= HANDLE REQUEST ================= */
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 🔐 backend protection
    if (!isset($_SESSION['user_id'])) {
        $error = "Please login to request service.";
    } else {

        $user_id = $_SESSION['user_id'];

        $user = mysqli_fetch_assoc(
            mysqli_query($conn, "SELECT full_name, email, phone FROM users WHERE id=$user_id")
        );

        $service = mysqli_real_escape_string($conn, $_POST['service_type']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $insert = mysqli_query(
            $conn,
            "INSERT INTO consultancy_requests
            (consultancy_id, user_name, user_email, user_phone, service_type, message)
            VALUES
            (
                $consultancy_id,
                '{$user['full_name']}',
                '{$user['email']}',
                '{$user['phone']}',
                '$service',
                '$message'
            )"
        );

        if ($insert) {
            $success = "Service request sent successfully.";
        } else {
            $error = "Something went wrong.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($c['consultancy_name']); ?></title>
    <link rel="stylesheet" href="/main/project/style.css">
    <link rel="stylesheet" href="profile.css">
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

<!-- ================= PROFILE ================= -->
<section class="profile container">

    <div class="profile-header">
        <img src="/main/project/uploads/<?= $c['profile_image']; ?>">
        <div>
            <h1><?= htmlspecialchars($c['consultancy_name']); ?></h1>
            <p><?= htmlspecialchars($c['address']); ?></p>
            <div class="rating">⭐ <?= number_format($c['rating'],1); ?> (<?= $c['total_reviews']; ?>)</div>
        </div>
    </div>

    <div class="profile-tags">
        <?php foreach (explode(",", $c['services']) as $s) { ?>
            <span><?= trim($s); ?></span>
        <?php } ?>
    </div>

    <div class="profile-grid">

        <div class="profile-left">
            <h3>About</h3>
            <p><?= nl2br(htmlspecialchars($c['description'])); ?></p>

            <h3>Location</h3>
            <?= $c['google_map_iframe']; ?>
        </div>

        <div class="profile-right">
            <h3>Quick Contact</h3>
            <p>📞 <?= $c['phone']; ?></p>
            <p>📧 <?= $c['email']; ?></p>

            <button onclick="openRequest()" class="btn-primary full">
                Request Service
            </button>

            <?php if ($success) echo "<p class='success'>$success</p>"; ?>
            <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        </div>
    </div>

    <!-- ================= REQUEST MODAL ================= -->
    <div class="modal" id="requestModal">
        <div class="modal-box">

            <?php if (!isset($_SESSION['user_id'])) { ?>

                <h3>Login Required</h3>
                <p>Please login to request service.</p>
                <a href="/main/project/auth/login/login.php" class="btn-primary full">Login</a>

            <?php } else { ?>

                <form method="POST">
                    <h3>Request Service</h3>

                    <select name="service_type" required>
                        <option value="">Select Service</option>
                        <?php foreach (explode(",", $c['services']) as $s) { ?>
                            <option value="<?= trim($s); ?>"><?= trim($s); ?></option>
                        <?php } ?>
                    </select>

                    <textarea name="message" placeholder="Project details" required></textarea>

                    <button class="btn-primary full">Send Request</button>
                </form>

            <?php } ?>

            <button onclick="closeRequest()" class="close">✖</button>
        </div>
    </div>

  
    <div class="reviews">
        <h3>Ratings & Reviews</h3>
        <p class="coming">🚧 Coming soon</p>
    </div>

</section>

<script>
function openRequest() {
    document.getElementById('requestModal').style.display = 'flex';
}
function closeRequest() {
    document.getElementById('requestModal').style.display = 'none';
}
</script>

</body>
</html>
