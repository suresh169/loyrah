<?php
session_start();
include 'db.php';
function sanitize_price($price_str)
{
    if (is_numeric($price_str))
        return floatval($price_str);
    if (preg_match('/(\d+)\s*$/', $price_str, $matches)) {
        return floatval($matches[1]);
    }
    return floatval(preg_replace('/[^0-9.]/', '', $price_str));
}

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();

// Get cart items or single product
$items = [];
$total = 0;

if (isset($_GET['product_id'])) {
    // Single product checkout
    $product_id = intval($_GET['product_id']);
    $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
    $size = isset($_GET['size']) ? $_GET['size'] : '';

    $product_query = $conn->query("SELECT * FROM products WHERE id = $product_id");
    if ($product = $product_query->fetch_assoc()) {
        $original_price = sanitize_price($product['price']);
        $offer_price = isset($product['offer_price']) ? floatval($product['offer_price']) : 0;
        $price = ($offer_price > 0) ? $offer_price : $original_price;
        
        $items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $price,
            'image_url' => $product['image_url'],
            'quantity' => $quantity,
            'size' => $size
        ];
        $total = $price * $quantity;
    }
} else {
    // Cart checkout
    $cart_query = $conn->query("SELECT c.*, p.name, p.price, p.offer_price, p.image_url FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");
    if ($cart_query && $cart_query->num_rows > 0) {
        while ($row = $cart_query->fetch_assoc()) {
            $original_price = sanitize_price($row['price']);
            $offer_price = isset($row['offer_price']) ? floatval($row['offer_price']) : 0;
            $price = ($offer_price > 0) ? $offer_price : $original_price;

            $items[] = [
                'id' => $row['product_id'],
                'name' => $row['name'],
                'price' => $price,
                'image_url' => $row['image_url'],
                'quantity' => $row['quantity'],
                'size' => $row['size']
            ];
            $total += $price * $row['quantity'];
        }
    }
}

// Redirect to cart if no items
if (empty($items)) {
    header("Location: cart.php");
    exit();
}

// Get user addresses
$addresses = [];
$addr_query = $conn->query("SELECT * FROM delivery_addresses WHERE user_id = $user_id ORDER BY is_default DESC");
if ($addr_query) {
    while ($addr = $addr_query->fetch_assoc()) {
        $addresses[] = $addr;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/checkout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <!-- Header -->
    <header class="checkout-header">
        <div class="header-content">
            <a href="index.php" class="brand-logo">Laryoh.</a>
            <div class="secure-badge">
                <i class="fas fa-lock"></i>
                <span>Secure Checkout</span>
            </div>
        </div>
    </header>

    <!-- Main Checkout -->
    <main class="checkout-main">
        <div class="checkout-wrapper">

            <!-- Left: Checkout Flow -->
            <div class="checkout-flow">

                <!-- Step 1: Account -->
                <div class="flow-card">
                    <div class="card-header">
                        <div class="header-left">
                            <span class="step-badge">1</span>
                            <h2>Account</h2>
                        </div>
                        <span class="status-check"><i class="fas fa-check-circle"></i> Verified</span>
                    </div>
                    <div class="card-body">
                        <div class="account-info">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo $user['email']; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Shipping -->
                <div class="flow-card">
                    <div class="card-header">
                        <div class="header-left">
                            <span class="step-badge active">2</span>
                            <h2>Shipping Address</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($addresses)): ?>
                            <div class="empty-state">
                                <i class="fas fa-map-marker-alt"></i>
                                <p>No addresses found</p>
                                <button class="btn-add" onclick="window.location.href='user/dashboard.php#addresses'">
                                    <i class="fas fa-plus"></i> Add Address
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="address-grid">
                                <?php foreach ($addresses as $index => $addr): ?>
                                    <label class="address-box">
                                        <input type="radio" name="address" value="<?php echo $addr['id']; ?>" <?php echo $index === 0 ? 'checked' : ''; ?>>
                                        <div class="address-content">
                                            <div class="address-header">
                                                <span class="address-tag"><?php echo $addr['address_type']; ?></span>
                                                <span class="radio-check"></span>
                                            </div>
                                            <div class="address-name"><?php echo $addr['full_name']; ?></div>
                                            <div class="address-text">
                                                <?php echo $addr['address_line1']; ?>,
                                                <?php echo $addr['address_line2'] ? $addr['address_line2'] . ',' : ''; ?>
                                                <?php echo $addr['city']; ?>, <?php echo $addr['state']; ?> -
                                                <?php echo $addr['pincode']; ?>
                                            </div>
                                            <div class="address-phone"><?php echo $addr['phone']; ?></div>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <button class="btn-secondary" onclick="window.location.href='user/dashboard.php#addresses'">
                                <i class="fas fa-plus"></i> Add New Address
                            </button>
                            <button class="btn-primary"
                                onclick="document.getElementById('step3').style.display='block'; document.getElementById('step3').scrollIntoView({behavior: 'smooth'});">
                                Continue to Review
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Step 3: Review Order -->
                <div class="flow-card" id="step3" style="display: none;">
                    <div class="card-header">
                        <div class="header-left">
                            <span class="step-badge">3</span>
                            <h2>Review Order</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="items-review">
                            <?php foreach ($items as $item): ?>
                                <div class="review-item">
                                    <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>">
                                    <div class="item-info">
                                        <h4><?php echo $item['name']; ?></h4>
                                        <p>Qty: <?php echo $item['quantity']; ?> | Size: <?php echo $item['size']; ?></p>
                                    </div>
                                    <div class="item-price">
                                        ₹<?php echo number_format($item['price'] * $item['quantity']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="btn-primary"
                            onclick="document.getElementById('step4').style.display='block'; document.getElementById('step4').scrollIntoView({behavior: 'smooth'});">
                            Continue to Payment
                        </button>
                    </div>
                </div>

                <!-- Step 4: Payment -->
                <div class="flow-card" id="step4" style="display: none;">
                    <div class="card-header">
                        <div class="header-left">
                            <span class="step-badge">4</span>
                            <h2>Payment Method</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="payment-grid">
                            <label class="payment-box">
                                <input type="radio" name="payment" value="upi" checked>
                                <div class="payment-content">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>UPI</span>
                                </div>
                            </label>
                            <label class="payment-box">
                                <input type="radio" name="payment" value="card">
                                <div class="payment-content">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Card</span>
                                </div>
                            </label>
                            <label class="payment-box">
                                <input type="radio" name="payment" value="netbanking">
                                <div class="payment-content">
                                    <i class="fas fa-university"></i>
                                    <span>Net Banking</span>
                                </div>
                            </label>
                        </div>
                        <button class="btn-success" onclick="placeOrder()">
                            <i class="fas fa-lock"></i> Place Order - <span id="paymentBtnAmount">₹<?php echo number_format($total); ?></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <aside class="order-summary">
                <div class="summary-card">
                    <h3>Order Summary</h3>
                    <div class="summary-items">
                        <?php foreach ($items as $item): ?>
                            <div class="summary-item">
                                <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>">
                                <div class="item-details">
                                    <p><?php echo $item['name']; ?></p>
                                    <span>Qty: <?php echo $item['quantity']; ?> | Size: <?php echo $item['size']; ?></span>
                                </div>
                                <span
                                    class="item-total">₹<?php echo number_format($item['price'] * $item['quantity']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="summary-divider"></div>
                    
                    <!-- Coupon Section -->
                    <div class="coupon-section" style="margin: 1rem 0;">
                        <div class="coupon-box" style="display: flex; gap: 8px;">
                            <input type="text" id="couponCode" placeholder="Have a coupon?" style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 6px; text-transform: uppercase;">
                            <button onclick="applyCoupon()" id="couponBtn" style="padding: 8px 12px; background: #2c3e50; color: white; border: none; border-radius: 6px; cursor: pointer;">Apply</button>
                        </div>
                        <div id="couponMessage" style="font-size: 0.85rem; margin-top: 5px; min-height: 1.2rem;"></div>
                    </div>

                    <div class="summary-divider"></div>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($total); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span class="free">FREE</span>
                    </div>
                    <div class="summary-row">
                        <span>Discount</span>
                        <span class="discount" id="discountDisplay">-₹0</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="totalDisplay">₹<?php echo number_format($total); ?></span>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script>
        const isBuyNow = <?php echo isset($_GET['product_id']) ? 'true' : 'false'; ?>;
        const buyNowData = <?php echo isset($_GET['product_id']) ? json_encode([
            'product_id' => intval($_GET['product_id']),
            'quantity' => intval($_GET['quantity'] ?? 1),
            'size' => $_GET['size'] ?? ''
        ]) : 'null'; ?>;

        
        let totalAmount = <?php echo $total; ?>;
        let appliedCouponCode = null;

        async function applyCoupon() {
            const code = document.getElementById('couponCode').value.trim();
            const msg = document.getElementById('couponMessage');
            const btn = document.getElementById('couponBtn');
            
            if(!code) {
                msg.textContent = "Please enter a code.";
                msg.style.color = "red";
                return;
            }

            btn.disabled = true;
            btn.innerHTML = "...";

            try {
                const formData = new FormData();
                formData.append('code', code);
                
                if (isBuyNow && buyNowData) {
                    formData.append('product_id', buyNowData.product_id);
                    formData.append('quantity', buyNowData.quantity);
                }
                
                // For Buy Now, we might need a different API approach or pass product context.
                // Current API relies on Session Cart. 
                // IMPORTANT: If this is 'Buy Now', session cart might be different from checkout item.
                // However, user prompt didn't specify 'Buy Now' vs 'Cart' nuance for coupons.
                // Assuming standard Cart flow for now as per API design. 
                // If Buy Now, API needs to know items from frontend or temp session.
                // Let's rely on standard flow.
                
                const response = await fetch('api/apply_coupon.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if(data.success) {
                    msg.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                    msg.style.color = "green";
                    
                    // Update UI
                    document.getElementById('discountDisplay').textContent = '-₹' + data.discount_amount.toLocaleString();
                    document.getElementById('totalDisplay').textContent = '₹' + data.new_total.toLocaleString();
                    document.getElementById('paymentBtnAmount').textContent = '₹' + data.new_total.toLocaleString();
                    
                    totalAmount = data.new_total;
                    appliedCouponCode = code;
                    
                    // Lock input
                    document.getElementById('couponCode').disabled = true;
                    btn.textContent = "Applied";
                } else {
                    msg.innerHTML = '<i class="fas fa-times-circle"></i> ' + data.message;
                    msg.style.color = "red";
                    btn.disabled = false;
                    btn.textContent = "Apply";
                }
            } catch(e) {
                console.error(e);
                msg.textContent = "Error applying coupon.";
                msg.style.color = "red";
                btn.disabled = false;
                btn.textContent = "Apply";
            }
        }

        async function placeOrder() {
            // Get selected address
            const addressInput = document.querySelector('input[name="address"]:checked');
            if (!addressInput) {
                alert('Please select a shipping address');
                document.querySelector('.checkout-flow').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            const addressId = addressInput.value;

            // Get selected payment
            const paymentInput = document.querySelector('input[name="payment"]:checked');
            if (!paymentInput) {
                alert('Please select a payment method');
                return;
            }
            const paymentMethod = paymentInput.value;

            const payload = {
                delivery_address_id: addressId,
                payment_method: paymentMethod,
                total_amount: totalAmount,
                total_amount: totalAmount,
                is_buy_now: isBuyNow,
                coupon_code: appliedCouponCode,
                ...(isBuyNow ? buyNowData : {})
            };

            const btn = document.querySelector('.btn-success');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;

            try {
                const response = await fetch('api/process_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = 'order_confirmation.php?id=' + data.order_id;
                } else {
                    alert('Order Failed: ' + data.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred while placing the order.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    </script>
</body>

</html>