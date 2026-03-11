<?php
session_start();
include 'db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$cart_sql = "SELECT c.*, p.name, p.price, p.offer_price, p.image_url, p.category 
             FROM cart c 
             JOIN products p ON c.product_id = p.id 
             WHERE c.user_id = $user_id 
             ORDER BY c.created_at DESC";
$cart_result = $conn->query($cart_sql);

// Calculate total
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
            margin-top: 80px;
        }

        .cart-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--navy);
        }

        .cart-header h1 {
            font-family: var(--font-heading);
            font-size: 2.5rem;
            color: var(--navy);
        }

        .cart-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .cart-items {
            background: white;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 1.5rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-image {
            width: 120px;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }

        .cart-item-details h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--navy);
        }

        .cart-item-size {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .cart-item-price {
            font-weight: 700;
            color: var(--navy);
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            font-weight: 700;
            transition: 0.3s;
        }

        .qty-btn:hover {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        .qty-display {
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }

        .cart-item-actions {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-end;
        }

        .btn-remove {
            color: #e74c3c;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            transition: 0.3s;
        }

        .btn-remove:hover {
            transform: scale(1.2);
        }

        .cart-summary {
            background: white;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .summary-title {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #eee;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--navy);
        }

        .btn-checkout {
            width: 100%;
            padding: 1.2rem;
            margin-top: 1.5rem;
            background: #2c3e50;
            color: white;
            border: none;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
            border-radius: 4px;
        }

        .btn-checkout:hover {
            background: #1a252f;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-cart i {
            font-size: 5rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        .empty-cart h2 {
            font-family: var(--font-heading);
            color: #666;
            margin-bottom: 1rem;
        }

        .btn-continue {
            display: inline-block;
            padding: 1rem 2rem;
            background: var(--navy);
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 1rem;
            transition: 0.3s;
        }

        .btn-continue:hover {
            background: var(--forest);
        }

        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }

            .cart-item {
                grid-template-columns: 80px 1fr;
            }

            .cart-item-actions {
                grid-column: 2;
                flex-direction: row;
                justify-content: space-between;
                margin-top: 1rem;
            }
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="cart-container">
        <?php if ($cart_result->num_rows > 0): ?>
            <div class="cart-header">
                <h1>Shopping Cart (<?php echo $cart_result->num_rows; ?> items)</h1>
            </div>

            <div class="cart-content">
                <div class="cart-items">
                    <?php while ($item = $cart_result->fetch_assoc()):
                        $original_price = $item['price'];
                        $offer_price = isset($item['offer_price']) ? floatval($item['offer_price']) : 0;
                        
                        // Determine active price
                        $price = ($offer_price > 0) ? $offer_price : $original_price;

                        if (!is_numeric($price)) {
                             // Fallback cleanup if needed (though floatval above handles it mostly)
                            if (preg_match('/(\d+)\s*$/', $price, $matches)) {
                                $price = floatval($matches[1]);
                            } else {
                                $price = floatval(preg_replace('/[^0-9.]/', '', $price));
                            }
                        }
                        
                        $item_total = $price * $item['quantity'];
                        $total += $item_total;
                        ?>
                        <div class="cart-item" data-cart-id="<?php echo $item['id']; ?>">
                            <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>"
                                class="cart-item-image">

                            <div class="cart-item-details">
                                <h3><?php echo $item['name']; ?></h3>
                                <?php if ($item['size']): ?>
                                    <div class="cart-item-size">Size: <?php echo $item['size']; ?></div>
                                <?php endif; ?>

                                <div class="cart-item-price">
                                    <?php if ($offer_price > 0): ?>
                                        <span style="text-decoration: line-through; color: #999; font-size: 0.9em;">₹<?php echo number_format($original_price, 0); ?></span>
                                        <span style="color: #e74c3c;">₹<?php echo number_format($offer_price, 0); ?></span>
                                    <?php else: ?>
                                        ₹<?php echo number_format($price, 0); ?>
                                    <?php endif; ?>
                                </div>

                                <div class="quantity-controls">
                                    <button class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                                    <span class="qty-display"
                                        id="qty-<?php echo $item['id']; ?>"><?php echo $item['quantity']; ?></span>
                                    <button class="qty-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                                </div>
                            </div>

                            <div class="cart-item-actions">
                                <button class="btn-remove" onclick="removeItem(<?php echo $item['id']; ?>)" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div style="font-weight: 700; font-size: 1.2rem; color: var(--navy);">
                                    ₹<?php echo number_format($item_total, 0); ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="cart-summary">
                    <h2 class="summary-title">Order Summary</h2>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">₹<?php echo number_format($total, 0); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Shipping</span>
                        <span style="color: #27ae60;">FREE</span>
                    </div>

                    <div class="summary-row">
                        <span>Tax (included)</span>
                        <span>₹0</span>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span id="total">₹<?php echo number_format($total, 0); ?></span>
                    </div>

                    <button class="btn-checkout" onclick="window.location.href='checkout.php'">Proceed to Checkout</button>

                    <a href="collection.php"
                        style="display: block; text-align: center; margin-top: 1rem; color: var(--navy); text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Your cart is empty</h2>
                <p>Add some items to get started!</p>
                <a href="collection.php" class="btn-continue">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="js/script.js?v=<?php echo time(); ?>"></script>
    <script>
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
    <script>
        function updateQuantity(cartId, change) {
            const qtyElement = document.getElementById('qty-' + cartId);
            let currentQty = parseInt(qtyElement.textContent);
            let newQty = currentQty + change;

            if (newQty < 1) {
                if (confirm('Remove this item from cart?')) {
                    removeItem(cartId);
                }
                return;
            }

            fetch('api/update_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `cart_id=${cartId}&quantity=${newQty}`
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        qtyElement.textContent = newQty;
                        location.reload(); // Reload to update totals
                    } else {
                        alert(data.message);
                    }
                });
        }

        function removeItem(cartId) {
            fetch('api/remove_from_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `cart_id=${cartId}`
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
        }
    </script>
    <?php include 'footer.php'; ?>
</body>

</html>