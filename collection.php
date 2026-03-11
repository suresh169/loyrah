<?php session_start();
include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/collection-layout-fix.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/product-cards-trendy.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .collection-hero {
            height: 35vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9f9f9;
            margin-top: 80px;
            position: relative;
            background-size: cover;
            background-position: center;
            transition: background-image 0.8s ease-in-out, opacity 0.5s;
            color: white;
            text-align: center;
        }

        .collection-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 27, 61, 0.4);
            z-index: 1;
        }

        .collection-hero h1 {
            font-family: var(--font-heading);
            font-size: 4rem;
            font-weight: 800;
            position: relative;
            z-index: 2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: transform 0.8s, opacity 0.5s;
        }


        .filter-bar {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0; 
            border-bottom: 1px solid #eee;
            width: 100%;
            flex-wrap: wrap;
        }

        .filter-item {
            cursor: pointer;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            white-space: nowrap;
        }

        .filter-item.active {
            color: var(--navy);
            border-bottom: 2px solid var(--navy);
            font-weight: 700;
        }

        .highlight-maternity {
            color: white !important;
            font-weight: bold;
            background: linear-gradient(135deg, var(--navy) 0%, #4a90e2 100%);
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(10, 27, 61, 0.3);
            border-bottom: none !important; /* Override standard active underline */
            transform: scale(1.05);
            margin: 0 10px; /* Give it some breathing room */
        }
        
        .highlight-maternity:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(10, 27, 61, 0.4);
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <section class="collection-hero">
        <h1>Our Collection</h1>
    </section>

    <div class="filter-bar">
        <span class="filter-item active" data-filter="all">All</span>
        <?php
        // 2. Fetch Collections
        $cols = $conn->query("SELECT name FROM site_collections WHERE name != 'General' ORDER BY display_order ASC, name ASC");
        if($cols) {
            while($c = $cols->fetch_assoc()) {
                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $c['name']));
                $is_maternity = (stripos($c['name'], 'Maternity') !== false);
                $extra_class = $is_maternity ? ' highlight-maternity' : '';
                // Use DB image_url as banner if available
                $banner = !empty($c['image_url']) ? $c['image_url'] : '';
                echo '<span class="filter-item'.$extra_class.'" data-filter="'.$slug.'" data-banner="'.$banner.'">'.htmlspecialchars($c['name']).'</span>';
            }
        }
        ?>
    </div>

    <section class="section-products">
        <div class="product-grid">
            <?php
            $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';

            if (!empty($search)) {
                $searchTerm = "%" . $conn->real_escape_string($search) . "%";
                $sql = "SELECT p.*, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.id) as review_count 
                        FROM products p 
                        LEFT JOIN reviews r ON p.id = r.product_id 
                        WHERE p.status != 'archived' 
                        AND (p.name LIKE '$searchTerm' OR p.description LIKE '$searchTerm' OR p.category LIKE '$searchTerm' OR p.collection LIKE '$searchTerm') 
                        GROUP BY p.id 
                        ORDER BY p.created_at DESC";
                echo '<div style="width:100%; text-align:center; margin-bottom: 20px; font-size: 1.2rem; color: #2c3e50;">Search results for: <strong>'.htmlspecialchars($search).'</strong></div>';
            } else {
                $sql = "SELECT p.*, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.id) as review_count 
                        FROM products p 
                        LEFT JOIN reviews r ON p.id = r.product_id 
                        WHERE p.status != 'archived' 
                        GROUP BY p.id 
                        ORDER BY p.created_at DESC";
            }

            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($p = $result->fetch_assoc()) {
                    $category = $p['category'];
                    $collection = $p['collection'];
                    
                    // Generate Slugs for array values
                    $cat_arr = explode(',', $category);
                    $cat_slugs = array_map(function($c) {
                        return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $c));
                    }, $cat_arr);
                    $cat_slug = implode(',', $cat_slugs);

                    $col_arr = explode(',', $collection);
                    $col_slugs = array_map(function($c) {
                        return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $c));
                    }, $col_arr);
                    $col_slug = implode(',', $col_slugs);
                    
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
                    
                    echo '
                    <div class="product-card" data-category="' . $cat_slug . '" data-collection="' . $col_slug . '" data-id="' . $p['id'] . '">
                        <div class="product-image-wrapper">
                            ' . ($category == 'maternity' ? '<div class="maternity-badge">Laryoh Special</div>' : '') . '
                            ' . $discount_badge . '
                            <button class="btn-wishlist" title="Add to Favourites"><i class="far fa-heart"></i></button>
                            <img src="' . $p['image_url'] . '" alt="' . $p['name'] . '">
                            <div class="card-overlay">
                                <button class="btn-cart-icon" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>
                            </div>
                        </div>
                        <div class="product-info-wrapper">
                            <div class="product-info-top">
                                <h3 class="product-name">' . $p['name'] . '</h3>
                                ' . ($p['review_count'] > 0 ? '
                                <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px; font-size: 0.8rem;">
                                    <div style="color: #FBBF24;">' . str_repeat('<i class="fas fa-star"></i>', round($p['avg_rating'])) . str_repeat('<i class="far fa-star"></i>', 5 - round($p['avg_rating'])) . '</div>
                                    <span style="color: #64748B;">(' . $p['review_count'] . ')</span>
                                </div>' : '') . '
                                <span class="product-price">' . $price_display . '</span>
                            </div>
                            <button class="btn-buy-now">Buy Now</button>
                            ' . ($category == 'maternity' ? '<div class="maternity-highlight-text">Own Manufacturing - Premium Quality</div>' : '') . '
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="no-products">No products found.</div>';
            }
            ?>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="js/script.js?v=<?php echo time(); ?>"></script>
<script>
    document.addEventListener('contextmenu', event => event.preventDefault());
</script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterItems = document.querySelectorAll('.filter-item');
            const productCards = document.querySelectorAll('.product-card');
            const heroSection = document.querySelector('.collection-hero');
            const heroTitle = heroSection.querySelector('h1');

            const heroData = {
                'all': { 'title': 'Our Collection', 'img': 'images/hero_final.jpg', 'hideTitle': false }
            };

            const updateHero = (filter, bannerUrl) => {
               // Use admin banner if available, else default
               const defaultImg = 'images/hero_final.jpg';
               const img = (bannerUrl && bannerUrl !== '') ? bannerUrl : defaultImg;
               
               heroSection.style.backgroundImage = `url('${img}')`;
               
               // Always show title, unless maybe specific logic requires hiding it.
               // User request: "collection name only shown in the banner like in previous one"
               // This likely means: Just show the text overlay.
               
               heroTitle.style.display = 'block';
               heroTitle.innerText = filter === 'all' ? 'Our Collection' : filter.toUpperCase();
            };

            filterItems.forEach(item => {
                item.addEventListener('click', () => {
                    const filter = item.getAttribute('data-filter');
                    const banner = item.getAttribute('data-banner'); // Ensure PHP outputs this

                    // Update active class
                    filterItems.forEach(i => i.classList.remove('active'));
                    item.classList.add('active');

                    // Update Hero
                    updateHero(filter, banner);

                    productCards.forEach(card => {
                        const category = card.getAttribute('data-category');
                        const collection = card.getAttribute('data-collection');
                        
                        // Split by comma to handle multiple values
                        const categories = category ? category.split(',') : [];
                        const collections = collection ? collection.split(',') : [];

                        // Check if filter matches EITHER category OR collection array
                        if (filter === 'all' || categories.includes(filter) || collections.includes(filter)) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 10);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });

            // Initial Filter Check (from URL)
            const urlParams = new URLSearchParams(window.location.search);
            const initialFilter = urlParams.get('filter');
            if (initialFilter) {
                const target = document.querySelector(`.filter-item[data-filter="${initialFilter}"]`);
                if (target) {
                    target.click();
                } else {
                    updateHero('all');
                }
            }
        });
    </script>
</body>

</html>