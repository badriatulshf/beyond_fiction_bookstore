<?php
$servername = "lrgs.ftsm.ukm.my";
$username = "a201648";
$password = "tinyyellowgoat";
$dbname = "a201648";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to authenticate users using SHA1
function authenticate_user($email, $password) {
    global $conn;
    $hashed_password = sha1($password); // Convert entered password to SHA1 hash
    $stmt = $conn->prepare("SELECT fld_staff_id, password_hash, user_level FROM tbl_staffs_a201648_pt2 WHERE fld_staff_email = ? AND password_hash = ?");
    $stmt->execute([$email, $hashed_password]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to register a new staff with SHA1 hashed password
function register_staff($name, $email, $password, $user_level) {
    global $conn;
    $hashed_password = sha1($password);
    $stmt = $conn->prepare("INSERT INTO tbl_staffs_a201648_pt2 (fld_staff_fname, fld_staff_email, password_hash, user_level) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$name, $email, $hashed_password, $user_level]);
}

// Function to check access based on user level
function checkAccess($allowedRoles = []) {
    if (!isset($_SESSION['user_level']) || !in_array($_SESSION['user_level'], $allowedRoles)) {
        echo "<script>alert('Access denied. You do not have permission to view this page.');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    }
}



?>
