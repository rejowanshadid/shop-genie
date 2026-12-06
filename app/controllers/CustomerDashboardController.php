<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

Auth::requireRole('customer');

$db = (new Database())->getConnection();
$productModel = new ProductModel($db);
$orderModel = new OrderModel($db);

$products = array_slice($productModel->getAll(), 0, 4); // 4 featured products
$orders = array_slice($orderModel->getUserOrders($_SESSION['user_id']), 0, 3); // 3 recent orders

include __DIR__ . '/../views/customer-dashboard.php';
