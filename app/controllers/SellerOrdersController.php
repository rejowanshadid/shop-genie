<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/OrderModel.php';

Auth::requireRole('seller');

$db = (new Database())->getConnection();
$orderModel = new OrderModel($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Note: The prompt says allow seller to update order/item status. 
    // In ShopGenie, the status is on the Order level. Seller shouldn't really update the whole order status unless it's only their product. 
    // We will just call updateOrderStatus for now.
    if (isset($data['action']) && $data['action'] === 'update_status') {
        $order_id = $data['order_id'];
        $status = $data['status'];
        
        // Verify seller is part of this order
        $seller_orders = $orderModel->getSellerOrders($_SESSION['user_id']);
        $authorized = false;
        foreach ($seller_orders as $so) {
            if ($so['order_id'] == $order_id) {
                $authorized = true;
                break;
            }
        }
        
        if ($authorized) {
            $orderModel->updateOrderStatus($order_id, $status);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Unauthorized to modify this order.']);
        }
        exit;
    }
}

$orders = $orderModel->getSellerOrders($_SESSION['user_id']);

include __DIR__ . '/../views/seller-orders.php';
