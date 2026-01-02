<?php
require "../../db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}


$name            = $_POST['consultancy_name'] ?? '';
$owner           = $_POST['owner_name'] ?? '';
$email           = $_POST['email'] ?? '';
$phone           = $_POST['phone'] ?? '';
$municipality    = $_POST['municipality'] ?? '';
$address         = $_POST['address'] ?? '';
$license_number  = $_POST['license_number'] ?? '';
$description     = $_POST['description'] ?? '';
$map             = $_POST['google_map_iframe'] ?? '';
$password        = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);


$services = '';
if (!empty($_POST['services']) && is_array($_POST['services'])) {
    $services = implode(", ", $_POST['services']);
}


$license = '';
if (!empty($_FILES['license_document']['name'])) {
    $license = time() . "_" . $_FILES['license_document']['name'];
    move_uploaded_file(
        $_FILES['license_document']['tmp_name'],
        "../../uploads/licenses/" . $license
    );
}


$profile = "default.png";
if (!empty($_FILES['profile_image']['name'])) {
    $profile = time() . "_" . $_FILES['profile_image']['name'];
    move_uploaded_file(
        $_FILES['profile_image']['tmp_name'],
        "../../uploads/" . $profile
    );
}


if ($name === '' || $email === '' || $password === '') {
    header("Location: register.php?error=missing");
    exit;
}


$check = mysqli_query($conn,
    "SELECT id FROM consultancies WHERE email='$email'"
);

if (mysqli_num_rows($check) > 0) {
    header("Location: register.php?error=email");
    exit;
}


mysqli_query($conn,
"INSERT INTO consultancies (
 consultancy_name, owner_name, email, password, phone,
 municipality, address, services,
 license_number, license_document, profile_image,
 description, google_map_iframe, status
) VALUES (
 '$name','$owner','$email','$password','$phone',
 '$municipality','$address','$services',
 '$license_number','$license','$profile',
 '$description','$map','pending'
)");

header("Location: register.php?msg=success");
exit;
