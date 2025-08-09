<?php
require_once 'config.php';

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$report_type = $_GET['report_type'] ?? 'summary';

try {
    // Get financial data
    $sql = "SELECT * FROM financial_records 
            WHERE transaction_date BETWEEN ? AND ?";
    
    if ($report_type === 'income') {
        $sql .= " AND transaction_type = 'income'";
    } elseif ($report_type === 'expense') {
        $sql .= " AND transaction_type = 'expense'";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$start_date, $end_date]);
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
    
    // Get chart data (last 6 months)
    $chart_sql = "SELECT 
                    DATE_FORMAT(transaction_date, '%Y-%m') AS month,
                    SUM(CASE WHEN transaction_type = 'income' THEN amount ELSE 0 END) AS income,
                    SUM(CASE WHEN transaction_type = 'expense' THEN amount ELSE 0 END) AS expense
                  FROM financial_records
                  WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
                  ORDER BY month";
    
    $chart_stmt = $pdo->query($chart_sql);
    $chart_data = $chart_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'records' => $records,
        'totals' => [
            'income' => $incomeTotal,
            'expense' => $expenseTotal,
            'net' => $incomeTotal - $expenseTotal
        ],
        'chart_data' => $chart_data
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>