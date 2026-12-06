<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

Auth::requireRole('seller');

$db = (new Database())->getConnection();
$productModel = new ProductModel($db);
$categoryModel = new CategoryModel($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = trim($data['name'] ?? '');
    $category_id = trim($data['category_id'] ?? '');
    $price = trim($data['price'] ?? '');
    $stock = trim($data['stock'] ?? '');
    $desc = trim($data['description'] ?? '');
    
    $errors = [];
    if (empty($name)) $errors['name'] = 'Product name required.';
    if (empty($category_id)) $errors['category_id'] = 'Category required.';
    if ($price === '' || $price < 0) $errors['price'] = 'Valid price required.';
    if ($stock === '' || $stock < 0) $errors['stock'] = 'Valid stock required.';
    if (empty($desc)) $errors['description'] = 'Description required.';
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    
    $product_id = $productModel->create($_SESSION['user_id'], $name, $desc, $price, $stock, $category_id, '');
    
    if ($product_id) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create product.']);
    }
    exit;
}

$categories = $categoryModel->getAll();

include __DIR__ . '/../views/add-product.php';
