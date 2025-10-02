-- Use or create the database
CREATE DATABASE IF NOT EXISTS shoesify;
USE shoesify;

-- 1. Product Groups Table (for grouping different colors of the same product)
CREATE TABLE IF NOT EXISTS product_groups ( -- Table for product groups
    id INT AUTO_INCREMENT PRIMARY KEY, -- Primary key for the product group
    name VARCHAR(100) NOT NULL -- Name of the product group
);

-- 2. Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_group_id INT, -- Foreign key to group products with the same name
    product_name VARCHAR(100), -- Name of the product
    color VARCHAR(50),
    gender ENUM('Men', 'Women', 'Unisex'), 
    description TEXT,
    price DECIMAL(10, 2), -- Price of the product
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Timestamp for creation
    FOREIGN KEY (product_group_id) REFERENCES product_groups(id) ON DELETE CASCADE
);

-- 3. Product Sizes Table
CREATE TABLE IF NOT EXISTS product_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    size INT,
    stock INT,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE --foreign key for consistency
);

-- 4. Product Images Table
CREATE TABLE IF NOT EXISTS product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    image_path VARCHAR(255),
    angle VARCHAR(50), -- Angle of the image
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 5. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Primary key for the user
    username VARCHAR(50) UNIQUE, -- Unique username
    email VARCHAR(100) UNIQUE, -- Unique email
    password VARCHAR(255), -- Store hashed passwords for security
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Primary key for the order
    user_id INT, -- Foreign key to the user
    total_amount DECIMAL(10, 2), -- Total amount of the order
    status ENUM('Pending', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Pending', -- Status of the order
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Timestamp for the order
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL -- Foreign key for consistency
);

-- 7. Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Primary key for the order item
    order_id INT, -- Foreign key to the order
    product_id INT, -- Foreign key to the product
    size INT, -- Size of the product
    quantity INT, -- Quantity of the product
    price DECIMAL(10, 2), -- Price at the time of purchase
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);


-- Shopping Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Primary key for the cart
    user_id INT, -- Foreign key to the user
    product_id INT, -- Foreign key to the product
    size INT, -- Size of the product
    quantity INT, -- Quantity of the product
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Timestamp for addition
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Addresses Table
CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Primary key for the address
    user_id INT, -- Foreign key to the user
    address_line1 VARCHAR(255), -- First line of the address
    address_line2 VARCHAR(255), -- Second line of the address
    city VARCHAR(50), -- City of the address
    state VARCHAR(50), -- State of the address
    postal_code VARCHAR(20), -- Postal code of the address
    country VARCHAR(50), -- Country of the address
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE -- we want to delete the address if the user is deleted
);
