<?php
// api/sales_by_year.php
// Returns JSON array [12 floats] — monthly sales totals for the requested year
require_once '../includes/db.php';

header('Content-Type: application/json');

$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

$stmt = $pdo->prepare("
    SELECT MONTH(invoice_date) AS month,
           IFNULL(SUM(total_amount), 0) AS total
    FROM billing
    WHERE YEAR(invoice_date) = ?
    GROUP BY MONTH(invoice_date)
    ORDER BY month ASC
");
$stmt->execute([$year]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build a 12-element array (months 1-12)
$data = array_fill(0, 12, 0.0);
foreach ($rows as $row) {
    $data[(int)$row['month'] - 1] = (float)$row['total'];
}

echo json_encode(array_values($data));
