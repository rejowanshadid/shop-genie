<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function getUserRole() {
        return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: index.php?page=login");
            exit();
        }
    }

    public static function requireRole($role) {
        self::requireLogin();
        if (self::getUserRole() !== $role) {
            // Redirect based on actual role
            self::redirectBasedOnRole();
        }
    }

    public static function redirectBasedOnRole() {
        $role = self::getUserRole();
        if ($role === 'admin') {
            header("Location: index.php?page=admin-dashboard");
        } elseif ($role === 'seller') {
            header("Location: index.php?page=seller-dashboard");
        } else {
            header("Location: index.php?page=customer-dashboard");
        }
        exit();
    }

    public static function login($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];
    }

    public static function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }
}
?>
