<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/UserModel.php';

Auth::requireRole('admin');

$db = (new Database())->getConnection();
$userModel = new UserModel($db);

$users = $userModel->getAll();

include __DIR__ . '/../views/users.php';
