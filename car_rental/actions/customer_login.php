<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/customer/login.php");
    exit;
}

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Email and password are required.";
    header("Location: /car_rental/customer/login.php");
    exit;
}

$db   = getDB();
$stmt = $db->prepare("SELECT id, full_name, password FROM customers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result   = $stmt->get_result();
$customer = $result->fetch_assoc();
$stmt->close();

if (!$customer || !password_verify($password, $customer['password'])) {
    $_SESSION['error'] = "Invalid email or password.";
    header("Location: /car_rental/customer/login.php");
    exit;
}

// Set session
$_SESSION['customer_id']   = $customer['id'];
$_SESSION['customer_name'] = $customer['full_name'];

$_SESSION['success'] = "Welcome back, " . $customer['full_name'] . "!";
header("Location: /car_rental/cars/available.php");
exit;