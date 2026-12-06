<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/UserModel.php';

Auth::requireLogin(); // Available to any logged-in user

$db = (new Database())->getConnection();
$productModel = new ProductModel($db);

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: products.php');
    exit;
}

$product = $productModel->getById($id);
if (!$product) {
    header('Location: products.php');
    exit;
}

$seller = (new UserModel($db))->getById($product['seller_id']);

include __DIR__ . '/../views/product-details.php';
