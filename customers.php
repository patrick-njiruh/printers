<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo->query("SELECT * FROM customers");
            $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($customers);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['name', 'contact', 'order_type', 'order_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                echo json_encode(['error' => "$field is required"]);
                exit;
            }
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO customers (name, contact, order_type, order_date, order_details) 
                                  VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['name'],
                $data['contact'],
                $data['order_type'],
                $data['order_date'],
                $data['order_details'] ?? ''
            ]);
            echo json_encode(['success' => 'Customer added successfully']);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Method not supported']);
        break;
}
?>