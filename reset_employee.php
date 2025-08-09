<?php
// reset_employee.php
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

// Check if employee email is provided
if (isset($_GET['email'])) {
    $employee_email = trim($_GET['email']);
    
    if (empty($employee_email)) {
        die("Error: Email cannot be empty.");
    }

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
        die("Error: No employee account found with email: " . htmlspecialchars($employee_email));
    }
    
    // Generate a new random password
    $new_password = bin2hex(random_bytes(4)); // 8-character random password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Update employee password
    $update_sql = "UPDATE users SET password = ? WHERE email = ?";
    $update_stmt = $conn->prepare($update_sql);
    
    if (!$update_stmt) {
        die("Error preparing update statement: " . $conn->error);
    }
    
    $update_stmt->bind_param("ss", $hashed_password, $employee_email);
    
    if ($update_stmt->execute()) {
        echo "<h2>Employee password reset successfully!</h2>";
        echo "<p>Employee Email: " . htmlspecialchars($employee_email) . "</p>";
        echo "<p>New Temporary Password: <strong>" . htmlspecialchars($new_password) . "</strong></p>";
        echo "<p style='color: red;'>Please instruct the employee to change this password immediately after login.</p>";
    } else {
        echo "Error resetting password: " . $update_stmt->error;
    }
    
    $check_stmt->close();
    $update_stmt->close();
} else {
    // Display the form
    echo "<h2>Employee Password Reset Tool</h2>";
    echo "<form method='get' action='reset_employee.php'>";
    echo "<label for='email'>Employee Email:</label>";
    echo "<input type='email' name='email' id='email' required>";
    echo "<button type='submit'>Reset Password</button>";
    echo "</form>";
    echo "<p>Note: This will generate a new random password for the employee.</p>";
    
    // Show list of employees for reference
    $result = $conn->query("SELECT email, name FROM users WHERE role = 'employee'");
    if ($result->num_rows > 0) {
        echo "<h3>Current Employees:</h3>";
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</li>";
        }
        echo "</ul>";
    }
}

$conn->close();
?>