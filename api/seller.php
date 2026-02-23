<?php
/**
 * Seller API Endpoints
 * Handles product management for sellers
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $db = getDBConnection();
    
    // Get seller ID from request (in production, use session/token)
    $sellerId = $_GET['seller_id'] ?? null;
    
    if (!$sellerId) {
        // Try to get from POST data
        $data = getRequestData();
        $sellerId = $data['seller_id'] ?? null;
    }
    
    if (!$sellerId) {
        sendResponse(['error' => 'Seller ID required'], 400);
    }
    
    // Verify user is a seller
    $stmt = $db->prepare("SELECT id, role FROM users WHERE id = ? AND role = 'seller'");
    $stmt->execute([$sellerId]);
    $seller = $stmt->fetch();
    
    if (!$seller) {
        sendResponse(['error' => 'Unauthorized: User is not a seller'], 403);
    }
    
    switch ($method) {
        case 'GET':
            if ($action === 'products') {
                handleGetSellerProducts($db, $sellerId);
            } else {
                handleGetProduct($db, $sellerId);
            }
            break;
            
        case 'POST':
            if ($action === 'create') {
                handleCreateProduct($db, $sellerId);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
            
        case 'PUT':
            handleUpdateProduct($db, $sellerId);
            break;
            
        case 'DELETE':
            handleDeleteProduct($db, $sellerId);
            break;
            
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    sendResponse(['error' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Get all products for a seller
 */
function handleGetSellerProducts($db, $sellerId) {
    $stmt = $db->prepare("
        SELECT id, name, category, price, emoji, badge, description, stock, created_at, updated_at
        FROM products 
        WHERE seller_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$sellerId]);
    $products = $stmt->fetchAll();
    
    sendResponse([
        'success' => true,
        'products' => $products
    ]);
}

/**
 * Get a single product
 */
function handleGetProduct($db, $sellerId) {
    $productId = $_GET['id'] ?? null;
    
    if (!$productId) {
        sendResponse(['error' => 'Product ID required'], 400);
    }
    
    $stmt = $db->prepare("
        SELECT id, name, category, price, emoji, badge, description, stock, created_at, updated_at
        FROM products 
        WHERE id = ? AND seller_id = ?
    ");
    $stmt->execute([$productId, $sellerId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        sendResponse(['error' => 'Product not found'], 404);
    }
    
    sendResponse([
        'success' => true,
        'product' => $product
    ]);
}

/**
 * Create a new product
 */
function handleCreateProduct($db, $sellerId) {
    $data = getRequestData();
    
    $name = $data['name'] ?? '';
    $category = $data['category'] ?? '';
    $price = $data['price'] ?? 0;
    $emoji = $data['emoji'] ?? '';
    $badge = $data['badge'] ?? '';
    $description = $data['description'] ?? '';
    $stock = $data['stock'] ?? 100;
    
    // Validation
    if (empty($name) || empty($category) || $price <= 0) {
        sendResponse(['error' => 'Name, category, and valid price are required'], 400);
    }
    
    // Validate category
    $validCategories = ['hoodies', 'tshirts', 'jackets', 'accessories'];
    if (!in_array($category, $validCategories)) {
        sendResponse(['error' => 'Invalid category'], 400);
    }
    
    // Create product
    $stmt = $db->prepare("
        INSERT INTO products (seller_id, name, category, price, emoji, badge, description, stock)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$sellerId, $name, $category, $price, $emoji, $badge, $description, $stock]);
    
    $productId = $db->lastInsertId();
    
    // Get created product
    $stmt = $db->prepare("
        SELECT id, name, category, price, emoji, badge, description, stock, created_at, updated_at
        FROM products 
        WHERE id = ?
    ");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    sendResponse([
        'success' => true,
        'message' => 'Product created successfully',
        'product' => $product
    ], 201);
}

/**
 * Update a product
 */
function handleUpdateProduct($db, $sellerId) {
    $data = getRequestData();
    $productId = $data['id'] ?? $_GET['id'] ?? null;
    
    if (!$productId) {
        sendResponse(['error' => 'Product ID required'], 400);
    }
    
    // Verify product belongs to seller
    $stmt = $db->prepare("SELECT id FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$productId, $sellerId]);
    if (!$stmt->fetch()) {
        sendResponse(['error' => 'Product not found or unauthorized'], 404);
    }
    
    // Build update query dynamically
    $updates = [];
    $params = [];
    
    $fields = ['name', 'category', 'price', 'emoji', 'badge', 'description', 'stock'];
    foreach ($fields as $field) {
        if (isset($data[$field])) {
            $updates[] = "$field = ?";
            $params[] = $data[$field];
        }
    }
    
    if (empty($updates)) {
        sendResponse(['error' => 'No fields to update'], 400);
    }
    
    $params[] = $productId;
    $params[] = $sellerId;
    
    $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = ? AND seller_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    
    // Get updated product
    $stmt = $db->prepare("
        SELECT id, name, category, price, emoji, badge, description, stock, created_at, updated_at
        FROM products 
        WHERE id = ?
    ");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    
    sendResponse([
        'success' => true,
        'message' => 'Product updated successfully',
        'product' => $product
    ]);
}

/**
 * Delete a product
 */
function handleDeleteProduct($db, $sellerId) {
    $productId = $_GET['id'] ?? null;
    
    if (!$productId) {
        sendResponse(['error' => 'Product ID required'], 400);
    }
    
    // Verify product belongs to seller
    $stmt = $db->prepare("SELECT id FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$productId, $sellerId]);
    if (!$stmt->fetch()) {
        sendResponse(['error' => 'Product not found or unauthorized'], 404);
    }
    
    // Delete product
    $stmt = $db->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$productId, $sellerId]);
    
    sendResponse([
        'success' => true,
        'message' => 'Product deleted successfully'
    ]);
}

?>

