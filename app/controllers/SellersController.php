<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

Auth::requireRole('admin');

$db = (new Database())->getConnection();
$userModel = new UserModel($db);
$productModel = new ProductModel($db);

$sellers = $userModel->getByRole('seller');

// We want to get the product count for each seller
foreach ($sellers as &$seller) {
    $products = $productModel->getBySeller($seller['id']);
    $seller['product_count'] = count($products);
}

include __DIR__ . '/../views/sellers.php';
