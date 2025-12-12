<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "bus_reservation_db1234";

// Connect to DB
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $email && $password) {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("sss", $username, $email, $password); // all strings
            if ($stmt->execute()) {
                echo "<p>✅ Registration successful. <a href='login.html'>Click here to login</a>.</p>";
            } else {
                echo "<p>❌ Error executing statement: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } else {
            echo "<p>❌ Prepare failed: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>❌ All fields are required.</p>";
    }
} else {
    include 'register.html';
}

$conn->close();
?>
