<?php
// dashboard.php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    jsonResponse(false, 'Unauthorized access');
}

$conn = getDBConnection();

// Get customer count
$result = $conn->query("SELECT COUNT(*) as count FROM customers");
$customerCount = $result->fetch_assoc()['count'];

// Get inventory count
$result = $conn->query("SELECT COUNT(*) as count FROM inventory");
$inventoryCount = $result->fetch_assoc()['count'];

// Get revenue (sum of income records)
$result = $conn->query("SELECT SUM(amount) as total FROM financial_records WHERE type = 'income'");
$revenue = $result->fetch_assoc()['total'] ?? 0;

// Get recent activity (combine customer orders and financial records)
$recentActivity = [];

// Get recent customer orders
$result = $conn->query("SELECT 
                        c.name as customer, 
                        c.order_type, 
                        c.order_date as date,
                        f.amount,
                        'completed' as status
                        FROM customers c
                        LEFT JOIN financial_records f ON f.description LIKE CONCAT('%', c.name, '%')
                        ORDER BY c.order_date DESC
                        LIMIT 5");
                        
while ($row = $result->fetch_assoc()) {
    $recentActivity[] = $row;
}

jsonResponse(true, '', [
    'customerCount' => $customerCount,
    'inventoryCount' => $inventoryCount,
    'revenue' => $revenue,
    'recentActivity' => $recentActivity
]);

$conn->close();
?>