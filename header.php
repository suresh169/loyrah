<?php
// Ensure session is started if not already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Header -->
<header class="header-transparent">
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.png" alt="Laryoh Logo" style="height: 70px; width: auto; display: block;">
        </a>
    </div>
    <button class="menu-toggle" aria-label="Toggle Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <nav>
        <ul>
            <?php if (isset($_SESSION['admin_id']) || isset($_SESSION['user_id'])): ?>
                <li><a href="index.php" class="nav-icon" title="Home" style="color: #2c3e50; font-size: 1.2rem;"><i class="fas fa-home"></i></a></li>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Search Icon (Moved Next to Home) -->
            <li style="position: relative;">
                <a href="#" class="nav-icon" onclick="event.preventDefault(); var d=document.getElementById('search-dropdown'); d.style.display = (d.style.display==='block'?'none':'block');" title="Search">
                    <i class="fas fa-search"></i>
                </a>
                <div id="search-dropdown" style="display: none; position: absolute; top: 45px; left: -20px; background: white; padding: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); border-radius: 12px; z-index: 9999; width: 350px; border: 1px solid #eef2f7; animation: fadeIn 0.2s ease-out;">
                    <form action="collection.php" method="GET" style="display: flex; gap: 10px; margin:0;">
                        <input type="text" name="search" placeholder="Search for products..." style="flex: 1; padding: 12px 16px; border: 2px solid #f1f5f9; border-radius: 8px; font-size: 0.95rem; color: #2d3436; outline: none; transition: all 0.3s;" onfocus="this.style.borderColor='#2c3e50'; this.style.background='white'" onblur="this.style.borderColor='#f1f5f9'; this.style.background='#fcfcfc'">
                        <button type="submit" style="background: #2c3e50; color: white; border: none; padding: 0 18px; border-radius: 8px; cursor: pointer; font-size: 1rem;"><i class="fas fa-arrow-right"></i></button>
                    </form>
                </div>
            </li>
            <?php endif; ?>

            <li><a href="collection.php">Collection</a></li>
            <li><a href="categories.php">Categories</a></li>

            <li><a href="contact.php">Contact</a></li>
            
            <!-- Cart Link -->
            <?php if (!isset($_SESSION['admin_id'])): ?>
            <li>
                <a href="cart.php" class="nav-icon" title="Cart">
                    <i class="fas fa-shopping-cart"></i> Cart
                    <span class="cart-count" style="display: none;">0</span>
                </a>
            </li>
            <?php endif; ?>

            <?php if (isset($_SESSION['admin_id'])): ?>
                <!-- Admin is logged in - Show Admin Panel -->
                <li><a href="admin/index.php" class="nav-icon" title="Admin Dashboard" style="color: #e74c3c;"><i
                            class="fas fa-shield-alt"></i> Admin Panel</a></li>

            <?php elseif (isset($_SESSION['user_id'])): ?>
                <!-- Regular user is logged in - Show Account -->
                <li><a href="user/dashboard.php" class="nav-icon" title="My Account"><i class="fas fa-user-circle"></i>
                        Account</a></li>

            <?php else: ?>
                <!-- No one is logged in - Show Login/Sign Up and Admin -->
                <li><a href="user/login.php" class="nav-icon" title="Login or Signup"><i class="fas fa-user"></i> Login /
                        Sign Up</a></li>
                <li><a href="admin/login.php" class="nav-icon" title="Admin Access" style="color: #e74c3c;"><i
                            class="fas fa-shield-alt"></i> Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>