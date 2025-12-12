<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busId = $_POST["bus_id"];

    $stmt = $conn->prepare("UPDATE buses SET seats_available = seats_available - 1 WHERE id = ? AND seats_available > 0");
    $stmt->bind_param("i", $busId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Booking successful!";
    } else {
        echo "Bus is full or invalid bus ID.";
    }
}
?>
