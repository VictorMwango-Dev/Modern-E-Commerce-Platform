<?php
/**
 * Orders API Endpoints
 * Handles order creation and retrieval
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $db = getDBConnection();
    
    switch ($method) {
        case 'POST':
            handleCreateOrder($db);
            break;
            
        case 'GET':
            if ($action === 'user') {
                handleGetUserOrders($db);
            } else {
                handleGetOrder($db);
            }
            break;
            
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    sendResponse(['error' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Create a new order
 */
function handleCreateOrder($db) {
    $data = getRequestData();
    
    // Validate required fields
    $required = ['fullName', 'email', 'phone', 'address', 'city', 'zipCode', 'country', 'items', 'total'];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            sendResponse(['error' => "Field '$field' is required"], 400);
        }
    }
    
    // Validate items
    if (!is_array($data['items']) || empty($data['items'])) {
        sendResponse(['error' => 'Order must contain at least one item'], 400);
    }
    
    // Get user_id if provided
    $userId = $data['user_id'] ?? null;
    
    // Calculate total from items
    $calculatedTotal = 0;
    foreach ($data['items'] as $item) {
        $calculatedTotal += ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
    }
    
    // Start transaction
    $db->beginTransaction();
    
    try {
        // Create order
        $stmt = $db->prepare("
            INSERT INTO orders (user_id, full_name, email, phone, address, city, zip_code, country, total, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([
            $userId,
            $data['fullName'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['city'],
            $data['zipCode'],
            $data['country'],
            $calculatedTotal
        ]);
        
        $orderId = $db->lastInsertId();
        
        // Create order items
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        foreach ($data['items'] as $item) {
            $productId = $item['id'] ?? null;
            $productName = $item['name'] ?? 'Unknown Product';
            $quantity = $item['quantity'] ?? 1;
            $price = $item['price'] ?? 0;
            
            $stmt->execute([$orderId, $productId, $productName, $quantity, $price]);
        }
        
        $db->commit();
        
        // Get created order with items
        $stmt = $db->prepare("
            SELECT o.*, 
                   JSON_ARRAYAGG(
                       JSON_OBJECT(
                           'id', oi.product_id,
                           'name', oi.product_name,
                           'quantity', oi.quantity,
                           'price', oi.price
                       )
                   ) as items
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.id = ?
            GROUP BY o.id
        ");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        
        if ($order && isset($order['items'])) {
            $order['items'] = json_decode($order['items'], true);
        }
        
        sendResponse([
            'success' => true,
            'message' => 'Order created successfully',
            'order' => $order
        ], 201);
        
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

/**
 * Get order by ID
 */
function handleGetOrder($db) {
    $orderId = $_GET['id'] ?? null;
    
    if (!$orderId) {
        sendResponse(['error' => 'Order ID required'], 400);
    }
    
    // Get order
    $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    
    if (!$order) {
        sendResponse(['error' => 'Order not found'], 404);
    }
    
    // Get order items
    $stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$orderId]);
    $order['items'] = $stmt->fetchAll();
    
    sendResponse([
        'success' => true,
        'order' => $order
    ]);
}

/**
 * Get orders for a user
 */
function handleGetUserOrders($db) {
    $userId = $_GET['user_id'] ?? null;
    
    if (!$userId) {
        sendResponse(['error' => 'User ID required'], 400);
    }
    
    $stmt = $db->prepare("
        SELECT o.*, 
               JSON_ARRAYAGG(
                   JSON_OBJECT(
                       'id', oi.product_id,
                       'name', oi.product_name,
                       'quantity', oi.quantity,
                       'price', oi.price
                   )
               ) as items
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();
    
    // Parse JSON items
    foreach ($orders as &$order) {
        if (isset($order['items'])) {
            $order['items'] = json_decode($order['items'], true) ?? [];
        }
    }
    
    sendResponse([
        'success' => true,
        'orders' => $orders
    ]);
}

?>

