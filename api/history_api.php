<?php
// api/history_api.php
require_once '../includes/db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'order_details') {
    $id = $_GET['id'] ?? 0;
    
    // Fetch items with medicine names
    $stmt = $pdo->prepare("
        SELECT bi.quantity, bi.subtotal, m.name as medicine_name, m.price
        FROM billing_items bi
        LEFT JOIN medicines m ON bi.medicine_id = m.id
        WHERE bi.billing_id = ?
    ");
    $stmt->execute([$id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch order summary
    $orderStmt = $pdo->prepare("
        SELECT b.id, b.total_amount, b.invoice_date, c.name as customer_name
        FROM billing b
        LEFT JOIN customers c ON b.customer_id = c.id
        WHERE b.id = ?
    ");
    $orderStmt->execute([$id]);
    $summary = $orderStmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'summary' => $summary,
        'items' => $items
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}
