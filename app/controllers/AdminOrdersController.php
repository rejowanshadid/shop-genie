<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/OrderModel.php';

Auth::requireRole('admin');

$db = (new Database())->getConnection();
$orderModel = new OrderModel($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action']) && $data['action'] === 'update_status') {
        $orderModel->updateStatus($data['id'], $data['status']);
        echo json_encode(['success' => true]);
        exit;
    }
}

$orders = $orderModel->getAllOrders();

include __DIR__ . '/../views/admin-orders.php';
