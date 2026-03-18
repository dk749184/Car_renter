<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/agency/login.php");
    exit;
}

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Email and password are required.";
    header("Location: /car_rental/agency/login.php");
    exit;
}

$db   = getDB();
$stmt = $db->prepare("SELECT id, agency_name, password FROM agencies WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$agency = $result->fetch_assoc();
$stmt->close();

if (!$agency || !password_verify($password, $agency['password'])) {
    $_SESSION['error'] = "Invalid email or password.";
    header("Location: /car_rental/agency/login.php");
    exit;
}

// Set session
$_SESSION['agency_id']   = $agency['id'];
$_SESSION['agency_name'] = $agency['agency_name'];

$_SESSION['success'] = "Welcome, " . $agency['agency_name'] . "!";
header("Location: /car_rental/agency/add_car.php");
exit;