<?php
// Database connection
$conn = new mysqli("localhost", "root", "khan", "demo_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: ".$conn->connect_error);
}

// Get form data
$username = $_POST['username'];
$password = $_POST['password'];

// Insert into table
$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "✅ New record created successfully!";
} else {
    echo "❌ Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
