<?php
session_start();
require_once '../config/db.php';

// Only agency allowed
if (!isset($_SESSION['agency_id'])) {
    $_SESSION['error'] = "Unauthorized access.";
    header("Location: /car_rental/agency/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/agency/add_car.php");
    exit;
}

$agencyId       = $_SESSION['agency_id'];
$vehicleModel   = trim($_POST['vehicle_model']   ?? '');
$vehicleNumber  = trim($_POST['vehicle_number']  ?? '');
$seatingCap     = (int)($_POST['seating_capacity'] ?? 0);
$rentPerDay     = (float)($_POST['rent_per_day']   ?? 0);

// Validation
if (empty($vehicleModel) || empty($vehicleNumber) || 
    $seatingCap <= 0 || $rentPerDay <= 0) {
    $_SESSION['error'] = "All fields are required and must be valid.";
    header("Location: /car_rental/agency/add_car.php");
    exit;
}

$db = getDB();

// Check duplicate vehicle number
$stmt = $db->prepare("SELECT id FROM cars WHERE vehicle_number = ?");
$stmt->bind_param("s", $vehicleNumber);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "A car with this vehicle number already exists.";
    $stmt->close();
    header("Location: /car_rental/agency/add_car.php");
    exit;
}
$stmt->close();

// Insert car
$stmt = $db->prepare("
    INSERT INTO cars (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("issid", $agencyId, $vehicleModel, $vehicleNumber, $seatingCap, $rentPerDay);

if ($stmt->execute()) {
    $_SESSION['success'] = "Car added successfully!";
} else {
    $_SESSION['error'] = "Failed to add car. Please try again.";
}
$stmt->close();

header("Location: /car_rental/agency/add_car.php");
exit;