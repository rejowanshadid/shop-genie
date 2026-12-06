<?php
// Controller for register.php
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
        $data = $_POST; // fallback if it was standard form data
    }
    
    $full_name = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $phone = trim($data['phone'] ?? ''); // Optional

    $errors = [];

    // Validation
    if (empty($full_name) || strlen($full_name) < 2) {
        $errors['full_name'] = 'Name must be at least 2 characters.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Valid email is required.';
    }
    if (empty($password) || strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if (empty($errors)) {
        $db = (new Database())->getConnection();
        $userModel = new UserModel($db);
        
        // Check duplicate email
        if ($userModel->getByEmail($email)) {
            $errors['email'] = 'Email is already registered.';
        } else {
            $userId = $userModel->create($full_name, $email, $phone, $password, 'customer');
            
            if ($userId) {
                // Auto login after registration
                $user = $userModel->getById($userId);
                Auth::login($user);
                echo json_encode(['success' => true, 'redirect' => 'index.php?page=customer-dashboard']);
                exit;
            } else {
                $errors['general'] = 'Registration failed. Please try again later.';
            }
        }
    }
    
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

include __DIR__ . '/../views/register.php';
