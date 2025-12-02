<?php
require_once 'includes/functions.php';
requireLogin();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

// Handle order placement
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $duration = sanitizeInput($_POST['duration'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);

    if (in_array($duration, ['1h', '3h', '5h40', '8h', '10h', '12h', '24h']) && $price > 0) {
        $result = createOrder($userId, $duration, $price);
        if ($result['success']) {
            $message = 'Order placed successfully!';
        } else {
            $message = 'Failed to place order: ' . $result['message'];
        }
    } else {
        $message = 'Invalid order details';
    }
}

// Get data
$rdpPackages = getAvailableRDP();
$userOrders = getUserOrders($userId);

// Price calculation function
function calculatePrice($duration) {
    $hours = (int) str_replace(['h', 'H'], '', $duration);
    // Base price per hour
    return $hours * 2.50;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - RDP App</title>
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
            max-width: 1200px;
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .section {
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
            border-bottom: 2px solid #8a2be2;
            padding-bottom: 0.5rem;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: rgba(26, 26, 46, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3),
                        0 0 15px rgba(138, 43, 226, 0.1);
            border: 1px solid rgba(138, 43, 226, 0.2);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4),
                        0 0 25px rgba(138, 43, 226, 0.2);
        }

        .card-title {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: #fff;
        }

        .card-content {
            color: #b0b0b0;
            line-height: 1.6;
        }

        .rdp-specs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
        }

        .spec-label {
            font-weight: bold;
            color: #8a2be2;
        }

        .order-form {
            background: rgba(26, 26, 46, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3),
                        0 0 15px rgba(138, 43, 226, 0.1);
            border: 1px solid rgba(138, 43, 226, 0.2);
            backdrop-filter: blur(10px);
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

        select, input[type="number"] {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid rgba(138, 43, 226, 0.3);
            border-radius: 10px;
            background: rgba(15, 15, 35, 0.8);
            color: #e0e0e0;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        select:focus, input[type="number"]:focus {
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

        .rdp-details {
            background: rgba(15, 15, 35, 0.5);
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1rem;
            border: 1px solid rgba(138, 43, 226, 0.3);
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .detail-label {
            font-weight: bold;
            color: #8a2be2;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .order-form {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">RDP App</div>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($userName); ?></span>
                <form method="POST" action="logout.php" style="display: inline;">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'success') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <section class="section">
            <h2 class="section-title">Available RDP Packages</h2>
            <div class="cards-grid">
                <?php foreach ($rdpPackages as $rdp): ?>
                    <div class="card">
                        <h3 class="card-title"><?php echo htmlspecialchars($rdp['os']); ?></h3>
                        <div class="card-content">
                            <div class="rdp-specs">
                                <div class="spec-item">
                                    <span class="spec-label">RAM:</span>
                                    <span><?php echo htmlspecialchars($rdp['ram']); ?></span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">CPU:</span>
                                    <span><?php echo htmlspecialchars($rdp['cpu']); ?></span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Host:</span>
                                    <span><?php echo htmlspecialchars($rdp['host']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Place New Order</h2>
            <div class="order-form">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="duration">Duration</label>
                        <select id="duration" name="duration" required onchange="updatePrice()">
                            <option value="">Select duration</option>
                            <option value="1h">1 Hour - $2.50</option>
                            <option value="3h">3 Hours - $7.50</option>
                            <option value="5h40">5.40 Hours - $13.50</option>
                            <option value="8h">8 Hours - $20.00</option>
                            <option value="10h">10 Hours - $25.00</option>
                            <option value="12h">12 Hours - $30.00</option>
                            <option value="24h">24 Hours - $60.00</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Total Price ($)</label>
                        <input type="number" id="price" name="price" step="0.01" readonly required>
                    </div>

                    <button type="submit" name="place_order" class="btn">Place Order</button>
                </form>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Your Orders</h2>
            <div class="cards-grid">
                <?php if (empty($userOrders)): ?>
                    <div class="card">
                        <h3 class="card-title">No orders yet</h3>
                        <div class="card-content">
                            You haven't placed any orders yet. Place your first order above!
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($userOrders as $order): ?>
                        <div class="card">
                            <h3 class="card-title">Order #<?php echo $order['id']; ?></h3>
                            <div class="card-content">
                                <div class="spec-item">
                                    <span class="spec-label">Duration:</span>
                                    <span><?php echo htmlspecialchars($order['duration']); ?></span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Price:</span>
                                    <span>$<?php echo number_format($order['price'], 2); ?></span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Status:</span>
                                    <span class="order-status status-<?php echo $order['order_status']; ?>">
                                        <?php echo htmlspecialchars($order['order_status']); ?>
                                    </span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">Ordered:</span>
                                    <span><?php echo date('M j, Y H:i', strtotime($order['created_at'])); ?></span>
                                </div>

                                <?php if ($order['order_status'] === 'completed' && $order['rdp_id']): ?>
                                    <div class="rdp-details">
                                        <h4 style="color: #8a2be2; margin-bottom: 0.5rem;">RDP Details</h4>
                                        <div class="detail-item">
                                            <span class="detail-label">Host/IP:</span>
                                            <span><?php echo htmlspecialchars($order['host']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Username:</span>
                                            <span><?php echo htmlspecialchars($order['username']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Password:</span>
                                            <span><?php echo htmlspecialchars($order['password']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Expires:</span>
                                            <span><?php echo $order['expiration_time'] ? date('M j, Y H:i', strtotime($order['expiration_time'])) : 'N/A'; ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <script>
        function updatePrice() {
            const durationSelect = document.getElementById('duration');
            const priceInput = document.getElementById('price');
            const selectedOption = durationSelect.options[durationSelect.selectedIndex];

            if (selectedOption.value) {
                const priceText = selectedOption.text;
                const price = priceText.match(/\$(\d+\.?\d*)/);
                if (price) {
                    priceInput.value = price[1];
                }
            } else {
                priceInput.value = '';
            }
        }

        // Initialize price on page load if duration is pre-selected
        document.addEventListener('DOMContentLoaded', function() {
            updatePrice();
        });
    </script>
</body>
</html>
