<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Map the 'page' parameter to the appropriate Controller
$page = $_GET['page'] ?? 'login';

$routes = [
    'login' => 'AuthController.php',
    'register' => 'RegisterController.php',
    'logout' => 'LogoutController.php',
    'products' => 'ProductsController.php',
    'product-details' => 'ProductDetailsController.php',
    'cart' => 'CartController.php',
    'checkout' => 'CheckoutController.php',
    'orders' => 'OrdersController.php',
    'customer-dashboard' => 'CustomerDashboardController.php',
    'profile' => 'ProfileController.php',
    'seller-dashboard' => 'SellerDashboardController.php',
    'seller-products' => 'SellerProductsController.php',
    'add-product' => 'AddProductController.php',
    'seller-orders' => 'SellerOrdersController.php',
    'seller-profile' => 'SellerProfileController.php',
    'admin-dashboard' => 'AdminDashboardController.php',
    'admin-products' => 'AdminProductsController.php',
    'admin-orders' => 'AdminOrdersController.php',
    'users' => 'UsersController.php',
    'sellers' => 'SellersController.php',
    'ai-shopper' => 'AiShopperController.php',
    'ai-chat' => 'AiChatController.php'
];

if (array_key_exists($page, $routes)) {
    // Customer pages do not share a layout. Add the assistant once here so the
    // existing pages and their controllers stay untouched.
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $page !== 'ai-chat' && ($_SESSION['user_role'] ?? '') === 'customer') {
        if (empty($_SESSION['ai_chat_csrf_token'])) {
            $_SESSION['ai_chat_csrf_token'] = bin2hex(random_bytes(32));
        }

        $chatToken = $_SESSION['ai_chat_csrf_token'];
        ob_start(function ($html) use ($chatToken) {
            $widget = file_get_contents(__DIR__ . '/app/views/partials/ai-chat-widget.php');
            $widget = str_replace('{{AI_CHAT_CSRF_TOKEN}}', htmlspecialchars($chatToken, ENT_QUOTES, 'UTF-8'), $widget);

            return str_replace('</body>', $widget . "\n</body>", $html);
        });
    }

    require_once __DIR__ . '/app/controllers/' . $routes[$page];
} else {
    // If not found, default to login
    require_once __DIR__ . '/app/controllers/AuthController.php';
}
