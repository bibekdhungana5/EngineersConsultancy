<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consultancy Registration</title>
    <link rel="stylesheet" href="/main/project/style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "../../includes/header.php"; ?>

<section class="section light">
    <div class="container" style="max-width: 750px;">

        <h2>Register Consultancy</h2>
        <p>Admin approval required before login</p>

        <?php
        if (isset($_GET['msg'])) echo "<p style='color:green'>Application submitted successfully</p>";
        if (isset($_GET['error'])) echo "<p style='color:red'>Something went wrong</p>";
        ?>

        <form method="POST"
              action="consultancy_register.php"
              enctype="multipart/form-data">

            <input type="text" name="consultancy_name" placeholder="Consultancy Name" required>
            <input type="text" name="owner_name" placeholder="Owner / Engineer Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="phone" placeholder="Phone" required>

            <select name="municipality" required>
                <option value="">Select Municipality</option>
                 <!-- Kathmandu District -->
                <option>Kathmandu Metropolitan City</option>
                <option>Budhanilkantha Municipality</option>
                <option>Chandragiri Municipality</option>
                <option>Tokha Municipality</option>
                <option>Kageshwari-Manohara Municipality</option>
                <option>Nagarjun Municipality</option>
                <option>Kirtipur Municipality</option>
                <option>Dakshinkali Municipality</option>
                <option>Shankharapur Municipality</option>

                <!-- Lalitpur District -->
                <option>Lalitpur Metropolitan City</option>
                <option>Godawari Municipality</option>
                <option>Mahalaxmi Municipality</option>
                <option>Konjyoson Rural Municipality</option>
                <option>Bagmati Rural Municipality</option>
                <option>Mahankal Rural Municipality</option>

                <!-- Bhaktapur District -->
                <option>Bhaktapur Municipality</option>
                <option>Madhyapur Thimi Municipality</option>
                <option>Suryabinayak Municipality</option>
                <option>Changunarayan Municipality</option>

              
            </select>

            <textarea name="address" placeholder="Office Address" required></textarea>

            <label>Services</label>
            <label><input type="checkbox" name="services[]" value="Building Plan"> Building Plan</label>
            <label><input type="checkbox" name="services[]" value="Structural Design"> Structural Design</label>
            <label><input type="checkbox" name="services[]" value="Municipality Approval"> Municipality Approval</label>
            <label><input type="checkbox" name="services[]" value="Site Supervision"> Site Supervision</label>

            </br>

            <input type="text" name="license_number" placeholder="License Number" required>

            <label>License Document (PDF)</label>
            <input type="file" name="license_document" accept=".pdf" required>

            <label>Profile Image</label>
            <input type="file" name="profile_image" accept="image/*">

            <textarea name="description" placeholder="About consultancy"></textarea>

            <textarea name="google_map_iframe"
                placeholder="Paste Google Map iframe"></textarea>

            <button class="btn-primary">Submit Application</button>
        </form>

        <hr style="margin:20px 0;">

        <div class="auth-links" style="display:flex; flex-direction:column; gap:10px;">
          
            <a class="btn-outline full-btn" href="/main/project/auth/login/login.php">
                User Login
            </a>

        
            <a class="btn-outline full-btn" href="/main/project/auth/consultancy-login/login.php">
                Consultancy Login
            </a>

        
            <a class="btn-outline full-btn" href="/main/project/auth/admin-login/login.php">
                Admin Login
            </a>
        </div>

    </div>
</section>

</body>
</html>
