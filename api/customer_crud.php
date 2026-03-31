<?php
// api/customer_crud.php
require_once '../includes/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

try {
    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO customers (name, phone, email, history_notes) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'] ?? '', 
            $_POST['phone'] ?? '', 
            $_POST['email'] ?? '', 
            $_POST['history_notes'] ?? ''
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Customer added successfully!']);
        
    } elseif ($action === 'update') {
        $stmt = $pdo->prepare("UPDATE customers SET name=?, phone=?, email=?, history_notes=? WHERE id=?");
        $stmt->execute([
            $_POST['name'], 
            $_POST['phone'], 
            $_POST['email'], 
            $_POST['history_notes'], 
            $_POST['id']
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Customer updated successfully!']);
        
    } elseif ($action === 'fetch') {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE id=?");
        $stmt->execute([$_POST['id']]);
        $customer = $stmt->fetch();
        if ($customer) {
            echo json_encode(['status' => 'success', 'data' => $customer]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Customer not found.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
