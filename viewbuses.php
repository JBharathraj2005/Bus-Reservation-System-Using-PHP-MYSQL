<?php
header('Content-Type: application/json');
include 'db.php';

// Fetch all buses
$sql = "SELECT * FROM buses";
$result = $conn->query($sql);

$buses = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $buses[] = $row;
    }
}

echo json_encode($buses);
?>
