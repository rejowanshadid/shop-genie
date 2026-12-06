<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

Auth::requireRole('admin');

$db = (new Database())->getConnection();
$productModel = new ProductModel($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action']) && $data['action'] === 'delete') {
        $productModel->delete($data['id']);
        echo json_encode(['success' => true]);
        exit;
    }
}

$products = $productModel->getAll();

include __DIR__ . '/../views/admin-products.php';
