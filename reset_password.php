<?php
// reset_admin.php
header('Content-Type: text/html; charset=UTF-8');

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'color_shades_printers';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verify the users table structure exists
if (!$conn->query("DESCRIBE users")) {
    die("Error: The 'users' table doesn't exist or is inaccessible.");
}

// Check if admin email is provided (hardcoded for security)
$admin_email = 'patrickmugambi821@gmail.com';

// Verify the email exists and belongs to an admin
$check_sql = "SELECT email FROM users WHERE email = ? AND role = 'admin'";
$check_stmt = $conn->prepare($check_sql);

if (!$check_stmt) {
    die("Error preparing statement: " . $conn->error);
}

$check_stmt->bind_param("s", $admin_email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    die("Error: No admin account found with email: " . htmlspecialchars($admin_email));
}

// Generate a new random password
$new_password = 'Admin@123'; // You can make this random if preferred
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update admin password
$update_sql = "UPDATE users SET password = ? WHERE email = ?";
$update_stmt = $conn->prepare($update_sql);

if (!$update_stmt) {
    die("Error preparing update statement: " . $conn->error);
}

$update_stmt->bind_param("ss", $hashed_password, $admin_email);

if ($update_stmt->execute()) {
    echo "<h2>Admin password reset successfully!</h2>";
    echo "<p>Admin Email: " . htmlspecialchars($admin_email) . "</p>";
    echo "<p>New Password: <strong>" . htmlspecialchars($new_password) . "</strong></p>";
    echo "<p style='color: red;'>This password should be changed immediately after login.</p>";
    
    // Security notice
    echo "<div style='background-color: #ffeeee; padding: 15px; margin-top: 20px; border: 1px solid #ffcccc;'>";
    echo "<h3>Security Notice:</h3>";
    echo "<p>1. This page should be protected and not publicly accessible</p>";
    echo "<p>2. The new password should be communicated securely to the admin</p>";
    echo "<p>3. Consider deleting this file after use in production environments</p>";
    echo "</div>";
} else {
    echo "Error resetting password: " . $update_stmt->error;
}

$check_stmt->close();
$update_stmt->close();
$conn->close();
?>