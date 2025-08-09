<?php
require_once 'config.php';

// Ensure we're returning JSON
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get all inventory items
        try {
            $stmt = $pdo->query("SELECT * FROM inventory");
            $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['data' => $inventory]);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
        
    case 'POST':
        // Add new inventory item
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['error' => 'Invalid JSON data']);
            exit;
        }
        
        $required = ['item_name', 'category', 'quantity', 'description'];
        $missing = [];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $missing[] = $field;
            }
        }
        
        if (!empty($missing)) {
            echo json_encode(['error' => 'Missing required fields: ' . implode(', ', $missing)]);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO inventory (item_name, category, quantity, price, description) 
                                  VALUES (?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $data['item_name'],
                $data['category'],
                $data['quantity'],
                $data['price'] ?? null,
                $data['description']
            ]);
            
            if ($success) {
                echo json_encode(['success' => 'Inventory item added successfully']);
            } else {
                echo json_encode(['error' => 'Failed to add inventory item']);
            }
        } catch (PDOException $e) {
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Method not supported']);
        break;
}
?>