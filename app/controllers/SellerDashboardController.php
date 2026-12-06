<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

Auth::requireRole('seller');

$db = (new Database())->getConnection();
$orderModel = new OrderModel($db);
$productModel = new ProductModel($db);

$orders = array_slice($orderModel->getSellerOrders($_SESSION['user_id']), 0, 3);
$products = array_slice($productModel->getBySeller($_SESSION['user_id']), 0, 3);

include __DIR__ . '/../views/seller-dashboard.php';
