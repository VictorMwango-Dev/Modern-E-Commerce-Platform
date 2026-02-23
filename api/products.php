<?php
/**
 * Products API Endpoints
 * Handles product listing and filtering
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$category = $_GET['category'] ?? '';

try {
    $db = getDBConnection();
    
    if ($method === 'GET') {
        handleGetProducts($db, $category);
    } else {
        sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    sendResponse(['error' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Get products with optional category filter
 */
function handleGetProducts($db, $category) {
    if ($category && $category !== 'all') {
        $stmt = $db->prepare("SELECT id, name, category, price, emoji, badge, stock FROM products WHERE category = ? ORDER BY id");
        $stmt->execute([$category]);
    } else {
        $stmt = $db->query("SELECT id, name, category, price, emoji, badge, stock FROM products ORDER BY id");
    }
    
    $products = $stmt->fetchAll();
    
    sendResponse([
        'success' => true,
        'products' => $products
    ]);
}

?>

