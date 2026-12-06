<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';

Auth::requireRole('seller');

$db = (new Database())->getConnection();
$productModel = new ProductModel($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action']) && $data['action'] === 'delete') {
        $id = $data['id'];
        $product = $productModel->getById($id);
        
        if ($product && $product['seller_id'] == $_SESSION['user_id']) {
            $productModel->delete($id);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Unauthorized or not found']);
        }
        exit;
    }
}

$products = $productModel->getBySeller($_SESSION['user_id']);

include __DIR__ . '/../views/seller-products.php';
