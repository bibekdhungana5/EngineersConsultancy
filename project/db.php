<?php

$_servername = "localhost";
$_username = "root";
$_password = "";
$_dbname = "consultancy_connect_final";


$conn = mysqli_connect($_servername, $_username, $_password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$create_db = "CREATE DATABASE IF NOT EXISTS $_dbname 
              CHARACTER SET utf8mb4 
              COLLATE utf8mb4_unicode_ci";

if (mysqli_query($conn, $create_db)) {
  
    mysqli_select_db($conn, $_dbname);
    
    echo "<!-- Database '$_dbname' created/selected successfully -->";

  

    // 1. Users Table
    $users_table = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        address TEXT,
        profile_image VARCHAR(255) DEFAULT 'default.jpg',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $users_table);

    // 2. Admin Table
    $admin_table = "CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) DEFAULT 'Admin',
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $admin_table);

    // 3. Municipalities Table
    $municipalities_table = "CREATE TABLE IF NOT EXISTS municipalities (
        id INT AUTO_INCREMENT PRIMARY KEY,
        district VARCHAR(50) NOT NULL,
        municipality_name VARCHAR(100) NOT NULL,
        type VARCHAR(50),
        image VARCHAR(255) DEFAULT 'default.jpg',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $municipalities_table);

    // 4. Consultancies Table
    $consultancies_table = "CREATE TABLE IF NOT EXISTS consultancies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        consultancy_name VARCHAR(150) NOT NULL,
        owner_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        municipality VARCHAR(100) NOT NULL,
        address TEXT,
        services TEXT,
        license_number VARCHAR(50),
        license_document VARCHAR(255),
        profile_image VARCHAR(255) DEFAULT 'consultancy_default.jpg',
        description TEXT,
        google_map_iframe TEXT COMMENT 'Google Maps iframe code',
        rating DECIMAL(3,2) DEFAULT 0.00,
        total_reviews INT DEFAULT 0,
        status ENUM('pending','approved','rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $consultancies_table);

    // 5. Service Requests Table
    $service_requests_table = "CREATE TABLE IF NOT EXISTS service_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        consultancy_id INT NOT NULL,
        service_type VARCHAR(100) NOT NULL,
        project_title VARCHAR(200),
        project_description TEXT,
        project_location TEXT,
        municipality VARCHAR(100),
        budget DECIMAL(12,2),
        status ENUM('pending','accepted','in_progress','completed','cancelled') DEFAULT 'pending',
        requested_date DATE,
        completion_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $service_requests_table);

    // 6. Reviews Table
    $reviews_table = "CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        consultancy_id INT NOT NULL,
        service_request_id INT,
        rating INT CHECK (rating BETWEEN 1 AND 5),
        comment TEXT,
        admin_reply TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $reviews_table);

    // 7. Consultancy Requests Table
    $consultancy_requests_table = "CREATE TABLE IF NOT EXISTS consultancy_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        consultancy_id INT NOT NULL,
        user_name VARCHAR(100) NOT NULL,
        user_email VARCHAR(100) NOT NULL,
        user_phone VARCHAR(20),
        service_type VARCHAR(100) NOT NULL,
        message TEXT,
        status ENUM('pending','accepted','rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $consultancy_requests_table);

    
    // Default admin
    $check_admin = mysqli_query($conn, "SELECT id FROM admin WHERE email='admin@gmail.com'");
    if (mysqli_num_rows($check_admin) == 0) {
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO admin (name, email, password) VALUES ('Super Admin', 'admin@gmail.com', '$admin_password')");
        echo "<!-- Default admin created -->";
    }

    
    $check_muni = mysqli_query($conn, "SELECT id FROM municipalities LIMIT 1");
    if (mysqli_num_rows($check_muni) == 0) {
        $municipalities = [
           
            ['Kathmandu', 'Kathmandu Metropolitan City', 'Metropolitan'],
            ['Kathmandu', 'Budhanilkantha Municipality', 'Municipality'],
            ['Kathmandu', 'Chandragiri Municipality', 'Municipality'],
            ['Kathmandu', 'Tokha Municipality', 'Municipality'],
            ['Kathmandu', 'Kageshwari-Manohara Municipality', 'Municipality'],
            ['Kathmandu', 'Nagarjun Municipality', 'Municipality'],
            ['Kathmandu', 'Kirtipur Municipality', 'Municipality'],
            ['Kathmandu', 'Dakshinkali Municipality', 'Municipality'],
            ['Kathmandu', 'Shankharapur Municipality', 'Municipality'],
            ['Kathmandu', 'Tarakeshwar Municipality', 'Municipality'],
            
           
            ['Lalitpur', 'Lalitpur Metropolitan City', 'Metropolitan'],
            ['Lalitpur', 'Godawari Municipality', 'Municipality'],
            ['Lalitpur', 'Mahalaxmi Municipality', 'Municipality'],
            ['Lalitpur', 'Konjyoson Rural Municipality', 'Rural Municipality'],
            ['Lalitpur', 'Bagmati Rural Municipality', 'Rural Municipality'],
            ['Lalitpur', 'Mahankal Rural Municipality', 'Rural Municipality'],
            
         
            ['Bhaktapur', 'Bhaktapur Municipality', 'Municipality'],
            ['Bhaktapur', 'Madhyapur Thimi Municipality', 'Municipality'],
            ['Bhaktapur', 'Suryabinayak Municipality', 'Municipality'],
            ['Bhaktapur', 'Changunarayan Municipality', 'Municipality']
        ];

        foreach ($municipalities as $muni) {
            $district = mysqli_real_escape_string($conn, $muni[0]);
            $name = mysqli_real_escape_string($conn, $muni[1]);
            $type = mysqli_real_escape_string($conn, $muni[2]);
            mysqli_query($conn, "INSERT INTO municipalities (district, municipality_name, type) VALUES ('$district', '$name', '$type')");
        }
        echo "<!-- Municipalities inserted -->";
    }

  
    mysqli_set_charset($conn, "utf8mb4");

} else {
    die("Error creating database: " . mysqli_error($conn));
}
?>
