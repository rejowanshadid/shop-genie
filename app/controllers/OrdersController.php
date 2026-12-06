<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/OrderModel.php';

Auth::requireRole('customer');

$db = (new Database())->getConnection();
$orderModel = new OrderModel($db);
$orders = $orderModel->getUserOrders($_SESSION['user_id']);

include __DIR__ . '/../views/orders.php';
