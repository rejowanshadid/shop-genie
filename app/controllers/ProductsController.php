<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';

Auth::requireLogin(); // Anyone logged in can view products

$db = (new Database())->getConnection();
$productModel = new ProductModel($db);
$products = $productModel->getAll();

include __DIR__ . '/../views/products.php';
