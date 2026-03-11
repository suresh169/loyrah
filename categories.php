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
    <title>Categories | Laryoh Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/collection-layout-fix.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .cat-hero {
            height: 30vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
            margin-top: 80px;
        }

        .cat-hero h1 {
            font-family: var(--font-heading);
            font-size: 3.5rem;
            font-weight: 800;
        }

        .cat-list-grid {
            padding: 4rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .full-cat-card {
            position: relative;
            height: 350px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .full-cat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .full-cat-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.6s;
        }

        .full-cat-card:hover img {
            transform: scale(1.05);
        }

        .full-cat-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            z-index: 2;
        }

        .full-cat-content h2 {
            font-family: var(--font-heading);
            font-size: 2rem; /* Reduced from 3rem to fit */
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 27, 61, 0.4);
        }
        /* Special Badge Styling */
        .special-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            /* Removed center transform */
            background: white;
            color: var(--navy);
            padding: 6px 12px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            z-index: 10;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            border-radius: 6px;
            font-family: var(--font-heading);
        }
    </style>
</head>

<body>
    <?php 
    include 'header.php'; 
    // Fetch Site Banner
    $banner_res = $conn->query("SELECT setting_value FROM site_settings WHERE setting_key = 'category_page_banner'");
    $page_banner = ($banner_res && $banner_res->num_rows > 0) ? $banner_res->fetch_assoc()['setting_value'] : '';
    ?>
    
    <section class="cat-hero" style="<?php echo $page_banner ? "background: url('$page_banner') no-repeat center center; background-size: cover;" : ""; ?>">
        <h1 style="<?php echo $page_banner ? "color: white; text-shadow: 0 2px 15px rgba(0,0,0,0.5);" : ""; ?>">Shop By Category</h1>
    </section>

    <div class="cat-list-grid">
        <?php
        $cats_sql = "SELECT * FROM site_categories WHERE name != 'Uncategorized' ORDER BY display_order ASC";
        $cats_res = $conn->query($cats_sql);

        if ($cats_res && $cats_res->num_rows > 0) {
            while ($cat = $cats_res->fetch_assoc()) {
                $name = htmlspecialchars($cat['name']);
                $slug = strtolower(str_replace([' ', '&'], '', $cat['name']));
                
                // Image Logic: Use DB image if exists, else fallback
                $img = !empty($cat['image_url']) ? $cat['image_url'] : 'images/cat_ethnic.jpg';
                
                // Fallbacks if DB image is empty (Legacy Hardcoding)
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
                
                // Special Badge Logic (e.g. for Maternity)
                $is_special = (stripos($name, 'Maternity') !== false);
                $special_html = $is_special ? 
                    '<div class="special-badge">Laryoh Special</div> <div class="overlay" style="background: rgba(10, 27, 61, 0.45);"></div>' : 
                    '<div class="overlay"></div>';
                
                // Description Logic (Hardcoded for now based on name, or generic)
                $desc = 'Explore Styling';
                if(stripos($name, 'Western') !== false) $desc = 'Buy 2 @ ₹499 onwards';
                elseif(stripos($name, 'Ethnic') !== false) $desc = 'Sarees & Kurtis';
                elseif(stripos($name, 'Daily') !== false) $desc = 'Nighties & Comfort';
                elseif(stripos($name, 'Co-ord') !== false) $desc = 'Buy 2 @ ₹549';
                elseif($is_special) $desc = 'Own Manufacturing - Premium Fabric';

                ?>
                <div class="full-cat-card <?php echo $is_special ? 'special-cat-card' : ''; ?>" onclick="openCategory('<?php echo $name; ?>', '<?php echo $slug; ?>')">
                    <?php echo $special_html; ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>">
                    <div class="full-cat-content">
                        <h2><?php echo $name; ?></h2>
                        <div style="font-weight: 500; letter-spacing: 0.5px; opacity: 0.9; text-transform: uppercase; font-size: 0.9rem;">
                            <?php echo $desc; ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<p style="text-align:center; grid-column:1/-1;">No categories found.</p>';
        }
        ?>
    </div>

    <?php include 'footer.php'; ?>

    <!-- Category Modal -->
    <div id="categoryModal" class="cat-modal" style="display:none;">
        <div class="cat-modal-content">
            <div class="cat-modal-header">
                <h2 id="modalTitle">Category Name</h2>
                <span class="close-modal" onclick="closeCategory()">&times;</span>
            </div>
            <div id="modalBody" class="product-grid" style="padding: 2rem;">
                <!-- Products will load here -->
                <div style="text-align:center; width:100%; padding:2rem;"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
            </div>
        </div>
    </div>

    <style>
        .cat-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            overflow-y: auto;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 50px;
            backdrop-filter: blur(5px);
        }
        .cat-modal-content {
            background: white;
            width: 90%;
            max-width: 1200px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            min-height: 50vh;
            margin-bottom: 50px;
            animation: slideUp 0.3s ease-out;
        }
        .cat-modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
            border-radius: 8px 8px 0 0;
        }
        .cat-modal-header h2 {
            margin: 0;
            font-family: var(--font-heading);
            color: var(--navy);
            font-size: 2rem;
        }
        .close-modal {
            font-size: 2rem;
            cursor: pointer;
            color: #666;
            transition: 0.3s;
        }
        .close-modal:hover { color: #e74c3c; transform: rotate(90deg); }
        
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>

    <script src="js/script.js?v=<?php echo time(); ?>"></script>
    <script>
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
    <script>
        function openCategory(name, slug) {
            document.getElementById('categoryModal').style.display = 'flex';
            document.getElementById('modalTitle').textContent = name;
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
            
            const modalBody = document.getElementById('modalBody');
            modalBody.innerHTML = '<div style="text-align:center; width:100%; padding:2rem; grid-column: 1/-1;"><i class="fas fa-spinner fa-spin fa-2x" style="color:var(--navy);"></i><p style="margin-top:10px;">Loading exclusive collection...</p></div>';
            
            // Fetch Products
            fetch(`api/fetch_category_products.php?category=${encodeURIComponent(name)}`)
                .then(response => response.text())
                .then(html => {
                    modalBody.innerHTML = html;
                })
                .catch(err => {
                    console.error(err);
                    modalBody.innerHTML = '<p style="text-align:center; color:red;">Failed to load products. Please try again.</p>';
                });
        }

        function closeCategory() {
            document.getElementById('categoryModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Close on click outside
        window.onclick = function(event) {
            const modal = document.getElementById('categoryModal');
            if (event.target == modal) {
                closeCategory();
            }
        }
    </script>
</body>

</html>