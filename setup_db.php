<?php
include 'db.php';

echo "<h1>Laryoh Boutique - Database Setup</h1>";

// 1. Create Admins Table
$sql1 = "CREATE TABLE IF NOT EXISTS admins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql1)) {
    echo "<p>✅ Admins table ready.</p>";
} else {
    echo "<p>❌ Error creating admins table: " . $conn->error . "</p>";
}

// 2. Seed Admin User
$checkAdmin = $conn->query("SELECT * FROM admins WHERE username = 'admin'");
if ($checkAdmin->num_rows == 0) {
    if ($conn->query("INSERT INTO admins (username, password) VALUES ('admin', 'admin123')")) {
        echo "<p>✅ Admin user created (admin / admin123).</p>";
    }
} else {
    echo "<p>ℹ️ Admin user already exists.</p>";
}

// 3. Create Contact Messages Table
$sql2 = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql2)) {
    echo "<p>✅ Contact messages table ready.</p>";
} else {
    echo "<p>❌ Error creating messages table: " . $conn->error . "</p>";
}

// 4. Update Products Table (Add category if missing)
$result = $conn->query("SHOW COLUMNS FROM products LIKE 'category'");
if ($result->num_rows == 0) {
    if ($conn->query("ALTER TABLE products ADD COLUMN category VARCHAR(50) NOT NULL AFTER price")) {
        echo "<p>✅ Products table updated with categories.</p>";
    }
} else {
    echo "<p>ℹ️ Products table already has categories.</p>";
}

// 5. Populate Dummy Collections
$categories = [
    'sarees' => [
        ['Silk Elegance Saree', 899, 'High-quality silk saree for special occasions.', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?q=80&w=800'],
        ['Cotton Daily Saree', 499, 'Comfortable cotton saree for daily wear.', 'https://images.unsplash.com/photo-1621430043160-59be73427384?q=80&w=800'],
        ['Celebrity Style Saree', 999, 'Designer saree as seen on your favorite stars.', 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?q=80&w=1200']
    ],
    'kurtis' => [
        ['Designer kurti', 599, 'Elegant designer kurti with intricate embroidery.', 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?q=80&w=800'],
        ['Casual Print Kurti', 399, 'Breathable cotton print kurti.', 'https://images.unsplash.com/photo-1589156280159-27698a70f29e?q=80&w=800']
    ],
    'western' => [
        ['Floral Summer Dress', 799, 'Stylish floral print western dress.', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?q=80&w=800'],
        ['Casual Denim Top', 459, 'Classic denim top for a modern look.', 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?q=80&w=800']
    ],
    'coords' => [
        ['Linen Co-ord Set', 999, 'Premium linen co-ord set for summer comfort.', 'https://images.unsplash.com/photo-1596783074918-c84cb06531ca?q=80&w=800'],
        ['Velvet Track Set', 850, 'Cozy velvet co-ord set for casual outings.', 'https://images.unsplash.com/photo-1581044777550-4cfa60707c03?q=80&w=800']
    ],
    'maternity' => [
        ['Laryoh Premium Gown', 899, 'Specifically designed for comfort and style.', 'images/maternity_special.png'],
        ['Ethnic Maternity Kurti', 599, 'Traditional look with pregnancy-friendly design.', 'images/maternity_special.png']
    ]
];

// Optional: Clear existing products for a clean start if you want to re-seed
// $conn->query("TRUNCATE TABLE products"); 

foreach ($categories as $cat => $items) {
    foreach ($items as $p) {
        $name = $conn->real_escape_string($p[0]);
        $price = $p[1];
        $desc = $conn->real_escape_string($p[2]);
        $img = $conn->real_escape_string($p[3]);
        
        // Check if product exists already to avoid duplicates
        $check = $conn->query("SELECT * FROM products WHERE name = '$name'");
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO products (name, price, category, image_url, description) VALUES ('$name', '$price', '$cat', '$img', '$desc')");
            echo "<p>✅ Added product: $name</p>";
        } else {
            // Update price if it was 0.00
            $conn->query("UPDATE products SET price = '$price' WHERE name = '$name' AND (price = 0 OR price IS NULL)");
            echo "<p>ℹ️ Product $name updated/verified.</p>";
        }
    }
}

echo "<br><a href='collection.php' style='padding: 10px 20px; background: #0a1b3d; color: white; text-decoration: none; border-radius: 5px;'>View Collection</a>";
?>
