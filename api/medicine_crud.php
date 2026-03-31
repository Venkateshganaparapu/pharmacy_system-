<?php
// api/medicine_crud.php
require_once '../includes/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

try {
    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO medicines (name, category, quantity, price, supplier_id, expiry_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'], $_POST['category'], $_POST['quantity'], 
            $_POST['price'], $_POST['supplier_id'], $_POST['expiry_date']
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Medicine added successfully']);
        
    } elseif ($action === 'update') {
        $stmt = $pdo->prepare("UPDATE medicines SET name=?, category=?, quantity=?, price=?, supplier_id=?, expiry_date=? WHERE id=?");
        $stmt->execute([
            $_POST['name'], $_POST['category'], $_POST['quantity'], 
            $_POST['price'], $_POST['supplier_id'], $_POST['expiry_date'], $_POST['id']
        ]);
        echo json_encode(['status' => 'success', 'message' => 'Medicine updated successfully']);
        
    } elseif ($action === 'apply_discount') {
        $id = $_POST['id'];
        $discount = (float)$_POST['discount'];
        
        $stmt = $pdo->prepare("SELECT price FROM medicines WHERE id=?");
        $stmt->execute([$id]);
        $med = $stmt->fetch();
        
        if($med) {
            $newPrice = $med['price'] - ($med['price'] * ($discount / 100));
            $update = $pdo->prepare("UPDATE medicines SET price=? WHERE id=?");
            $update->execute([$newPrice, $id]);
            echo json_encode(['status' => 'success', 'message' => 'Discount applied']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Medicine not found']);
        }
        
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM medicines WHERE id=?");
        $stmt->execute([$_POST['id']]);
        echo json_encode(['status' => 'success', 'message' => 'Medicine deleted successfully']);
        
    } elseif ($action === 'fetch') {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'data' => $stmt->fetch()]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
