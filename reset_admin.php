<?php
// reset_admin.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'color_shades_printers';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Generate a new hashed password
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update admin password
$sql = "UPDATE users SET password = ? WHERE email = 'admin@colorshades.com'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "Admin password reset successfully!<br>";
    echo "New password: admin123";
} else {
    echo "Error resetting password: " . $conn->error;
}

$conn->close();
?>