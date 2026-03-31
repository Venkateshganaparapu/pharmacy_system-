<?php
// api/billing_api.php
require_once '../includes/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

try {
    if ($action === 'search') {
        // Live search for medicines
        $query = $_POST['query'] ?? '';
        $stmt = $pdo->prepare("SELECT id, name, price, quantity FROM medicines WHERE name LIKE ? AND quantity > 0 LIMIT 10");
        $stmt->execute(["%$query%"]);
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);

    } elseif ($action === 'checkout') {
        // Complete the billing process
        $customer_id = !empty($_POST['customer_id']) ? $_POST['customer_id'] : null;
        $cart = json_decode($_POST['cart'], true);
        
        if (empty($cart)) {
            echo json_encode(['status' => 'error', 'message' => 'Cart is empty.']);
            exit;
        }

        $pdo->beginTransaction();

        $total_amount = 0;
        foreach ($cart as $item) {
            $total_amount += ($item['price'] * $item['qty']);
        }

        // Insert into billing
        $stmt = $pdo->prepare("INSERT INTO billing (customer_id, total_amount) VALUES (?, ?)");
        $stmt->execute([$customer_id, $total_amount]);
        $billing_id = $pdo->lastInsertId();

        // Insert items and deduct stock
        $stmt_item = $pdo->prepare("INSERT INTO billing_items (billing_id, medicine_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
        $stmt_stock = $pdo->prepare("UPDATE medicines SET quantity = quantity - ? WHERE id = ?");

        foreach ($cart as $item) {
             $sub = $item['price'] * $item['qty'];
             $stmt_item->execute([$billing_id, $item['id'], $item['qty'], $sub]);
             $stmt_stock->execute([$item['qty'], $item['id']]);
        }

        $pdo->commit();
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'Invoice created successfully!',
            'invoice_id' => $billing_id
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
