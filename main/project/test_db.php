<?php

require_once 'db.php';

echo "<h2>Database Test</h2>";
echo "<p>Connected to database: <strong>consultancy_connect_final</strong></p>";


$tables = ['users', 'admin', 'municipalities', 'consultancies', 'service_requests', 'reviews'];
echo "<h3>Tables Created:</h3><ul>";

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "<li><span style='color:green'>✓</span> $table table exists</li>";
    } else {
        echo "<li><span style='color:red'>✗</span> $table table missing</li>";
    }
}
echo "</ul>";


$admin_check = mysqli_query($conn, "SELECT * FROM admin WHERE email='admin@gmail.com'");
if (mysqli_num_rows($admin_check) > 0) {
    echo "<p><span style='color:green'>✓</span> Admin user exists (admin@gmail.com / admin123)</p>";
} else {
    echo "<p><span style='color:red'>✗</span> Admin user not found</p>";
}


$muni_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM municipalities");
$count = mysqli_fetch_assoc($muni_count);
echo "<p><span style='color:green'>✓</span> Municipalities in database: {$count['count']}</p>";

echo "<h3>Database is ready! You can now:</h3>";
echo "<ol>
<li>Run your existing code</li>
<li>Database will auto-create if not exists</li>
<li>Use the new field: <code>google_map_iframe</code> for Google Maps</li>
<li>Use the new field: <code>profile_image</code> for consultancy images</li>
<li>Rating system is built-in</li>
</ol>";

echo "<p><a href='index.php'>Go to Home Page</a></p>";
?>