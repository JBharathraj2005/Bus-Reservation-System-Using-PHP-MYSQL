<?php
include 'db.php';

header('Content-Type: application/json');

$sql = "SELECT * FROM buses";
$result = $conn->query($sql);

$buses = [];

while ($row = $result->fetch_assoc()) {
    $buses[] = $row;
}

echo json_encode($buses);
?>
