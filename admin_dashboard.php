<?php
require_once 'includes/functions.php';
requireAdmin();

$adminId = $_SESSION['user_id'];
$message = '';

// Handle RDP management
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_rdp'])) {
        $host = sanitizeInput($_POST['host'] ?? '');
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['rdp_password'] ?? '';
        $os = sanitizeInput($_POST['os'] ?? '');
        $ram = sanitizeInput($_POST['ram'] ?? '');
        $cpu = sanitizeInput($_POST['cpu'] ?? '');

        $result = addRDP($host, $username, $password, $os, $ram, $cpu);
        if ($result['success']) {
            $message = 'RDP added successfully!';
        } else {
            $message = 'Failed to add RDP: ' . $result['message'];
        }
    } elseif (isset($_POST['update_order_status'])) {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status = sanitizeInput($_POST['status'] ?? '');

        if (in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
            $result = updateOrderStatus($orderId, $status, $adminId);
            if ($result['success']) {
                $message = 'Order status updated successfully!';
            } else {
                $message = 'Failed to update order status: ' . $result['message'];
            }
        }
    } elseif (isset($_POST['assign_rdp'])) {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $rdpId = (int) ($_POST['rdp_id'] ?? 0);

        $result = assignRDPToOrder($orderId, $rdpId, $adminId);
        if ($result['success']) {
            $message = 'RDP assigned to order successfully!';
        } else {
            $message = 'Failed to assign RDP: ' . $result['message'];
        }
    } elseif (isset($_POST['ban_unban_user'])) {
        $userId = (int) ($_POST['user_id'] ?? 0);
        $ban = isset($_POST['ban']);

        $result = banUnbanUser($userId, $ban, $adminId);
        if ($result['success']) {
            $message = $ban ? 'User banned successfully!' : 'User unbanned successfully!';
        } else {
            $message = 'Failed to update user status: ' . $result['message'];
        }
    }
}

// Get data
$allRDP = getAvailableRDP();
$allOrders = getAllOrders();
$allUsers = getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RDP App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            color: #e0e0e0;
            min-height: 100vh;
        }

        .header {
            background: rgba(26, 26, 46, 0.95);
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(138, 43, 226, 0.2);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #8a2be2;
            text-shadow: 0 0 10px rgba(138, 43, 226, 0.5);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            padding: 0.5rem 1rem;
            border: 1px solid rgba(138, 43, 226, 0.3);
            border-radius: 5px;
            background: transparent;
            color: #8a2be2;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(138, 43, 226, 0.2);
            box-shadow: 0 0 10px rgba(138, 43, 226, 0.3);
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 80px;
            width: 250px;
            height: calc(100vh - 80px);
            background: rgba(26, 26, 46, 0.95);
            border-right: 1px solid rgba(138, 43, 226, 0.2);
            backdrop-filter: blur(10px);
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 90;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar-toggle {
            position: fixed;
            left: 1rem;
            top: 90px;
            background: rgba(138, 43, 226, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background: #8a2be2;
            box-shadow: 0 0 15px rgba(138, 43, 226, 0.5);
        }

        .sidebar-menu {
            padding: 1rem;
        }

        .menu-item {
            display: block;
            padding: 0.75rem 1rem;
            color: #b0b0b0;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(138, 43, 226, 0.2);
            color: #8a2be2;
        }

        .container {
            margin-left: 0;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            transition: margin-left 0.3s ease;
        }

        .sidebar.open ~ .container {
            margin-left: 250px;
        }

        .section {
            margin-bottom: 3rem;
            background: rgba(26, 26, 46, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3),
                        0 0 15px rgba(138, 43, 226, 0.1);
            border: 1px solid rgba(138, 43, 226, 0.2);
            backdrop-filter: blur(10px);
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
            border-bottom: 2px solid #8a2be2;
            padding-bottom: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #b0b0b0;
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid rgba(138, 43, 226, 0.3);
            border-radius: 10px;
            background: rgba(15, 15, 35, 0.8);
            color: #e0e0e0;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #8a2be2;
            box-shadow: 0 0 10px rgba(138, 43, 226, 0.3);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #8a2be2 0%, #4b0082 100%);
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(138, 43, 226, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }

        .btn-danger:hover {
            box-shadow: 0 10px 20px rgba(220, 53, 69, 0.4);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid rgba(138, 43, 226, 0.2);
        }

        .table th {
            background: rgba(138, 43, 226, 0.1);
            color: #8a2be2;
            font-weight: 600;
        }

        .table tr:hover {
            background: rgba(138, 43, 226, 0.05);
        }

        .message {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28a745;
        }

        .error {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }

        .order-status {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .status-processing {
            background: rgba(23, 162, 184, 0.2);
            color: #17a2b8;
        }

        .status-completed {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .user-status {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .status-banned {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .form-inline {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .form-inline select,
        .form-inline .btn {
            flex: 1;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .sidebar.open ~ .container {
                margin-left: 200px;
            }

            .container {
                padding: 1rem;
            }

            .section {
                padding: 1.5rem;
            }

            .table th,
            .table td {
                padding: 0.5rem;
                font-size: 0.9rem;
            }

            .form-inline {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">RDP App - Admin</div>
            <div class="user-info">
                <span>Welcome, Admin</span>
                <form method="POST" action="logout.php" style="display: inline;">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-menu">
            <a href="#rdp-management" class="menu-item" onclick="showSection('rdp')">RDP Management</a>
            <a href="#order-management" class="menu-item" onclick="showSection('orders')">Order Management</a>
            <a href="#user-management" class="menu-item" onclick="showSection('users')">User Management</a>
        </div>
    </nav>

    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'success') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <section id="rdp-section" class="section">
            <h2 class="section-title">RDP Management</h2>

            <h3>Add New RDP</h3>
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="host">Host/IP</label>
                        <input type="text" id="host" name="host" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="rdp_password">Password</label>
                        <input type="password" id="rdp_password" name="rdp_password" required>
                    </div>
                    <div class="form-group">
                        <label for="os">OS</label>
                        <input type="text" id="os" name="os" placeholder="e.g., Windows Server 2019" required>
                    </div>
                    <div class="form-group">
                        <label for="ram">RAM</label>
                        <input type="text" id="ram" name="ram" placeholder="e.g., 8GB" required>
                    </div>
                    <div class="form-group">
                        <label for="cpu">CPU</label>
                        <input type="text" id="cpu" name="cpu" placeholder="e.g., 4 cores" required>
                    </div>
                </div>
                <button type="submit" name="add_rdp" class="btn">Add RDP</button>
            </form>

            <h3 style="margin-top: 2rem;">Available RDP Packages</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Host</th>
                        <th>OS</th>
                        <th>RAM</th>
                        <th>CPU</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allRDP as $rdp): ?>
                        <tr>
                            <td><?php echo $rdp['id']; ?></td>
                            <td><?php echo htmlspecialchars($rdp['host']); ?></td>
                            <td><?php echo htmlspecialchars($rdp['os']); ?></td>
                            <td><?php echo htmlspecialchars($rdp['ram']); ?></td>
                            <td><?php echo htmlspecialchars($rdp['cpu']); ?></td>
                            <td><?php echo htmlspecialchars($rdp['status']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($rdp['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section id="orders-section" class="section">
            <h2 class="section-title">Order Management</h2>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>RDP Assigned</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allOrders as $order): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?> (<?php echo htmlspecialchars($order['user_email']); ?>)</td>
                            <td><?php echo htmlspecialchars($order['duration']); ?></td>
                            <td>$<?php echo number_format($order['price'], 2); ?></td>
                            <td><span class="order-status status-<?php echo $order['order_status']; ?>"><?php echo htmlspecialchars($order['order_status']); ?></span></td>
                            <td><?php echo $order['rdp_id'] ? 'Yes (' . htmlspecialchars($order['host']) . ')' : 'No'; ?></td>
                            <td><?php echo date('M j, Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <form method="POST" action="" class="form-inline">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <input type="hidden" name="update_order_status" value="1">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="">Change Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="processing">Processing</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn">Update</button>
                                </form>
                                <?php if ($order['order_status'] === 'processing' && !$order['rdp_id']): ?>
                                    <form method="POST" action="" style="margin-top: 0.5rem;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="rdp_id" required>
                                            <option value="">Assign RDP</option>
                                            <?php foreach ($allRDP as $rdp): ?>
                                                <option value="<?php echo $rdp['id']; ?>"><?php echo htmlspecialchars($rdp['host'] . ' - ' . $rdp['os']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="assign_rdp" class="btn">Assign</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section id="users-section" class="section">
            <h2 class="section-title">User Management</h2>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allUsers as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td>
                                <span class="user-status status-<?php echo $user['banned'] ? 'banned' : 'active'; ?>">
                                    <?php echo $user['banned'] ? 'Banned' : 'Active'; ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <?php if ($user['banned']): ?>
                                        <button type="submit" name="ban_unban_user" class="btn">Unban</button>
                                    <?php else: ?>
                                        <button type="submit" name="ban_unban_user" class="btn btn-danger">
                                            <input type="hidden" name="ban" value="1">Ban
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        function showSection(sectionName) {
            // Remove active class from all menu items
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });

            // Add active class to clicked item
            event.target.classList.add('active');

            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.style.display = 'none';
            });

            // Show selected section
            const targetSection = document.getElementById(sectionName + '-section');
            if (targetSection) {
                targetSection.style.display = 'block';
            }
        }

        // Show RDP section by default
        document.addEventListener('DOMContentLoaded', function() {
            showSection('rdp');
            document.querySelector('.menu-item').classList.add('active');
        });
    </script>
</body>
</html>
