<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/CartModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

Auth::requireRole('customer'); // Only customers have carts in this flow

$db = (new Database())->getConnection();
$cartModel = new CartModel($db);
$productModel = new ProductModel($db);
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    $action = $data['action'] ?? '';
    
    if ($action === 'add') {
        $product_id = $data['product_id'];
        $quantity = $data['quantity'] ?? 1;
        
        // Check stock
        $product = $productModel->getById($product_id);
        if ($product && $product['stock_quantity'] >= $quantity) {
            $cartModel->addToCart($user_id, $product_id, $quantity);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Not enough stock.']);
        }
    } elseif ($action === 'remove') {
        $id = $data['id']; // cart_item id
        $cartModel->removeFromCart($id, $user_id);
        echo json_encode(['success' => true]);
    } elseif ($action === 'update') {
        $id = $data['id'];
        $quantity = max(1, (int)($data['quantity'] ?? 1));
        
        // We'd need the product id to check stock here properly. Let's just update for now.
        $cartModel->updateQuantity($id, $user_id, $quantity);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
    }
    exit;
}

// GET request
$cart_items = $cartModel->getUserCart($user_id);
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['quantity'] * $item['product_price'];
}
$shipping = $subtotal > 0 ? 10.00 : 0;
$total = $subtotal + $shipping;

include __DIR__ . '/../views/cart.php';
