<?php
// api/supplier_crud.php
require_once '../includes/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

try {
    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact_person, phone, email, status) VALUES (?, ?, ?, ?, 'Active')");
        $stmt->execute([
            $_POST['name'] ?? '', 
            $_POST['contact_person'] ?? '', 
            $_POST['phone'] ?? '', 
            $_POST['email'] ?? ''
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Supplier added successfully!']);
        
    } elseif ($action === 'update') {
        $stmt = $pdo->prepare("UPDATE suppliers SET name=?, contact_person=?, phone=?, email=? WHERE id=?");
        $stmt->execute([
            $_POST['name'], 
            $_POST['contact_person'], 
            $_POST['phone'], 
            $_POST['email'], 
            $_POST['id']
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Supplier updated successfully!']);
        
    } elseif ($action === 'toggle_status') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("SELECT status FROM suppliers WHERE id=?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        $newStatus = ($current === 'Active') ? 'Inactive' : 'Active';
        
        $update = $pdo->prepare("UPDATE suppliers SET status=? WHERE id=?");
        $update->execute([$newStatus, $id]);
        echo json_encode(['status' => 'success', 'message' => "Supplier marked as $newStatus."]);
        
    } elseif ($action === 'fetch') {
        $stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id=?");
        $stmt->execute([$_POST['id']]);
        $supplier = $stmt->fetch();
        if ($supplier) {
            echo json_encode(['status' => 'success', 'data' => $supplier]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Supplier not found.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
