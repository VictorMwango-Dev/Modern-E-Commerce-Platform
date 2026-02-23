<?php
/**
 * API Router
 * Routes requests to appropriate endpoints
 */

require_once 'config.php';

// Get request path
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$path = str_replace(dirname($scriptName), '', $requestUri);
$path = trim($path, '/');
$segments = explode('/', $path);

// Route to appropriate endpoint
if (count($segments) >= 2 && $segments[0] === 'api') {
    $endpoint = $segments[1] ?? '';
    
    switch ($endpoint) {
        case 'auth':
            require_once 'auth.php';
            break;
        case 'products':
            require_once 'products.php';
            break;
        case 'orders':
            require_once 'orders.php';
            break;
        case 'seller':
            require_once 'seller.php';
            break;
        default:
            sendResponse(['error' => 'Endpoint not found'], 404);
    }
} else {
    // API info
    sendResponse([
        'name' => 'THEOVERLORD API',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/products' => 'Get all products (optional ?category=)',
            'POST /api/auth?action=register' => 'Register new user',
            'POST /api/auth?action=login' => 'Login user',
            'POST /api/auth?action=google' => 'Google authentication',
            'GET /api/auth?action=check' => 'Check session',
            'POST /api/orders' => 'Create new order',
            'GET /api/orders?id=' => 'Get order by ID',
            'GET /api/orders?action=user&user_id=' => 'Get user orders'
        ]
    ]);
}

?>

