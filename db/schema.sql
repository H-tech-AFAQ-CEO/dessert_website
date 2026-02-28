-- Sweet Delights Database Schema
-- This file contains the database schema and sample data for the dessert e-commerce website

-- Create products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500)
);

-- Create admin_users table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

-- Create orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    items_json JSON,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample product data
INSERT INTO products (name, category, description, price, image_url) VALUES
('Chocolate Cake', 'Desserts', 'Rich, moist chocolate layers with premium cocoa and chocolate ganache', 12.99, 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Vanilla Dream', 'Ice Cream', 'Classic vanilla made with real Madagascar vanilla beans and cream', 8.99, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Truffle Box', 'Chocolate', 'Assorted handmade truffles in an elegant gift box - perfect for gifting', 24.99, 'https://images.unsplash.com/photo-1511381939415-e44015466834?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Cookie Platter', 'Desserts', 'Dozen freshly baked assorted cookies including chocolate chip, oatmeal, and macadamia', 15.99, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Lemon Sorbet', 'Ice Cream', 'Refreshing citrus sorbet made with organic lemons, completely dairy-free', 7.99, 'https://images.unsplash.com/photo-1551024506-0bccd828d307?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
('Gift Hamper', 'Chocolate', 'Premium chocolate selection with truffles, bars, and bonbons for special occasions', 34.99, 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');