<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/agency/register.php");
    exit;
}

$agencyName      = trim($_POST['agency_name']      ?? '');
$email           = trim($_POST['email']            ?? '');
$phone           = trim($_POST['phone']            ?? '');
$address         = trim($_POST['address']          ?? '');
$password        = $_POST['password']              ?? '';
$confirmPassword = $_POST['confirm_password']      ?? '';

// Validation
if (empty($agencyName) || empty($email) || empty($phone) || 
    empty($address) || empty($password)) {
    $_SESSION['error'] = "All fields are required.";
    header("Location: /car_rental/agency/register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email address.";
    header("Location: /car_rental/agency/register.php");
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['error'] = "Password must be at least 6 characters.";
    header("Location: /car_rental/agency/register.php");
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: /car_rental/agency/register.php");
    exit;
}

$db = getDB();

// Check duplicate email
$stmt = $db->prepare("SELECT id FROM agencies WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "Email is already registered.";
    $stmt->close();
    header("Location: /car_rental/agency/register.php");
    exit;
}
$stmt->close();

// Insert agency
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = $db->prepare("
    INSERT INTO agencies (agency_name, email, phone, address, password)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("sssss", $agencyName, $email, $phone, $address, $hashedPassword);

if ($stmt->execute()) {
    $_SESSION['success'] = "Agency registered successfully! Please login.";
    $stmt->close();
    header("Location: /car_rental/agency/login.php");
} else {
    $_SESSION['error'] = "Registration failed. Please try again.";
    $stmt->close();
    header("Location: /car_rental/agency/register.php");
}
exit;