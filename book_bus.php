<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$bus_id = intval($data['bus_id']);
$user_id = $_SESSION['user_id'];

// Check availability
$check = $conn->prepare("SELECT seats_available FROM buses WHERE id = ?");
$check->bind_param("i", $bus_id);
$check->execute();
$check_result = $check->get_result();
if ($check_result->num_rows !== 1) {
    echo json_encode(["status" => "error", "message" => "Bus not found"]);
    exit;
}
$row = $check_result->fetch_assoc();
if ($row['seats_available'] <= 0) {
    echo json_encode(["status" => "error", "message" => "No seats available"]);
    exit;
}

// Proceed to book
$conn->query("UPDATE buses SET seats_available = seats_available - 1 WHERE id = $bus_id");
$conn->query("INSERT INTO reservations (user_id, bus_id) VALUES ($user_id, $bus_id)");

echo json_encode(["status" => "success", "message" => "Booking successful"]);
