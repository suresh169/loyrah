<?php 
session_start(); 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laryoh Fashion | Affordable & Exclusive Womens Wear</title>
    <meta name="description" content="Affordable and exclusive womens wear. All items under 999.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/offers-clean.css?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <img src="images/hero_final.jpg" alt="Laryoh Fashion Festive Collection" class="hero-bg">
        <div class="hero-content">
            <h1>Affordable<br>& Exclusive</h1>
            <p>Premium Women's Wear. All Items Under ₹999.</p>
            <button class="btn-main" onclick="window.location.href='collection.php?filter=offers'">View Offers</button>
        </div>
    </section>

    <!-- Trending Offers Section - Clean & Neat Design -->
    <section class="offers-section-clean">
        <div class="offers-container">
            <div class="section-heading">
                <h2>Trending Offers</h2>
                <p>Exclusive Deals You Don't Want to Miss</p>
            </div>

            <div class="offers-grid-clean" id="trending-offers-grid" style="transition: opacity 0.3s ease;">
                <?php
                // Logic: Show 3 cards. Prioritize Offer products. Fill rest with Normal products.
                // 1. Fetch Offer Products
                $final_products = [];
                $offer_res = $conn->query("SELECT * FROM products WHERE offer_price > 0 AND status != 'archived' ORDER BY RAND() LIMIT 3");
                if ($offer_res) {
                    while($row = $offer_res->fetch_assoc()) {
                        $row['is_offer'] = true;
                        $final_products[] = $row;
                    }
                }
                
                // 2. Fetch Normal Products if needed
                $needed = 3 - count($final_products);
                if ($needed > 0) {
                    $norm_res = $conn->query("SELECT * FROM products WHERE (offer_price IS NULL OR offer_price = 0) AND status != 'archived' ORDER BY RAND() LIMIT $needed");
                    if ($norm_res) {
                        while($row = $norm_res->fetch_assoc()) {
                            $row['is_offer'] = false;
                            $final_products[] = $row;
                        }
                    }
                }

                if (!empty($final_products)) {
                    foreach ($final_products as $p) {
                        $p_name = htmlspecialchars($p['name']);
                        $p_img = !empty($p['image_url']) ? $p['image_url'] : 'images/default_product.jpg';
                        
                        // Badge Logic
                        $badge = '';
                        if ($p['is_offer']) {
                            $orig = floatval($p['price']);
                            $off = floatval($p['offer_price']);
                            $perc = round((($orig - $off) / $orig) * 100);
                            $badge = '<span class="badge-bestseller" style="background: #e74c3c;">'.$perc.'% OFF</span>';
                        } else {
                            $badge = '<span class="badge-limited" style="background: var(--navy);">TRENDING</span>';
                        }

                        // Price Display
                        if ($p['is_offer']) {
                            $desc_label = 'Offer Price';
                            $desc_price = '<span style="text-decoration: line-through; color: #999; font-size: 0.9em; margin-right: 6px;">₹' . number_format($p['price'], 0) . '</span> ₹' . number_format($p['offer_price'], 0);
                        } else {
                            $desc_label = 'Price';
                            $desc_price = '₹' . number_format($p['price'], 0);
                        }
                        
                        ?>
                        <div class="clean-offer-card" onclick="window.location.href='product_details.php?id=<?php echo $p['id']; ?>'" style="cursor: pointer;">
                            <div class="card-image-wrapper">
                                <img src="<?php echo $p_img; ?>" alt="<?php echo $p_name; ?>">
                                <?php echo $badge; ?>
                            </div>
                            <div class="card-content">
                                <h3 style="font-size: 1.1rem; margin-bottom: 5px;"><?php echo $p_name; ?></h3>
                                <div class="price-box">
                                    <span class="price-label"><?php echo $desc_label; ?></span>
                                    <span class="price-value"><?php echo $desc_price; ?></span>
                                </div>
                                <a href="product_details.php?id=<?php echo $p['id']; ?>" class="clean-btn">Buy Now</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p style="text-align:center; width:100%;">No trending items found.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Collection Section -->
    <section id="collection" class="section-products">
        <div class="section-header">
            <h2 class="section-title">Exclusive Deals</h2>
            <div style="color: var(--text-muted);">Top Picks for You</div>
        </div>

        <div class="product-grid" id="exclusive-deals-grid" style="transition: opacity 0.3s ease;">
            <?php
            // Fetch 4 random or latest products for the trending section
            $trend_res = $conn->query("SELECT * FROM products WHERE status != 'archived' ORDER BY RAND() LIMIT 4");
            if($trend_res && $trend_res->num_rows > 0):
                while($p = $trend_res->fetch_assoc()):
                    $offer_price = isset($p['offer_price']) && $p['offer_price'] > 0 ? floatval($p['offer_price']) : 0;
                    $original_price = floatval($p['price']);
                    $discount_badge = '';
                    
                    if ($offer_price > 0 && $offer_price < $original_price) {
                        // Offer Price Display
                        $price_display = '<span style="text-decoration: line-through; color: #999; font-size: 0.9rem; margin-right: 5px;">₹' . number_format($original_price, 0) . '</span>';
                        $price_display .= '<span style="color: #e74c3c; font-weight:700;">₹' . number_format($offer_price, 0) . '</span>';
                        
                        $discount_val = round((($original_price - $offer_price) / $original_price) * 100);
                        $discount_badge = '<div class="card-badge-offer">'.$discount_val.'% OFF</div>';
                    } else {
                        // Standard Price
                        $price_display = is_numeric($p['price']) ? '₹' . number_format($p['price'], 0) : $p['price'];
                    }
            ?>
            <div class="product-card" data-id="<?php echo $p['id']; ?>">
                <div class="product-image-wrapper">
                    <img src="<?php echo $p['image_url']; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                    <?php echo $discount_badge; ?>
                    <div class="card-overlay">
                         <button class="btn-cart-icon" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($p['name']); ?></h3>
                    <div class="product-price"><?php echo $price_display; ?></div>
                    <button class="btn-buy-now" style="width: 100%; margin-top: 10px; padding: 8px; background: var(--navy); color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">BUY NOW</button>
                </div>
            </div>
            <?php endwhile; else: ?>
                <p style="text-align:center; width:100%;">Checking out our new collection...</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Fantastic Finds / Categories -->
    <section id="categories" class="section-categories">
        <div class="category-sidebar">
            <h2>Shop By<br>Category</h2>
        </div>
        <div class="category-grid">
            <?php
            // Fetch top 3 categories sorted by admin order
            $cats = $conn->query("SELECT name, image_url FROM site_categories WHERE name != 'Uncategorized' ORDER BY display_order ASC, name ASC LIMIT 3");
            if($cats):
                while($cat = $cats->fetch_assoc()):
                    $name = $cat['name'];
                    
                    // Same logic as categories.php for consistency
                    $img = !empty($cat['image_url']) ? $cat['image_url'] : 'images/cat_ethnic.jpg';
                
                    // Fallbacks if DB image is empty
                    if (empty($cat['image_url'])) {
                        if(stripos($name, 'Western') !== false) {
                            $img = 'images/cat_western.jpg';
                        } elseif(stripos($name, 'Saree') !== false) {
                            $img = 'images/feat_saree.jpg';
                        } elseif(stripos($name, 'Kurti') !== false) {
                            $img = 'images/kurti.jpg';
                        } elseif(stripos($name, 'Daily') !== false) {
                            $img = 'images/cat_daily.jpg';
                        } elseif(stripos($name, 'Maternity') !== false) {
                            $img = 'images/maternity_special.png';
                        } elseif(stripos($name, 'Co-ord') !== false) {
                            $img = 'images/feat_coord.jpg';
                        } elseif(stripos($name, 'Maxi') !== false) {
                            $img = 'images/maxi.jpg';
                        }
                    }
            ?>
            <div class="category-card" onclick="window.location.href='collection.php?filter=<?php echo strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name)); ?>'">
                <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>">
                <div class="cat-info">
                    <h3><?php echo $name; ?></h3>
                    <span>View Collection</span>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </section>

    <!-- Detailed Featured Collections -->
    <section class="section-featured-grid" id="featured-collections-grid" style="transition: opacity 0.3s ease;">
        <?php
        // Fetch 2 Random Collections for the Feature Grid
        $feat_res = $conn->query("SELECT * FROM site_collections WHERE name != 'General' ORDER BY RAND() LIMIT 2");
        if ($feat_res && $feat_res->num_rows >= 2) {
            $count = 0;
            while($feat = $feat_res->fetch_assoc()) {
                $count++;
                $f_name = strtoupper($feat['name']);
                $f_slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $feat['name']));
                // Use DB image or nice fallbacks based on index
                $f_img = !empty($feat['image_url']) ? $feat['image_url'] : '';
                if(empty($f_img)) {
                     // Try to fetch a product image from this collection
                     $c_name = $conn->real_escape_string($feat['name']);
                     // Use LIKE for safer matching or FIND_IN_SET if confident about no spaces
                     $p_res = $conn->query("SELECT image_url FROM products WHERE (FIND_IN_SET('$c_name', collection) > 0 OR collection LIKE '%$c_name%') AND image_url != '' LIMIT 1");
                     if($p_res && $p_row = $p_res->fetch_assoc()) {
                         $f_img = $p_row['image_url'];
                     } else {
                         // Use static fallback only if absolutely no product found
                         $f_img = ($count == 1) ? 'https://images.unsplash.com/photo-1596783074918-c84cb06531ca?q=80&w=800' : 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?q=80&w=800';
                     }
                }
                
                // Dynamic Subtitles
                $subtitles = [
                    'Exclusive Designs @ Best Prices',
                    'Premium Collection Starting @ ₹499',
                    'Limited Time Offer - Buy Now',
                    'New Arrivals You Will Love',
                    'Trending Now - Order Today',
                    'Elegant Styles for You'
                ];
                $f_desc = $subtitles[array_rand($subtitles)];

                // Override specific ones if known key names match
                if (stripos($f_name, 'CO-ORD') !== false) $f_desc = 'Buy 2 @ ₹549';
                if (stripos($f_name, 'SAREE') !== false) $f_desc = 'Buy 2 Starting @ ₹349';

                ?>
                <div class="feat-card large" onclick="window.location.href='collection.php?filter=<?php echo $f_slug; ?>'">
                    <img src="<?php echo $f_img; ?>" alt="<?php echo $f_name; ?>">
                    <div class="feat-content">
                        <h3><?php echo $f_name; ?></h3>
                        <p><?php echo $f_desc; ?></p>
                        <a href="collection.php?filter=<?php echo $f_slug; ?>" class="btn-explore">Shop Now</a>
                    </div>
                </div>
                <?php
            }
        } else {
            // FALLBACK if DB Empty
            ?>
            <div class="feat-card large">
                <img src="https://images.unsplash.com/photo-1596783074918-c84cb06531ca?q=80&w=800" alt="Co-ord Sets">
                <div class="feat-content">
                    <h3>CO-ORD SETS</h3>
                    <p>Buy 2 @ ₹549</p>
                    <a href="collection.php?filter=coordsets" class="btn-explore">Shop Now</a>
                </div>
            </div>
            <div class="feat-card large">
                <img src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?q=80&w=800" alt="Saree Collection">
                <div class="feat-content">
                    <h3>SAREE FESTIVAL</h3>
                    <p>Buy 2 Starting @ ₹349</p>
                    <a href="collection.php?filter=sarees" class="btn-explore">Shop Now</a>
                </div>
            </div>
            <?php
        }
        ?>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script src="js/script.js?v=<?php echo time(); ?>"></script>
    <script>
        // Failsafe Global Protection
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
    <script>
        // Live Update for Trending Offers (Every 10 seconds)
        setInterval(() => {
            fetch('api/get_trending_offers.php')
                .then(response => response.text())
                .then(html => {
                    const grid = document.getElementById('trending-offers-grid');
                    if (grid) {
                        grid.style.opacity = '0';
                        setTimeout(() => {
                            grid.innerHTML = html;
                            grid.style.opacity = '1';
                        }, 300);
                    }
                })
                .catch(err => console.error('Error updating offers:', err));
        }, 10000);

        // Live Update for Featured Collections (Every 10 seconds)
        setInterval(() => {
            fetch('api/get_featured_collections.php')
                .then(response => response.text())
                .then(html => {
                    const grid = document.getElementById('featured-collections-grid');
                    if (grid) {
                        grid.style.opacity = '0';
                        setTimeout(() => {
                            grid.innerHTML = html;
                            grid.style.opacity = '1';
                        }, 300);
                    }
                })
                .catch(err => console.error('Error updating featured collections:', err));
        }, 10000);

        // Live Update for Exclusive Deals (Every 10 seconds)
        setInterval(() => {
            fetch('api/get_exclusive_deals.php')
                .then(response => response.text())
                .then(html => {
                    const grid = document.getElementById('exclusive-deals-grid');
                    if (grid) {
                        grid.style.opacity = '0';
                        setTimeout(() => {
                            grid.innerHTML = html;
                            grid.style.opacity = '1';
                        }, 300);
                    }
                })
                .catch(err => console.error('Error updating exclusive deals:', err));
        }, 10000);
    </script>
</body>

</html>