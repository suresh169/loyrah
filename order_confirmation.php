<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Get order details
$order_query = "SELECT o.*, da.* FROM orders o 
                JOIN delivery_addresses da ON o.delivery_address_id = da.id 
                WHERE o.id = $order_id AND o.user_id = $user_id";
$order = $conn->query($order_query)->fetch_assoc();

if (!$order) {
    header("Location: index.php");
    exit();
}

// Get order items
$items_query = "SELECT oi.*, p.name, p.image_url FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $order_id";
$items = $conn->query($items_query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .confirmation-container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .success-card {
            background: white;
            border-radius: 12px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #388e3c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .success-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .success-title {
            font-size: 2rem;
            font-weight: 700;
            color: #212121;
            margin-bottom: 0.5rem;
        }

        .order-number {
            font-size: 1.2rem;
            color: #2874f0;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .success-message {
            color: #878787;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .order-details-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #212121;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .info-label {
            color: #878787;
            font-weight: 500;
        }

        .info-value {
            color: #212121;
            font-weight: 600;
        }

        .product-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #212121;
        }

        .address-box {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            line-height: 1.8;
            color: #212121;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .btn-primary {
            background: #2874f0;
            color: white;
        }

        .btn-primary:hover {
            background: #1c5bbf;
        }

        .btn-secondary {
            background: white;
            color: #2874f0;
            border: 1px solid #2874f0;
        }

        .btn-secondary:hover {
            background: #f5f9ff;
        }
    </style>
</head>

<body>
    <div class="confirmation-container">
        <!-- Success Message -->
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="success-title">Order Placed Successfully!</h1>
            <div class="order-number">Order #<?php echo $order['order_number']; ?></div>
            <p class="success-message">
                Thank you for shopping with Laryoh Fashion. Your order has been confirmed and will be delivered soon.
            </p>
        </div>

        <!-- Order Details -->
        <div class="order-details-card">
            <h2 class="section-title">Order Information</h2>
            <div class="info-row">
                <span class="info-label">Order Number</span>
                <span class="info-value"><?php echo $order['order_number']; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Order Date</span>
                <span class="info-value"><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment Method</span>
                <span class="info-value"><?php echo strtoupper($order['payment_method']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Order Status</span>
                <span class="info-value" style="color: #fb641b;"><?php echo $order['order_status']; ?></span>
            </div>
            <div class="info-row" style="border-bottom: none;">
                <span class="info-label">Total Amount</span>
                <span class="info-value"
                    style="font-size: 1.3rem; color: #388e3c;">₹<?php echo number_format($order['total_amount']); ?></span>
            </div>
        </div>

        <!-- Order Items -->
        <div class="order-details-card">
            <h2 class="section-title">Order Items</h2>
            <?php while ($item = $items->fetch_assoc()): ?>
                <div class="product-item">
                    <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>" class="product-image">
                    <div class="product-details">
                        <div class="product-name"><?php echo $item['name']; ?></div>
                        <div style="color: #878787; margin-bottom: 0.5rem;">Quantity: <?php echo $item['quantity']; ?> |
                            Size: <?php echo isset($item['size']) ? $item['size'] : ''; ?></div>
                        <div class="product-price">₹<?php echo number_format($item['price'] * $item['quantity']); ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Delivery Address -->
        <div class="order-details-card">
            <h2 class="section-title">Delivery Address</h2>
            <div class="address-box">
                <strong><?php echo $order['full_name']; ?></strong><br>
                <?php echo $order['address_line1']; ?><br>
                <?php echo $order['address_line2'] ? $order['address_line2'] . '<br>' : ''; ?>
                <?php echo $order['city']; ?>, <?php echo $order['state']; ?> - <?php echo $order['pincode']; ?><br>
                Phone: <?php echo $order['phone']; ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="user/dashboard.php" class="btn btn-secondary">
                <i class="fas fa-list"></i> View All Orders
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>

</html>