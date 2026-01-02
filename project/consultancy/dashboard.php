<?php
session_start();
require "../db.php";


if (!isset($_SESSION['consultancy_id'])) {
    header("Location: /main/project/auth/consultancy-login/login.php");
    exit;
}

$consultancy_id = (int)$_SESSION['consultancy_id'];
$consultancy = $conn->query("SELECT * FROM consultancies WHERE id=$consultancy_id")->fetch_assoc();


if (isset($_GET['action'], $_GET['request_id'])) {
    $request_id = (int)$_GET['request_id'];
    if ($_GET['action'] === 'accept') {
        $conn->query("UPDATE consultancy_requests SET status='accepted' WHERE id=$request_id");
    } elseif ($_GET['action'] === 'reject') {
        $conn->query("UPDATE consultancy_requests SET status='rejected' WHERE id=$request_id");
    } elseif ($_GET['action'] === 'delete') {
        $conn->query("DELETE FROM consultancy_requests WHERE id=$request_id");
    }
    header("Location: dashboard.php");
    exit;
}


$totalRequests = $conn->query("SELECT id FROM consultancy_requests WHERE consultancy_id=$consultancy_id")->num_rows;
$pendingRequests = $conn->query("SELECT id FROM consultancy_requests WHERE consultancy_id=$consultancy_id AND status='pending'")->num_rows;
$acceptedRequests = $conn->query("SELECT id FROM consultancy_requests WHERE consultancy_id=$consultancy_id AND status='accepted'")->num_rows;
$rejectedRequests = $conn->query("SELECT id FROM consultancy_requests WHERE consultancy_id=$consultancy_id AND status='rejected'")->num_rows;


$requests = $conn->query("SELECT * FROM consultancy_requests WHERE consultancy_id=$consultancy_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consultancy Dashboard | <?= htmlspecialchars($consultancy['consultancy_name']) ?></title>
    <link rel="stylesheet" href="./consultancy-dashboard.css">
</head>
<body>


<header class="header">
    <div class="container header-flex">
        <div class="logo">
            <span>Consultancy Connect - <?= htmlspecialchars($consultancy['consultancy_name']) ?></span>
        </div>
        <div class="profile">
            <a href="/main/project/auth/logout.php">Logout</a>
        </div>
    </div>
</header>

<div class="admin-layout">

   
    <aside class="sidebar">
        <div class="profile-sidebar" style="text-align:center; margin-bottom:20px;">
            <img src="/main/project/uploads/<?= htmlspecialchars($consultancy['profile_image']) ?>" alt="Profile" style="width:80px; height:80px; border-radius:50%; margin-bottom:10px;">
            <h3><?= htmlspecialchars($consultancy['consultancy_name']) ?></h3>
        </div>
        <a class="active">Dashboard</a>
        <a class="logout" href="/main/project/auth/logout.php">Logout</a>
    </aside>

    
    <main class="admin-content">

        <h1>Consultancy Dashboard</h1>

       
        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Requests</p>
                <h2><?= $totalRequests ?></h2>
            </div>

            <div class="stat-card">
                <p>Pending Requests</p>
                <h2><?= $pendingRequests ?></h2>
            </div>

            <div class="stat-card">
                <p>Accepted Requests</p>
                <h2><?= $acceptedRequests ?></h2>
            </div>

            <div class="stat-card">
                <p>Rejected Requests</p>
                <h2><?= $rejectedRequests ?></h2>
            </div>
        </div>

       
        <section class="section">
            <h2>User Requests</h2>

            <table border="1" cellpadding="10" width="100%">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Service</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($requests->num_rows > 0): ?>
                    <?php while ($row = $requests->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= htmlspecialchars($row['user_email']) ?></td>
                            <td><?= htmlspecialchars($row['user_phone']) ?></td>
                            <td><?= htmlspecialchars($row['service_type']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                            <td><?= ucfirst($row['status']) ?></td>
                            <td>
                                <a class="btn btn-approve" href="?action=accept&request_id=<?= (int)$row['id'] ?>">Accept</a>
                                <a class="btn btn-reject" href="?action=reject&request_id=<?= (int)$row['id'] ?>">Reject</a>
                                <a class="btn btn-delete" href="?action=delete&request_id=<?= (int)$row['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">No user requests yet</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </section>

    </main>
</div>

<footer class="footer">
    <p>© 2025 Consultancy Connect</p>
</footer>

</body>
</html>
