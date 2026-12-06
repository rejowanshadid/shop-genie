<?php
// Controller for login.php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/UserModel.php';

if (Auth::isLoggedIn()) {
    Auth::redirectBasedOnRole();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    // Get JSON POST body
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        $data = $_POST;
    }
    
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    $errors = [];

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Valid email is required.';
    }
    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    }

    if (empty($errors)) {
        $db = (new Database())->getConnection();
        $userModel = new UserModel($db);
        
        $user = $userModel->getByEmail($email);
        
        if ($user && $password === $user['password']) {
            Auth::login($user);
            
            $redirect = 'index.php?page=customer-dashboard';
            if ($user['role'] === 'admin') $redirect = 'index.php?page=admin-dashboard';
            if ($user['role'] === 'seller') $redirect = 'index.php?page=seller-dashboard';
            
            echo json_encode(['success' => true, 'redirect' => $redirect]);
            exit;
        } else {
            $errors['general'] = 'Invalid email or password.';
        }
    }
    
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

include __DIR__ . '/../views/login.php';
