<?php
session_start();
require "../db.php";

// ===================== AUTH CHECK =====================
if (!isset($_SESSION['admin_id'])) {
    header("Location: /main/project/auth/admin-login/login.php");
    exit;
}

// ===================== ACTIONS (APPROVE/REJECT) =====================
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($_GET['action'] === 'approve') {
        $conn->query("UPDATE consultancies SET status='approved' WHERE id=$id");
    }

    if ($_GET['action'] === 'reject') {
        $conn->query("UPDATE consultancies SET status='rejected' WHERE id=$id");
    }

    header("Location: dashboard.php");
    exit;
}

// ===================== FETCH STATS =====================
$totalUsers = $conn->query("SELECT id FROM users")->num_rows;
$totalConsultancies = $conn->query("SELECT id FROM consultancies")->num_rows;
$pendingApprovals = $conn->query("SELECT id FROM consultancies WHERE status='pending'")->num_rows;

// ===================== FETCH PENDING APPLICATIONS =====================
$applications = $conn->query("SELECT * FROM consultancies WHERE status='pending' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Consultancy Connect</title>
    <link rel="stylesheet" href="/main/project/admin/admin-style.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="container header-flex">
        <div class="logo">
            <span>Consultancy Connect - Admin</span>
        </div>
        <div class="profile">
            <a href="/main/project/auth/logout.php">Logout</a>
        </div>
    </div>
</header>

<div class="admin-layout">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">
        <a class="active">Dashboard</a>
        <a href="#applications">Consultancy Applications</a>
        <a href="#approved">Approved Consultancies</a>
        <a href="#users">Users</a>
        <a class="logout" href="/main/project/auth/logout.php">Logout</a>
    </aside>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="admin-content">

        <h1>Admin Dashboard</h1>

        <!-- ================= STATS ================= -->
        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Users</p>
                <h2><?= $totalUsers ?></h2>
            </div>

            <div class="stat-card">
                <p>Total Consultancies</p>
                <h2><?= $totalConsultancies ?></h2>
            </div>

            <div class="stat-card">
                <p>Pending Approvals</p>
                <h2><?= $pendingApprovals ?></h2>
            </div>
        </div>

        <!-- ================= PENDING APPLICATIONS ================= -->
        <section class="section" id="applications">
            <h2>Pending Consultancy Applications</h2>

            <table border="1" cellpadding="10" width="100%">
                <thead>
                    <tr>
                        <th>Consultancy</th>
                        <th>Owner</th>
                        <th>Municipality</th>
                        <th>Services</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($applications->num_rows > 0): ?>
                    <?php while ($row = $applications->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['consultancy_name']) ?></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= htmlspecialchars($row['municipality']) ?></td>
                            <td><?= htmlspecialchars($row['services']) ?></td>
                            <td>
                                <?php if (!empty($row['license_document'])): ?>
                                    <a href="/main/project/uploads/<?= htmlspecialchars($row['license_document']) ?>" target="_blank">
                                        View
                                    </a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td><?= ucfirst($row['status']) ?></td>
                            <td>
                                <a class="btn btn-approve" href="?action=approve&id=<?= (int)$row['id'] ?>">Approve</a>
                                <a class="btn btn-reject" href="?action=reject&id=<?= (int)$row['id'] ?>">Reject</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No pending applications</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </section>

    </main>
</div>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <p>© 2025 Consultancy Connect</p>
</footer>

</body>
</html>
