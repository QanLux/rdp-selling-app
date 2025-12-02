<?php
require_once 'db.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// User authentication functions
function registerUser($name, $email, $password) {
    global $pdo;

    // Validate input
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email format'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters'];
    }

    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        // Hash password and insert user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword]);

        return ['success' => true, 'message' => 'Registration successful'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

function loginUser($email, $password) {
    global $pdo;

    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Email and password are required'];
    }

    try {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role, banned FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        if ($user['banned']) {
            return ['success' => false, 'message' => 'Account is banned'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        return ['success' => true, 'message' => 'Login successful'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
    }
}

function logoutUser() {
    session_destroy();
    return ['success' => true, 'message' => 'Logged out successfully'];
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: user_dashboard.php');
        exit;
    }
}

// RDP functions
function getAvailableRDP() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM rdp_list WHERE status = 'available' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getRDPById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM rdp_list WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Order functions
function createOrder($userId, $duration, $price) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, duration, price) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $duration, $price]);
        return ['success' => true, 'order_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function getUserOrders($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT o.*, r.host, r.username, r.password, r.os, r.ram, r.cpu
            FROM orders o
            LEFT JOIN rdp_list r ON o.rdp_id = r.id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getAllOrders() {
    global $pdo;
    try {
        $stmt = $pdo->query("
            SELECT o.*, u.name as user_name, u.email as user_email, r.host, r.username, r.password, r.os, r.ram, r.cpu
            FROM orders o
            JOIN users u ON o.user_id = u.id
            LEFT JOIN rdp_list r ON o.rdp_id = r.id
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function updateOrderStatus($orderId, $status, $adminId = null) {
    global $pdo;
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->execute([$status, $orderId]);

        if ($adminId) {
            $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)");
            $stmt->execute([$adminId, "Updated order #$orderId status to $status"]);
        }

        $pdo->commit();
        return ['success' => true];
    } catch (PDOException $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function assignRDPToOrder($orderId, $rdpId, $adminId) {
    global $pdo;
    try {
        $pdo->beginTransaction();

        // Get order details
        $stmt = $pdo->prepare("SELECT duration FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception('Order not found');
        }

        // Calculate expiration time
        $durationHours = (int) str_replace(['h', 'H'], '', $order['duration']);
        $expirationTime = date('Y-m-d H:i:s', strtotime("+$durationHours hours"));

        // Update order
        $stmt = $pdo->prepare("UPDATE orders SET rdp_id = ?, order_status = 'completed', expiration_time = ? WHERE id = ?");
        $stmt->execute([$rdpId, $expirationTime, $orderId]);

        // Update RDP status
        $stmt = $pdo->prepare("UPDATE rdp_list SET status = 'assigned', expiration_date = ? WHERE id = ?");
        $stmt->execute([$expirationTime, $rdpId]);

        // Log action
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)");
        $stmt->execute([$adminId, "Assigned RDP #$rdpId to order #$orderId"]);

        $pdo->commit();
        return ['success' => true];
    } catch (Exception $e) {
        $pdo->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// User management functions (admin only)
function getAllUsers() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT id, name, email, role, banned, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function banUnbanUser($userId, $ban, $adminId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE users SET banned = ? WHERE id = ?");
        $stmt->execute([$ban ? 1 : 0, $userId]);

        $action = $ban ? 'banned' : 'unbanned';
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)");
        $stmt->execute([$adminId, "User #$userId $action"]);

        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function resetUserPassword($userId, $newPassword, $adminId) {
    global $pdo;
    try {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $userId]);

        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)");
        $stmt->execute([$adminId, "Reset password for user #$userId"]);

        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// RDP management functions (admin only)
function addRDP($host, $username, $password, $os, $ram, $cpu) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO rdp_list (host, username, password, os, ram, cpu) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$host, $username, $password, $os, $ram, $cpu]);
        return ['success' => true, 'rdp_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function updateRDP($id, $host, $username, $password, $os, $ram, $cpu) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE rdp_list SET host = ?, username = ?, password = ?, os = ?, ram = ?, cpu = ? WHERE id = ?");
        $stmt->execute([$host, $username, $password, $os, $ram, $cpu, $id]);
        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function deleteRDP($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM rdp_list WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// Utility functions
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>
