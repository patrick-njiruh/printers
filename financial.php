<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Get financial records with optional filtering
        $type = $_GET['type'] ?? null;
        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;
        
        $sql = "SELECT * FROM financial_records WHERE 1=1";
        $params = [];
        
        if ($type) {
            $sql .= " AND transaction_type = ?";
            $params[] = $type;
        }
        if ($start_date) {
            $sql .= " AND transaction_date >= ?";
            $params[] = $start_date;
        }
        if ($end_date) {
            $sql .= " AND transaction_date <= ?";
            $params[] = $end_date;
        }
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Calculate totals
            $incomeTotal = 0;
            $expenseTotal = 0;
            
            foreach ($records as $record) {
                if ($record['transaction_type'] === 'income') {
                    $incomeTotal += $record['amount'];
                } else {
                    $expenseTotal += $record['amount'];
                }
            }
            
            echo json_encode([
                'records' => $records,
                'totals' => [
                    'income' => $incomeTotal,
                    'expense' => $expenseTotal,
                    'net' => $incomeTotal - $expenseTotal
                ]
            ]);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
        
    case 'POST':
        // Add new financial record
        $data = json_decode(file_get_contents('php://input'), true);
        
        $required = ['transaction_type', 'transaction_date', 'amount', 'description'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                echo json_encode(['error' => "$field is required"]);
                exit;
            }
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO financial_records 
                                  (transaction_type, transaction_date, amount, reference, description) 
                                  VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['transaction_type'],
                $data['transaction_date'],
                $data['amount'],
                $data['reference'] ?? '',
                $data['description']
            ]);
            echo json_encode(['success' => 'Financial record added successfully']);
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Method not supported']);
        break;
}
?>