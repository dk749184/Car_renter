<?php
session_start();
require_once '../config/db.php';

// Only logged-in customers can rent
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['error'] = "Please login as a customer to rent a car.";
    header("Location: /car_rental/customer/login.php");
    exit;
}

// Agency cannot rent
if (isset($_SESSION['agency_id'])) {
    $_SESSION['error'] = "Agencies cannot rent cars.";
    header("Location: /car_rental/cars/available.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/cars/available.php");
    exit;
}

$customerId = $_SESSION['customer_id'];
$carId      = (int)($_POST['car_id']    ?? 0);
$numDays    = (int)($_POST['num_days']  ?? 0);
$startDate  = trim($_POST['start_date'] ?? '');

// Validation
if (!$carId || $numDays <= 0 || empty($startDate)) {
    $_SESSION['error'] = "Please fill all booking details.";
    header("Location: /car_rental/cars/available.php");
    exit;
}

// Validate date is not in the past
if (strtotime($startDate) < strtotime(date('Y-m-d'))) {
    $_SESSION['error'] = "Start date cannot be in the past.";
    header("Location: /car_rental/cars/available.php");
    exit;
}

$db = getDB();

// Fetch car details & check availability
$stmt = $db->prepare("
    SELECT id, rent_per_day, is_available 
    FROM cars 
    WHERE id = ?
");
$stmt->bind_param("i", $carId);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$car) {
    $_SESSION['error'] = "Car not found.";
    header("Location: /car_rental/cars/available.php");
    exit;
}

if (!$car['is_available']) {
    $_SESSION['error'] = "This car is no longer available.";
    header("Location: /car_rental/cars/available.php");
    exit;
}

// Calculate total amount
$totalAmount = $car['rent_per_day'] * $numDays;

// Insert booking
$stmt = $db->prepare("
    INSERT INTO bookings (car_id, customer_id, start_date, num_days, total_amount)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("iisid", $carId, $customerId, $startDate, $numDays, $totalAmount);

if ($stmt->execute()) {
    // Mark car as unavailable
    $updateStmt = $db->prepare("UPDATE cars SET is_available = 0 WHERE id = ?");
    $updateStmt->bind_param("i", $carId);
    $updateStmt->execute();
    $updateStmt->close();

    $_SESSION['success'] = "Car booked successfully! Total amount: ₹" . 
                           number_format($totalAmount, 2);
} else {
    $_SESSION['error'] = "Booking failed. Please try again.";
}
$stmt->close();

header("Location: /car_rental/cars/available.php");
exit;