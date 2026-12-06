<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/UserModel.php';

Auth::requireLogin();

$db = (new Database())->getConnection();
$userModel = new UserModel($db);

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action']) && $data['action'] === 'update_profile') {
        $name = trim($data['full_name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Name is required.']);
            exit;
        }
        
        $userModel->updateProfile($user_id, $name, $phone);
        echo json_encode(['success' => true]);
        exit;
    }
    
    if (isset($data['action']) && $data['action'] === 'update_password') {
        $current = $data['current'] ?? '';
        $new = $data['new'] ?? '';
        
        $user = $userModel->getById($user_id);
        if ($current !== $user['password']) {
            echo json_encode(['success' => false, 'message' => 'Incorrect current password.']);
            exit;
        }
        
        if (strlen($new) < 6) {
            echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters.']);
            exit;
        }
        
        $userModel->updatePassword($user_id, $new);
        echo json_encode(['success' => true]);
        exit;
    }
}

$user = $userModel->getById($user_id);

if ($user['role'] === 'seller') {
    include __DIR__ . '/../views/seller-profile.php';
} else {
    include __DIR__ . '/../views/profile.php';
}
