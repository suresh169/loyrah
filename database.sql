CREATE DATABASE IF NOT EXISTS dress;
USE dress;

CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, password) VALUES ('admin', 'admin123');

INSERT INTO products (name, price, category, image_url, description) VALUES
('Premium Floral Kurti', 'From ₹199', 'kurtis', 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?q=80&w=1200', 'Elegant cotton kurti with floral patterns.'),
('Visiri Silk Saree', 'Under ₹899', 'sarees', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?q=80&w=1200', 'Traditional silk saree with intricate visiri work.'),
('Trendy Short Maxi', 'Buy 2 @ ₹699', 'western', 'https://images.unsplash.com/photo-1613482184974-91694f42095f?q=80&w=1200', 'Modern short maxi dress for casual outings.'),
('Celebrity Style Saree', 'Under ₹999', 'sarees', 'https://images.unsplash.com/photo-1583391733956-6c78276477e2?q=80&w=1200', 'Designer saree as seen on your favorite stars.'),
('Work Wear Cotton Saree', 'Buy 2 @ ₹499', 'sarees', 'https://images.unsplash.com/photo-1610030469668-935142b9c7a6?q=80&w=1200', 'Comfy cotton saree for daily office use.'),
('Floral Co-ord Set', 'Buy 2 @ ₹549', 'coords', 'https://images.unsplash.com/photo-1596783074918-c84cb06531ca?q=80&w=1200', 'Matching top and bottom floral set.');

CREATE TABLE IF NOT EXISTS chat_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    sender ENUM('user', 'admin') NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
