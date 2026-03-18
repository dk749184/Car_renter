<?php
session_start();
require_once '../config/db.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/customer/register.php");
    exit;
}

// Sanitize inputs
$fullName        = trim($_POST['full_name']        ?? '');
$email           = trim($_POST['email']            ?? '');
$phone           = trim($_POST['phone']            ?? '');
$password        = $_POST['password']              ?? '';
$confirmPassword = $_POST['confirm_password']      ?? '';

// Validation
if (empty($fullName) || empty($email) || empty($phone) || empty($password)) {
    $_SESSION['error'] = "All fields are required.";
    header("Location: /car_rental/customer/register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email address.";
    header("Location: /car_rental/customer/register.php");
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['error'] = "Password must be at least 6 characters.";
    header("Location: /car_rental/customer/register.php");
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: /car_rental/customer/register.php");
    exit;
}

$db = getDB();

// Check if email already exists
$stmt = $db->prepare("SELECT id FROM customers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "Email is already registered.";
    $stmt->close();
    header("Location: /car_rental/customer/register.php");
    exit;
}
$stmt->close();

// Hash password & insert
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = $db->prepare("
    INSERT INTO customers (full_name, email, phone, password) 
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("ssss", $fullName, $email, $phone, $hashedPassword);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful! Please login.";
    $stmt->close();
    header("Location: /car_rental/customer/login.php");
} else {
    $_SESSION['error'] = "Registration failed. Please try again.";
    $stmt->close();
    header("Location: /car_rental/customer/register.php");
}
exit;