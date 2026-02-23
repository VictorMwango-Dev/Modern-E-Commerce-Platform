<?php
/**
 * Authentication API Endpoints
 * Handles user registration, login, and session management
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $db = getDBConnection();
    
    switch ($method) {
        case 'POST':
            $data = getRequestData();
            
            switch ($action) {
                case 'register':
                    handleRegister($db, $data);
                    break;
                case 'login':
                    handleLogin($db, $data);
                    break;
                case 'google':
                    handleGoogleAuth($db, $data);
                    break;
                default:
                    sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
            
        case 'GET':
            if ($action === 'check') {
                handleCheckSession($db);
            } else {
                sendResponse(['error' => 'Invalid action'], 400);
            }
            break;
            
        default:
            sendResponse(['error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    sendResponse(['error' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Handle user registration
 */
function handleRegister($db, $data) {
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $role = $data['role'] ?? 'buyer';
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        sendResponse(['error' => 'Name, email, and password are required'], 400);
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(['error' => 'Invalid email format'], 400);
    }
    
    if (strlen($password) < 6) {
        sendResponse(['error' => 'Password must be at least 6 characters'], 400);
    }
    
    // Validate role
    if (!in_array($role, ['buyer', 'seller'])) {
        $role = 'buyer';
    }
    
    // Check if user exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        sendResponse(['error' => 'Email already registered'], 409);
    }
    
    // Create user
    $hashedPassword = hashPassword($password);
    $stmt = $db->prepare("INSERT INTO users (name, email, password, role, provider) VALUES (?, ?, ?, ?, 'local')");
    $stmt->execute([$name, $email, $hashedPassword, $role]);
    
    $userId = $db->lastInsertId();
    
    // Return user data (without password)
    $stmt = $db->prepare("SELECT id, name, email, role, provider, picture, created_at FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    sendResponse([
        'success' => true,
        'message' => 'Registration successful',
        'user' => $user
    ], 201);
}

/**
 * Handle user login
 */
function handleLogin($db, $data) {
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        sendResponse(['error' => 'Email and password are required'], 400);
    }
    
    // Find user
    $stmt = $db->prepare("SELECT id, name, email, password, role, provider, picture FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        sendResponse(['error' => 'Invalid email or password'], 401);
    }
    
    // Verify password
    if (!verifyPassword($password, $user['password'])) {
        sendResponse(['error' => 'Invalid email or password'], 401);
    }
    
    // Remove password from response
    unset($user['password']);
    
    sendResponse([
        'success' => true,
        'message' => 'Login successful',
        'user' => $user
    ]);
}

/**
 * Handle Google authentication
 */
function handleGoogleAuth($db, $data) {
    $email = $data['email'] ?? '';
    $name = $data['name'] ?? '';
    $googleId = $data['google_id'] ?? $data['sub'] ?? '';
    $picture = $data['picture'] ?? '';
    
    if (empty($email)) {
        sendResponse(['error' => 'Email is required'], 400);
    }
    
    // Check if user exists by email or google_id
    $stmt = $db->prepare("SELECT id, name, email, role, provider, picture FROM users WHERE email = ? OR google_id = ?");
    $stmt->execute([$email, $googleId]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Update user info if needed
        if (!empty($googleId) && empty($user['google_id'])) {
            $stmt = $db->prepare("UPDATE users SET google_id = ?, provider = 'google', picture = ? WHERE id = ?");
            $stmt->execute([$googleId, $picture, $user['id']]);
            $user['picture'] = $picture;
        }
    } else {
        // Create new user (default to buyer for Google sign-in)
        $stmt = $db->prepare("INSERT INTO users (name, email, google_id, role, provider, picture) VALUES (?, ?, ?, 'buyer', 'google', ?)");
        $stmt->execute([$name, $email, $googleId, $picture]);
        
        $userId = $db->lastInsertId();
        $stmt = $db->prepare("SELECT id, name, email, role, provider, picture, created_at FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
    }
    
    sendResponse([
        'success' => true,
        'message' => 'Authentication successful',
        'user' => $user
    ]);
}

/**
 * Check user session
 */
function handleCheckSession($db) {
    $userId = $_GET['user_id'] ?? null;
    
    if (!$userId) {
        sendResponse(['error' => 'User ID required'], 400);
    }
    
    $stmt = $db->prepare("SELECT id, name, email, role, provider, picture FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user) {
        sendResponse(['error' => 'User not found'], 404);
    }
    
    sendResponse([
        'success' => true,
        'user' => $user
    ]);
}

?>

