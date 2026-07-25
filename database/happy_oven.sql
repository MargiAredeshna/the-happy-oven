-- The Happy Oven - Bakery E-commerce Database
-- MySQL Schema with relationships and seed data

CREATE DATABASE IF NOT EXISTS happy_oven CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE happy_oven;

-- Admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Customers
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Customer Addresses
CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    label VARCHAR(50) DEFAULT 'Home',
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255) DEFAULT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(20) NOT NULL,
    is_default TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    short_description VARCHAR(500) DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    image2 VARCHAR(255) DEFAULT NULL,
    image3 VARCHAR(255) DEFAULT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    is_bestseller TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Cart
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT DEFAULT NULL,
    session_id VARCHAR(100) DEFAULT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    customer_id INT NOT NULL,
    shipping_name VARCHAR(100) NOT NULL,
    shipping_phone VARCHAR(20) NOT NULL,
    shipping_email VARCHAR(150) NOT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_state VARCHAR(100) NOT NULL,
    shipping_pincode VARCHAR(20) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'COD',
    status ENUM('pending','confirmed','processing','shipped','delivered','cancelled','completed') DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Order Items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Contact Messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Newsletter Subscribers
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    rating TINYINT DEFAULT 5,
    image VARCHAR(255) DEFAULT NULL,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed: Default Admin (password: admin123)
INSERT INTO admins (name, email, password, phone) VALUES
('Admin', 'admin@happyoven.com', '$2y$10$orXF7HHDb33/x/eFHKq.IuZgCIkxz8qVvTt1IbYXgoKzxn6rUUz9S', '9876543210');

-- Categories
INSERT INTO categories (name, slug, description, image, status) VALUES
('Cakes', 'cakes', 'Delicious fresh cakes for every celebration', 'cakes.jpg', 1),
('Bread', 'bread', 'Freshly baked artisan breads', 'bread.jpg', 1),
('Pastries', 'pastries', 'Flaky and buttery pastries', 'pastries.jpg', 1),
('Cookies', 'cookies', 'Crispy and chewy homemade cookies', 'cookies.jpg', 1),
('Cupcakes', 'cupcakes', 'Delightful cupcakes with frosting', 'cupcakes.jpg', 1),
('Donuts', 'donuts', 'Soft glazed and filled donuts', 'donuts.jpg', 1);

-- Products
INSERT INTO products (category_id, name, slug, description, short_description, price, discount_price, stock, image, is_featured, is_bestseller, status) VALUES
(1, 'Chocolate Truffle Cake', 'chocolate-truffle-cake', 'Rich layers of moist chocolate sponge filled with silky chocolate ganache and topped with chocolate truffles. Perfect for birthdays and celebrations.', 'Rich chocolate cake with ganache', 899.00, 749.00, 25, 'chocolate-cake.jpg', 1, 1, 1),
(1, 'Red Velvet Cake', 'red-velvet-cake', 'Classic red velvet cake with cream cheese frosting. Soft, moist, and elegantly decorated for special occasions.', 'Classic red velvet with cream cheese', 999.00, 849.00, 20, 'red-velvet.jpg', 1, 1, 1),
(1, 'Vanilla Buttercream Cake', 'vanilla-buttercream-cake', 'Light vanilla sponge layered with smooth buttercream frosting. A timeless favorite for all ages.', 'Light vanilla with buttercream', 699.00, NULL, 30, 'vanilla-cake.jpg', 1, 0, 1),
(2, 'Artisan Sourdough', 'artisan-sourdough', 'Handcrafted sourdough bread with a crispy crust and soft, tangy interior. Baked fresh daily.', 'Crispy crust, tangy interior', 180.00, NULL, 40, 'sourdough.jpg', 1, 1, 1),
(2, 'Whole Wheat Loaf', 'whole-wheat-loaf', 'Nutritious whole wheat bread made with premium flour. Soft texture with a wholesome taste.', 'Healthy whole wheat bread', 120.00, 99.00, 50, 'wheat-bread.jpg', 0, 0, 1),
(2, 'Garlic Herb Bread', 'garlic-herb-bread', 'Aromatic bread infused with garlic and fresh herbs. Perfect companion for soups and pasta.', 'Garlic and herb infused bread', 150.00, NULL, 35, 'garlic-bread.jpg', 0, 1, 1),
(3, 'Butter Croissant', 'butter-croissant', 'Flaky, buttery French-style croissants baked to golden perfection. A breakfast classic.', 'Flaky French butter croissant', 80.00, NULL, 60, 'croissant.jpg', 1, 1, 1),
(3, 'Chocolate Danish', 'chocolate-danish', 'Layered pastry filled with rich chocolate cream. An irresistible sweet treat.', 'Chocolate-filled Danish pastry', 95.00, 79.00, 45, 'danish.jpg', 0, 0, 1),
(3, 'Fruit Tart', 'fruit-tart', 'Crisp tart shell filled with vanilla custard and topped with fresh seasonal fruits.', 'Custard tart with fresh fruits', 220.00, NULL, 20, 'fruit-tart.jpg', 1, 0, 1),
(4, 'Chocolate Chip Cookies', 'chocolate-chip-cookies', 'Classic cookies loaded with gooey chocolate chips. Soft centers with crispy edges. Pack of 6.', 'Pack of 6 chocolate chip cookies', 199.00, 149.00, 80, 'choco-cookies.jpg', 1, 1, 1),
(4, 'Butter Cookies', 'butter-cookies', 'Melt-in-mouth butter cookies with a delicate crumb. Perfect with tea or coffee. Pack of 12.', 'Pack of 12 butter cookies', 249.00, NULL, 70, 'butter-cookies.jpg', 0, 0, 1),
(5, 'Vanilla Cupcakes', 'vanilla-cupcakes', 'Fluffy vanilla cupcakes topped with swirls of buttercream. Box of 6 assorted designs.', 'Box of 6 vanilla cupcakes', 299.00, 249.00, 40, 'vanilla-cupcakes.jpg', 1, 1, 1),
(5, 'Chocolate Fudge Cupcakes', 'chocolate-fudge-cupcakes', 'Decadent chocolate cupcakes with fudge frosting and chocolate shavings. Box of 6.', 'Box of 6 chocolate fudge cupcakes', 349.00, NULL, 35, 'choco-cupcakes.jpg', 1, 0, 1),
(6, 'Glazed Donuts', 'glazed-donuts', 'Soft, fluffy donuts with a sweet glaze. Classic American-style. Pack of 4.', 'Pack of 4 glazed donuts', 180.00, 149.00, 55, 'glazed-donuts.jpg', 1, 1, 1),
(6, 'Chocolate Filled Donuts', 'chocolate-filled-donuts', 'Pillowy donuts filled with rich chocolate cream and dusted with sugar. Pack of 4.', 'Pack of 4 chocolate filled donuts', 220.00, NULL, 40, 'choco-donuts.jpg', 0, 1, 1);

-- Testimonials
INSERT INTO testimonials (customer_name, message, rating, status) VALUES
('Priya Sharma', 'The chocolate truffle cake was absolutely divine! Soft, moist, and perfectly sweet. The Happy Oven is our go-to bakery for every celebration.', 5, 1),
('Rahul Mehta', 'Fresh sourdough every morning — nothing beats it. Friendly staff and consistent quality. Highly recommended!', 5, 1),
('Ananya Patel', 'Ordered cupcakes for my daughter''s birthday. They looked beautiful and tasted even better. Will order again!', 5, 1),
('Vikram Singh', 'Best croissants in town! Flaky, buttery, and always fresh. The Happy Oven never disappoints.', 4, 1);

-- Sample Customer (password: customer123)
INSERT INTO customers (name, email, password, phone, status) VALUES
('Demo Customer', 'customer@example.com', '$2y$10$CizrOAtKz0aRB6VKtA2hwOYalqihYAakEstLHhfv4tQdTyEwPvb1y', '9876543211', 1);
