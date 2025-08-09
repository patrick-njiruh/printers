<?php
// reset_employee2.php
header('Content-Type: text/html; charset=UTF-8');

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'color_shades_printers';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Hardcoded for Employee 2
$employee_email = 'winfred821@gmail.com';

// Verify the email exists and belongs to an employee
$check_sql = "SELECT email FROM users WHERE email = ? AND role = 'employee'";
$check_stmt = $conn->prepare($check_sql);

if (!$check_stmt) {
    die("Error preparing statement: " . $conn->error);
}

$check_stmt->bind_param("s", $employee_email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    die("Error: No employee account found with email: " . htmlspecialchars($employee_email) . " or invalid role.");
}

// Generate a new random password
$new_password = 'Emp2@' . bin2hex(random_bytes(2)); // Generates password like Emp2@3a7f
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update employee password
$update_sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE email = ?";
$update_stmt = $conn->prepare($update_sql);

if (!$update_stmt) {
    die("Error preparing update statement: " . $conn->error);
}

$update_stmt->bind_param("ss", $hashed_password, $employee_email);

if ($update_stmt->execute()) {
    echo "<h2>Employee 2 Password Reset Successfully!</h2>";
    echo "<div style='background:#f8f9fa; padding:20px; border-radius:5px;'>";
    echo "<p><strong>Employee Email:</strong> " . htmlspecialchars($employee_email) . "</p>";
    echo "<p><strong>New Temporary Password:</strong> <span style='color:blue;font-weight:bold;'>" . htmlspecialchars($new_password) . "</span></p>";
    echo "<p style='color: red; font-weight:bold;'>IMPORTANT: Provide this password securely to the employee and instruct them to change it immediately after login.</p>";
    echo "</div>";
    
    // Security recommendations
    echo "<div style='margin-top:20px; padding:15px; background:#fff3cd; border-left:5px solid #ffc107;'>";
    echo "<h3>Security Notes:</h3>";
    echo "<ul>";
    echo "<li>This page should be protected and not publicly accessible</li>";
    echo "<li>Communicate the new password through secure channels</li>";
    echo "<li>Consider deleting this file after use in production</li>";
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div style='color:red; padding:10px; border:1px solid red;'>";
    echo "Error resetting password: " . $conn->error;
    echo "</div>";
}

$check_stmt->close();
$update_stmt->close();
$conn->close();
?>