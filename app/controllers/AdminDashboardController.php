<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/UserModel.php';

Auth::requireRole('admin');

$db = (new Database())->getConnection();
$orderModel = new OrderModel($db);
$userModel = new UserModel($db);

$orders = array_slice($orderModel->getAllOrders(), 0, 3); // 3 recent orders
$users = array_slice($userModel->getAll(), 0, 4); // 4 recent users

include __DIR__ . '/../views/admin-dashboard.php';
