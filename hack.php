<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "sqlhack",3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input (unsanitized)
$username = $_POST['username'];
$password = $_POST['password'];

// VULNERABLE SQL query
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Login successful (VULNERABLE VERSION)";
} else {
    echo "Invalid login";
}

$conn->close();
?>
