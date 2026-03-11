<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: collection.php");
    exit();
}

$product_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND status != 'archived'");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: collection.php");
    exit();
}

// Check Wishlist Status
$is_wishlisted = false;
if (isset($_SESSION['user_id'])) {
    $w_stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $w_stmt->bind_param("ii", $_SESSION['user_id'], $product_id);
    $w_stmt->execute();
    if ($w_stmt->get_result()->num_rows > 0) {
        $is_wishlisted = true;
    }
}

// Fetch Sizes and Quantities
$size_data = [];
$s_stmt = $conn->prepare("SELECT size, quantity FROM product_sizes WHERE product_id = ? AND quantity > 0 ORDER BY CASE 
    WHEN size = 'XS' THEN 1 
    WHEN size = 'S' THEN 2 
    WHEN size = 'M' THEN 3 
    WHEN size = 'L' THEN 4 
    WHEN size = 'XL' THEN 5 
    WHEN size = 'XXL' THEN 6 
    ELSE 7 END");
$s_stmt->bind_param("i", $product_id);
$s_stmt->execute();
$s_res = $s_stmt->get_result();

if ($s_res->num_rows > 0) {
    while ($row = $s_res->fetch_assoc()) {
        $size_data[$row['size']] = $row['quantity'];
    }
} else {
    // Fallback if no specific sizes are set (legacy support or one-size)
    // Assuming product.quantity holds the total stock for simple products
    if ($product['quantity'] > 0) {
        $size_data['Free Size'] = $product['quantity'];
    }
}
$available_sizes = array_keys($size_data);


// Calculate delivery date (5 days from now)
$delivery_date = date('l, M d', strtotime('+5 days'));

// Fetch Reviews
$reviews_query = $conn->prepare("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$reviews_query->bind_param("i", $product_id);
$reviews_query->execute();
$reviews_result = $reviews_query->get_result();

$reviews = [];
$total_rating = 0;
$review_count = 0;

while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
    $total_rating += $row['rating'];
    $review_count++;
}

$avg_rating = $review_count > 0 ? round($total_rating / $review_count, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse-subtle {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.2); }
            70% { transform: scale(1.02); box-shadow: 0 0 0 10px rgba(231, 76, 60, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
        }

        .pd-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 60px;
            animation: fadeInUp 0.8s ease-out; /* Entry Animation */
        }

        /* Image Section */
        .pd-images {
            display: flex;
            gap: 1rem;
        }

        .pd-thumbs {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .pd-thumb {
            width: 80px;
            height: 100px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent; /* Smoother border transition */
            border-radius: 8px; /* Rounded corners */
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0.7;
        }

        .pd-thumb:hover,
        .pd-thumb.active {
            border-color: var(--navy);
            opacity: 1;
            transform: scale(1.05); /* Slight zoom */
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .pd-main-img {
            flex: 1;
            height: 600px;
            object-fit: cover;
            border-radius: 12px; /* Softer corners */
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); /* Premium Shadow */
            transition: transform 0.5s ease;
        }
        
        .pd-main-img:hover {
            transform: scale(1.01); /* Subtle float effect */
        }

        /* Details Section */
        .pd-details {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            justify-content: center; /* Vertically Center */
        }

        .pd-brand {
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px; /* Wider spacing for luxury feel */
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .pd-title {
            font-family: var(--font-heading);
            font-size: 3rem; /* Larger Title */
            margin-bottom: 0.5rem;
            line-height: 1.1;
            background: linear-gradient(90deg, #1e293b, #475569); /* Gradient Text */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .pd-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pd-tax-info {
            color: #27ae60;
            font-size: 0.85rem;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .pd-tax-info::before {
            content: '\f058';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
        }

        /* Offers - Glassmorphism */
        .pd-offers {
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1.5rem;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); /* Subtle gradient */
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .pd-offers::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 4px; height: 100%;
            background: #f39c12;
        }

        .offer-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            margin-bottom: 0.8rem;
            color: #444;
        }
        
        .offer-item:last-child { margin-bottom: 0; }

        .offer-item i {
            color: #f39c12;
            background: #fff;
            padding: 8px;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* Sizes */
        .size-selector {
            margin-bottom: 2.5rem;
        }

        .size-label {
            font-weight: 600;
            margin-bottom: 1rem;
            display: block;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .size-options {
            display: flex;
            gap: 12px;
        }

        .size-btn {
            width: 50px;
            height: 50px;
            border: 1px solid #e2e8f0;
            background: white;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px; /* Soft square */
            color: #64748B;
        }

        .size-btn:hover {
            border-color: var(--navy);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            color: var(--navy);
        }

        .size-btn.selected {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.3);
            transform: translateY(-2px);
        }

        /* Actions */
        .pd-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2.5rem;
            align-items: stretch;
        }

        .btn-pd-cart,
        .btn-pd-buy {
            flex: 1;
            padding: 1.2rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            border-radius: 8px; /* Rounded Buttons */
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-pd-cart {
            background: white;
            border: 2px solid var(--navy);
            color: var(--navy);
        }

        .btn-pd-buy {
            background: linear-gradient(135deg, var(--navy) 0%, #34495e 100%); /* Premium Gradient */
            color: white;
            box-shadow: 0 4px 15px rgba(44, 62, 80, 0.3);
        }

        .btn-pd-cart:hover {
            background: #f8fafc;
            transform: translateY(-2px);
        }

        .btn-pd-buy:hover {
            box-shadow: 0 6px 20px rgba(44, 62, 80, 0.4);
            transform: translateY(-2px);
            animation: pulse-subtle 2s infinite;
        }

        .btn-pd-fav {
            width: 60px;
            border: 2px solid #e2e8f0;
            background: white;
            cursor: pointer;
            font-size: 1.4rem;
            color: #94a3b8;
            transition: all 0.3s;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-pd-fav:hover {
            color: #e74c3c;
            border-color: #e74c3c;
            background: #fff5f5;
            transform: translateY(-2px);
        }
        
        /* Updated Mobile Responsive */
        @media (max-width: 768px) {
            .pd-container {
                grid-template-columns: 1fr;
                padding: 1rem;
                gap: 1rem;
            }
             .pd-images {
                flex-direction: column-reverse;
            }
            .pd-thumbs {
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 5px;
            }
            .pd-details { padding: 0; }
        }
    </style>
</head>

<body>
    <header
        style="background: white; padding: 1.5rem 4rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="logo"><a href="index.php" style="color: var(--navy);">Laryoh.</a></div>
        <nav>
            <ul>
                <li><a href="collection.php">Collection</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="cart.php" class="nav-icon" style="color: var(--navy); position: relative;">
                        <i class="fas fa-shopping-cart"></i> Cart
                        <span class="cart-count" style="
                        position:absolute;
                        top:-8px;
                        right:-12px;
                        background:#e74c3c;
                        color:white;
                        width:20px;
                        height:20px;
                        border-radius:50%;
                        font-size:12px;
                        display:none;
                        align-items:center;
                        justify-content:center;
                        font-weight:700;
                    "></span>
                    </a></li>

                <?php if (isset($_SESSION['admin_id'])): ?>
                    <li><a href="admin/index.php" class="nav-icon" title="Admin Dashboard" style="color: #e74c3c;"><i
                                class="fas fa-shield-alt"></i> Admin Panel</a></li>

                <?php elseif (isset($_SESSION['user_id'])): ?>
                    <li><a href="user/dashboard.php" class="nav-icon" title="My Account" style="color: var(--navy)"><i
                                class="fas fa-user-circle"></i> Account</a></li>

                <?php else: ?>
                    <li><a href="user/login.php" class="nav-icon" title="Login" style="color: var(--navy)"><i
                                class="fas fa-user"></i> Login</a></li>
                    <li><a href="admin/login.php" class="nav-icon" title="Admin Access" style="color: #e74c3c;"><i
                                class="fas fa-shield-alt"></i> Admin</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="pd-container">
        <!-- Left: Images -->
        <div class="pd-images">
            <div class="pd-thumbs">
                <img src="<?php echo $product['image_url']; ?>" class="pd-thumb active" onclick="changeImage(this)">
                
                <?php 
                $images = json_decode($product['images'], true);
                if($images) {
                    // Iterate and skip the first one if it's main (though usually main is just first of array)
                    // Let's just show up to 3 thumbnails generally
                    $count = 0;
                    foreach($images as $img) {
                        if($img == $product['image_url']) continue;
                        if($count >= 3) break;
                        echo '<img src="'.$img.'" class="pd-thumb" onclick="changeImage(this)">';
                        $count++;
                    }
                }
                
                // YouTube Thumbnail Logic
                $yt_thumb = '';
                $yt_id = '';
                if (!empty($product['youtube_url'])) {
                    $url = $product['youtube_url'];
                    // Extract ID
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
                        $yt_id = $matches[1];
                        $yt_thumb = "https://img.youtube.com/vi/$yt_id/hqdefault.jpg";
                    }
                }
                
                if ($yt_id): 
                ?>
                <div class="pd-thumb" style="position:relative; overflow:hidden;" onclick="playYoutubeVideo('<?php echo $yt_id; ?>', this)">
                    <img src="<?php echo $yt_thumb; ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.8;">
                    <i class="fas fa-play-circle" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); color:white; font-size:2rem; text-shadow:0 0 10px rgba(0,0,0,0.5);"></i>
                </div>
                <?php endif; ?>

                <?php 
                // Local Video Thumbnail Logic
                if (!empty($product['video_url'])): 
                ?>
                <div class="pd-thumb" style="position:relative; overflow:hidden;" onclick="playUploadedVideo('<?php echo $product['video_url']; ?>', this)">
                    <video src="<?php echo $product['video_url']; ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.8;"></video>
                    <i class="fas fa-play-circle" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); color:white; font-size:2rem; text-shadow:0 0 10px rgba(0,0,0,0.5);"></i>
                </div>
                <?php endif; ?>
            </div>
            
            <div id="mainMediaWrapper" style="flex:1; width: 100%;">
                <img src="<?php echo $product['image_url']; ?>" class="pd-main-img" id="mainImage">
            </div>
        </div>

        <!-- Right: Info -->
        <div class="pd-details">
            <div class="pd-brand">Laryoh Fashion</div>
            <h1 class="pd-title"><?php echo $product['name']; ?></h1>
            
            <a href="#reviews-section" style="display: flex; align-items: center; gap: 8px; margin-bottom: 1rem; text-decoration: none; cursor: pointer;" title="Read reviews">
                <div style="color: #FBBF24; font-size: 0.9rem;">
                    <?php 
                    $stars = $review_count > 0 ? round($avg_rating * 2) / 2 : 0; // Round to nearest 0.5
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $stars) echo '<i class="fas fa-star"></i>';
                        elseif ($i - 0.5 == $stars) echo '<i class="fas fa-star-half-alt"></i>';
                        else echo '<i class="far fa-star" style="color: #CBD5E1;"></i>';
                    }
                    ?>
                </div>
                <?php if ($review_count > 0): ?>
                    <span style="font-weight: 600; color: #334155; font-size: 0.95rem;"><?php echo $avg_rating; ?></span>
                    <span style="color: #64748B; font-size: 0.9rem;">(<?php echo $review_count; ?> reviews)</span>
                <?php else: ?>
                    <span style="color: #64748B; font-size: 0.9rem;">No reviews yet</span>
                <?php endif; ?>
            </a>

            <?php
            $offer_price = isset($product['offer_price']) && $product['offer_price'] > 0 ? floatval($product['offer_price']) : 0;
            $original_price = floatval($product['price']);
            
            if ($offer_price > 0 && $offer_price < $original_price) {
                // Offer Logic
                $discount_per = round((($original_price - $offer_price) / $original_price) * 100);
                echo '<div class="pd-price">';
                echo '<span style="text-decoration: line-through; color: #999; font-size: 1.2rem; margin-right: 10px;">₹' . number_format($original_price, 0) . '</span>';
                echo '<span style="color: #e74c3c;">₹' . number_format($offer_price, 0) . '</span>';
                echo '<span style="font-size: 0.9rem; color: #27ae60; margin-left: 10px; background: #e8f5e9; padding: 2px 8px; border-radius: 4px;">' . $discount_per . '% OFF</span>';
                echo '</div>';
            } else {
                // Standard Price
                echo '<div class="pd-price">₹' . number_format($original_price, 0) . '</div>';
            }
            ?>
            <p class="pd-tax-info">Inclusive of all taxes</p>

            <div class="pd-offers">
                <div class="offer-item"><i class="fas fa-tag"></i> <strong>Save More:</strong> Buy 2 get 10% off</div>
                <div class="offer-item"><i class="fas fa-shipping-fast"></i> <strong>Free Shipping</strong> on orders
                    above ₹999</div>
            </div>

            <div class="size-selector">
                <?php if (!empty($available_sizes)): ?>
                    <label class="size-label">Select Size</label>
                    <div class="size-options">
                        <?php foreach ($available_sizes as $size): ?>
                            <div class="size-btn" data-size="<?php echo $size; ?>" data-qty="<?php echo $size_data[$size]; ?>">
                                <?php echo $size; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="stock-info" style="margin-top: 10px; font-size: 0.85rem; min-height: 20px;"></div>
                    <input type="hidden" id="selectedSize">
                <?php else: ?>
                    <div style="color: #e74c3c; font-weight: 600; padding: 10px 0;">Out of Stock</div>
                <?php endif; ?>
            </div>

            <div class="pd-actions">
                <button type="button" class="btn-pd-cart" id="btnAddToCart" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
                <button type="button" class="btn-pd-buy" id="btnBuyNow" data-id="<?php echo $product['id']; ?>">Buy Now</button>
                <button type="button" class="btn-pd-fav" id="btnWishlist"
                    style="<?php echo $is_wishlisted ? 'color: #e74c3c; border-color: #e74c3c;' : ''; ?>"
                    data-id="<?php echo $product['id']; ?>"><i
                        class="<?php echo $is_wishlisted ? 'fas' : 'far'; ?> fa-heart"></i></button>
            </div>

            <div class="delivery-check">
                <div class="delivery-header"><i class="fas fa-truck"></i> Delivery Options</div>
                <p style="color: #555; font-size: 0.9rem; margin-bottom: 1rem;">
                    Expected Delivery by <strong><?php echo $delivery_date; ?></strong>
                </p>
                <div style="display: flex; gap: 10px;">
                    <input type="text" placeholder="Enter Pincode"
                        style="padding: 0.8rem; border: 1px solid #ddd; width: 200px;">
                    <button
                        style="padding: 0.8rem 1.5rem; background: transparent; border: 1px solid var(--navy); color: var(--navy); cursor: pointer;">Check</button>
                </div>
            </div>

        </div>
    </div>

    <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem 4rem 2rem;">
            <div style="margin-top: 3rem;">
                <h3 style="margin-bottom: 1rem; font-family: var(--font-heading);">Product Description</h3>
                <p style="color: #666; line-height: 1.8;">
                    <?php echo $product['description'] ? $product['description'] : 'A premium addition to your wardrobe. Crafted with high-quality fabric for ultimate comfort and style.'; ?>
                </p>
            </div>

            <!-- Reviews Section -->
            <div id="reviews-section" style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid #eee;">
                <h3 style="font-family: var(--font-heading); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                    Customer Reviews
                    <?php if ($review_count > 0): ?>
                        <span style="font-size: 1rem; background: #FEF3C7; color: #D97706; padding: 2px 8px; border-radius: 4px;">
                            <i class="fas fa-star"></i> <?php echo $avg_rating; ?>
                        </span>
                        <span style="font-size: 0.9rem; color: #64748B; font-weight: 400;">(<?php echo $review_count; ?> reviews)</span>
                    <?php endif; ?>
                </h3>

                <!-- Review List -->
                <div class="reviews-list" style="margin-bottom: 2.5rem;">
                    <?php if ($review_count > 0): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-card" style="background: #F8FAFC; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <div style="font-weight: 600; color: #334155;"><?php echo htmlspecialchars($review['user_name']); ?></div>
                                    <div style="font-size: 0.85rem; color: #94A3B8;"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></div>
                                </div>
                                <div style="color: #FBBF24; margin-bottom: 0.5rem; font-size: 0.9rem;">
                                    <?php for ($i = 1; $i <= 5; $i++) echo $i <= $review['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?>
                                </div>
                                <p style="color: #475569; line-height: 1.6; font-size: 0.95rem;"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: #64748B; font-style: italic;">No reviews yet. Be the first to review!</p>
                    <?php endif; ?>
                </div>

                <!-- Review Form -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="review-form-box" style="background: white; border: 1px solid #E2E8F0; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                        <h4 style="margin-bottom: 1rem; color: var(--navy);">Write a Review</h4>
                        <form id="reviewForm" onsubmit="submitReview(event)">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Rating</label>
                                <div class="star-rating" style="display: flex; gap: 5px; font-size: 1.5rem; color: #CBD5E1; cursor: pointer;">
                                    <i class="fas fa-star" data-value="1"></i>
                                    <i class="fas fa-star" data-value="2"></i>
                                    <i class="fas fa-star" data-value="3"></i>
                                    <i class="fas fa-star" data-value="4"></i>
                                    <i class="fas fa-star" data-value="5"></i>
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="0">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Your Review (Optional)</label>
                                <textarea name="comment" rows="4" style="width: 100%; padding: 0.8rem; border: 1px solid #CBD5E1; border-radius: 6px; font-family: inherit;" placeholder="Share your experience... (Optional)"></textarea>
                            </div>
                            <button type="submit" style="background: var(--navy); color: white; padding: 0.8rem 2rem; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Submit Review</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div style="background: #EFF6FF; padding: 1.5rem; border-radius: 8px; border: 1px solid #BFDBFE; color: #1E40AF;">
                        Please <a href="user/login.php?redirect=product_details.php?id=<?php echo $product_id; ?>" style="color: #2563EB; font-weight: 700; text-decoration: underline;">log in</a> to write a review.
                    </div>
                <?php endif; ?>
            </div>
    </div>

    <script src="js/script.js?v=<?php echo time(); ?>"></script>
    <script>
        // Failsafe Global Protection
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
    <script>
        console.log("Product Details Script Loading...");

        // Image Gallery Function
        window.changeImage = function(thumb) {
            const wrapper = document.getElementById('mainMediaWrapper');
            // If currently showing video, revert to image
            if (!document.getElementById('mainImage')) {
                wrapper.innerHTML = '<img src="" class="pd-main-img" id="mainImage" style="width:100%; height:600px; object-fit:cover; border-radius:5px;">';
            }
            
            document.getElementById('mainImage').src = thumb.src;
            
            // Handle active class
            document.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
        };
        
        window.playYoutubeVideo = function(videoId, thumb) {
             const wrapper = document.getElementById('mainMediaWrapper');
             wrapper.innerHTML = `<iframe width="100%" height="600" src="https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius:5px;"></iframe>`;
             
             // Handle active class
             document.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('active'));
             thumb.classList.add('active');
        };

        window.playUploadedVideo = function(videoUrl, thumb) {
             const wrapper = document.getElementById('mainMediaWrapper');
             wrapper.innerHTML = `<video width="100%" height="600" controls autoplay style="border-radius:5px; background:black;"><source src="${videoUrl}" type="video/mp4">Your browser does not support the video tag.</video>`;
             
             // Handle active class
             document.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('active'));
             thumb.classList.add('active');
        };

        document.addEventListener('DOMContentLoaded', () => {
            console.log("DOM fully loaded and parsed");

            // Size Selection
            const sizeBtns = document.querySelectorAll('.size-btn');
            const hiddenSize = document.getElementById('selectedSize');

            sizeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    console.log("Size clicked:", this.dataset.size);
                    sizeBtns.forEach(b => b.classList.remove('selected'));
                    this.classList.add('selected');
                    if (hiddenSize) hiddenSize.value = this.dataset.size;
                    
                    // Show stock info
                    const qty = parseInt(this.dataset.qty);
                    const stockInfo = document.getElementById('stock-info');
                    if(stockInfo) {
                        if(qty < 5) {
                            stockInfo.style.color = '#e74c3c'; // Red
                            stockInfo.innerHTML = `<i class="fas fa-history"></i> Hurry! Only <strong>${qty}</strong> left in stock.`;
                        } else {
                            stockInfo.style.color = '#27ae60'; // Green
                            stockInfo.innerHTML = `<i class="fas fa-check-circle"></i> In Stock: <strong>${qty}</strong> items available.`;
                        }
                    }
                });
            });

            // Add to Cart
            const btnCart = document.getElementById('btnAddToCart');
            if (btnCart) {
                btnCart.addEventListener('click', function() {
                    console.log("Cart Button Clicked. Product ID:", this.dataset.id);
                    addToCart(this.dataset.id);
                });
            }

            // Buy Now
            const btnBuy = document.getElementById('btnBuyNow');
            if (btnBuy) {
                btnBuy.addEventListener('click', function() {
                    buyNow(this.dataset.id);
                });
            }

            // Wishlist
            const btnWish = document.getElementById('btnWishlist');
            if (btnWish) {
                btnWish.addEventListener('click', function() {
                    toggleWishlist(this.dataset.id, this);
                });
            }

            // Update Nav Cart Count
            updateNavCartCount();
        });

        async function addToCart(id) {
            console.log("addToCart called with ID:", id);
            
            if(!id) {
                 showToast('Error: Product ID missing', 'error');
                 return;
            }
            
            const sizeInput = document.getElementById('selectedSize');
            const size = sizeInput ? sizeInput.value : '';
            console.log("Selected Size:", size);

            if (!size) {
                showToast('Please select a size first', 'error');
                return;
            }

            setLoading(true);

            try {
                // Use URLSearchParams for standard PHP $_POST handling
                const formData = new URLSearchParams();
                formData.append('product_id', parseInt(id));
                formData.append('size', size);
                formData.append('quantity', 1);

                console.log("Sending Form Data:", formData.toString());

                const response = await fetch('api/add_to_cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: formData.toString()
                });

                const text = await response.text();
                console.log("Server response:", text);

                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error("JSON Parse Error:", e, text);
                    showToast('Server error: Invalid JSON response', 'error');
                    setLoading(false);
                    return;
                }

                if (data.status === 'success') {
                    showToast('SUCCESS: ' + data.message);
                    updateNavCartCount();
                } else {
                    showToast(data.message, 'error');
                    if (data.message.includes('login')) {
                        setTimeout(() => window.location.href = 'user/login.php', 1500);
                    }
                }
            } catch (err) {
                console.error(err);
                showToast('Network error: ' + err.message, 'error');
            } finally {
                setLoading(false);
            }
        }

        async function buyNow(id) {
            const sizeInput = document.getElementById('selectedSize');
            const size = sizeInput ? sizeInput.value : '';

            if (!size) {
                showToast('Please select a size first', 'error');
                return;
            }

            setLoading(true);

            try {
                // Use URLSearchParams
                const formData = new URLSearchParams();
                formData.append('product_id', parseInt(id));
                formData.append('size', size);
                formData.append('quantity', 1);

                const response = await fetch('api/add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: formData.toString()
                });

                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error("JSON Parse Error:", text);
                    showToast('Server error', 'error');
                    setLoading(false);
                    return;
                }

                if (data.status === 'success') {
                    showToast('Redirecting...');
                    window.location.href = 'checkout.php?product_id=' + id + '&quantity=1&size=' + encodeURIComponent(size);
                } else {
                    showToast(data.message, 'error');
                    if (data.message && data.message.includes('login')) {
                        setTimeout(() => window.location.href = 'user/login.php', 1500);
                    }
                }
            } catch (err) {
                console.error(err);
                showToast('Error processing request', 'error');
            } finally {
                setLoading(false); // If redirect happens, this might not show, but safe
            }
        }

        async function toggleWishlist(id, btn) {
            try {
                const params = new URLSearchParams();
                params.append('product_id', id);

                const response = await fetch('api/toggle_wishlist.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: params.toString()
                });
                
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch(e) {
                    console.error("JSON Error:", text);
                    showToast("Server Error", "error");
                    return;
                }

                if (data.status === 'added') {
                    showToast('Added to Wishlist');
                    const icon = btn.querySelector('i');
                    if(icon) icon.className = 'fas fa-heart';
                    btn.style.color = '#e74c3c';
                    btn.style.borderColor = '#e74c3c';
                } else if (data.status === 'removed') {
                    showToast('Removed from Wishlist');
                    const icon = btn.querySelector('i');
                    if(icon) icon.className = 'far fa-heart';
                    btn.style.color = '';
                    btn.style.borderColor = '#ddd';
                } else {
                    showToast(data.message, 'error');
                    if (data.message && data.message.includes('login')) {
                        setTimeout(() => window.location.href = 'user/login.php', 1500);
                    }
                }
            } catch (err) {
                console.error(err);
                showToast('Error updating wishlist', 'error');
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = 'toast toast-' + type;
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                z-index: 10000;
                animation: slideIn 0.3s ease;
                font-weight: 600;
            `;

            document.body.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function updateNavCartCount() {
            fetch('api/get_cart_count.php')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const links = document.querySelectorAll('.nav-icon');
                        links.forEach(link => {
                            if (link.href.includes('cart.php')) {
                                let badge = link.querySelector('.cart-count');
                                if (!badge && data.count > 0) {
                                    badge = document.createElement('span');
                                    badge.className = 'cart-count';
                                    badge.style.cssText = 'position: absolute; top: -8px; right: -8px; background: #e74c3c; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;';
                                    link.appendChild(badge);
                                    link.style.position = 'relative';
                                }
                                if (badge) {
                                    badge.textContent = data.count;
                                    badge.style.display = data.count > 0 ? 'flex' : 'none';
                                }
                            }
                        });
                    }
                })
                .catch(err => console.error("Cart count error:", err));
        }
        
        function setLoading(isLoading) {
            const btnCart = document.getElementById('btnAddToCart');
            const btnBuy = document.getElementById('btnBuyNow');
            if(btnCart) btnCart.style.opacity = isLoading ? '0.7' : '1';
            if(btnBuy) btnBuy.style.opacity = isLoading ? '0.7' : '1';
            document.body.style.cursor = isLoading ? 'wait' : 'default';
        }

        // Star Rating Logic
        const starContainer = document.querySelector('.star-rating');
        if(starContainer) {
            const stars = starContainer.querySelectorAll('i');
            const ratingInput = document.getElementById('ratingInput');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.dataset.value;
                    ratingInput.value = value;
                    updateStars(value);
                });
                
                star.addEventListener('mouseover', function() {
                    updateStars(this.dataset.value, true); 
                });
            });
            
            starContainer.addEventListener('mouseleave', function() {
                updateStars(ratingInput.value); // Reset to selected
            });

            function updateStars(val, isHover = false) {
                stars.forEach(s => {
                    if (s.dataset.value <= val) {
                        s.style.color = '#FBBF24'; // Yellow
                    } else {
                        s.style.color = '#CBD5E1'; // Gray
                    }
                });
            }
        }

        async function submitReview(e) {
            e.preventDefault();
            
            const form = e.target;
            const formData = new FormData(form);
            const btn = form.querySelector('button');
            
            if(formData.get('rating') == 0) {
                showToast('Please select a rating star', 'error');
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Submitting...';

            try {
                const response = await fetch('api/submit_review.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if(data.success) {
                    showToast('Review Submitted!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message, 'error');
                    btn.disabled = false;
                    btn.textContent = 'Submit Review';
                }
            } catch(err) {
                console.error(err);
                showToast('Error submitting review', 'error');
                btn.disabled = false;
                btn.textContent = 'Submit Review';
            }
        }

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(400px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(400px); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    </script>
    <?php include 'footer.php'; ?>
</body>

</html>