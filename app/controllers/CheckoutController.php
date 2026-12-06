<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/CartModel.php';
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

Auth::requireRole('customer');

$db = (new Database())->getConnection();
$cartModel = new CartModel($db);
$orderModel = new OrderModel($db);
$productModel = new ProductModel($db);

$user_id = $_SESSION['user_id'];
$cart_items = $cartModel->getUserCart($user_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty.']);
        exit;
    }
    
    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $address = trim($data['address'] ?? '');
    $city = trim($data['city'] ?? '');
    $zip = trim($data['zip'] ?? '');
    $payment = trim($data['payment'] ?? 'card');
    
    $errors = [];
    if (empty($name)) $errors['name'] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Valid email required.';
    if (empty($address)) $errors['address'] = 'Address is required.';
    if (empty($city)) $errors['city'] = 'City is required.';
    if (empty($zip)) $errors['zip'] = 'Zip is required.';
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    
    // Calculate total and verify stock
    $subtotal = 0;
    foreach ($cart_items as &$item) {
        $p = $productModel->getById($item['product_id']);
        if (!$p || $p['stock_quantity'] < $item['quantity']) {
            echo json_encode(['success' => false, 'message' => "Not enough stock for {$item['product_name']}."]);
            exit;
        }
        $item['product_price'] = $p['price']; // Update to fresh price
        $subtotal += $item['quantity'] * $p['price'];
    }
    unset($item);
    
    $shipping = 10;
    $total_amount = $subtotal + $shipping;
    
    $order_id = $orderModel->createOrder($user_id, $total_amount, $name, $email, $address, $city, $zip, $payment, $cart_items);
    
    if ($order_id) {
        // Reduce stock
        foreach ($cart_items as $item) {
            $p = $productModel->getById($item['product_id']);
            $newStock = $p['stock_quantity'] - $item['quantity'];
            $productModel->update($p['id'], $p['name'], $p['description'], $p['price'], $newStock, $p['category_id'], $p['image_url']);
        }
        $cartModel->clearCart($user_id);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order processing failed.']);
    }
    exit;
}

$subtotal = 0;
foreach ($cart_items as &$item) {
    $p = $productModel->getById($item['product_id']);
    if ($p) {
        $item['product_price'] = $p['price'];
        $subtotal += $item['quantity'] * $p['price'];
    }
}
unset($item);

$shipping = $subtotal > 0 ? 10.00 : 0;
$total = $subtotal + $shipping;

include __DIR__ . '/../views/checkout.php';
