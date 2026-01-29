-- create database
CREATE DATABASE IF NOT EXISTS bubbly_bliss;
USE bubbly_bliss;

-- products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(6,2) NOT NULL,
    stock INT NOT NULL,
    image VARCHAR(100) NOT NULL,
    collection_name VARCHAR(50) NOT NULL,
    ingredients TEXT NOT NULL,
    weight VARCHAR(20) NOT NULL
);

-- admins table
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- admin accounts
INSERT INTO admins (username, password) VALUES
('admin', 'admin00'),
('Sara', 'sara35'),
('Njoud', 'njoud59'),
('Norah', 'norah10'),
('Hebah', 'hebah30'),
('Asala', 'asala29'),
('Jana', 'jana52'),
('Remaz', 'remaz42');

-- green tea collection 
INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES
('Green Tea Facial Bar', 'Refreshing facial soap with green tea extract', 33.99, 30, 'Green tea soap.jpeg', 'Green Tea', 'Saponified oils (Olive, Coconut, Palm), Green Tea Extract, Matcha Powder', '100g'),
('Green Tea Body Soap', 'Detoxifying green tea body soap', 27.99, 25, 'Green tea soap.jpeg', 'Green Tea', 'Saponified oils (Olive, Coconut, Palm), Green Tea Extract, Tea Tree Oil', '120g'),
('Green Tea Bath Bomb', 'Relaxing green tea bath bomb', 19.99, 50, 'Green tea.jpeg', 'Green Tea', 'Sodium Bicarbonate, Citric Acid, Green Tea Extract, Natural Color', '160g');

-- honey & oats collection 
INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES
('Honey & Oats Facial Bar', 'Gentle exfoliating facial soap with oatmeal', 32.99, 30, 'Honey&oats soap.jpeg', 'Honey & Oats', 'Saponified oils (Olive, Coconut, Palm), Raw Honey, Ground Oatmeal', '100g'),
('Honey & Oats Body Soap', 'Moisturizing honey and oats body soap', 26.99, 35, 'Honey&oats soap.jpeg', 'Honey & Oats', 'Saponified oils (Olive, Coconut, Palm), Raw Honey, Ground Oatmeal, Vanilla Extract', '120g'),
('Honey & Oats Bath Bomb', 'Soothing honey bath bomb', 20.99, 45, 'Honey&oats.jpeg', 'Honey & Oats', 'Sodium Bicarbonate, Citric Acid, Honey Powder, Oat Milk, Natural Color', '160g');

-- lavender collection 
INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES
('Lavender Facial Bar', 'Gentle facial cleanser with lavender essential oil', 35.99, 30, 'Lavender soap.jpeg', 'Lavender', 'Saponified oils (Olive, Coconut, Palm), Lavender Essential Oil, Kaolin Clay', '100g'),
('Lavender Body Soap', 'Classic lavender soap with shea butter', 25.99, 25, 'Lavender soap.jpeg', 'Lavender', 'Saponified oils (Olive, Coconut, Palm), Lavender Essential Oil, Shea Butter', '120g'),
('Lavender Bath Bomb', 'Relaxing bath bomb with lavender', 19.99, 50, 'Lavender soap.jpeg', 'Lavender', 'Sodium Bicarbonate, Citric Acid, Lavender Essential Oil, Natural Color', '160g');

-- lemon & curcuma collection 
INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES
('Lemon & Curcuma Facial Bar', 'Brightening facial soap with citrus', 32.99, 30, 'Lemon&curcuma.jpeg', 'Lemon & Curcuma', 'Saponified oils (Olive, Coconut, Palm), Lemon Extract, Turmeric Powder', '100g'),
('Lemon & Curcuma Body Soap', 'Invigorating citrus body soap', 25.99, 35, 'Lemon&curcuma soap.jpeg', 'Lemon & Curcuma', 'Saponified oils (Olive, Coconut, Palm), Lemon Oil, Turmeric Extract', '120g'),
('Lemon & Curcuma Bath Bomb', 'Energizing citrus bath bomb', 19.99, 45, 'Lemon&curcuma.jpeg', 'Lemon & Curcuma', 'Sodium Bicarbonate, Citric Acid, Lemon Oil, Turmeric, Natural Color', '160g');

-- pumpkin collection
INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES
('Pumpkin Facial Bar', 'Nourishing facial soap with pumpkin extract', 34.99, 30, 'Pumpkin soap.jpeg', 'Pumpkin', 'Saponified oils (Olive, Coconut, Palm), Pumpkin Extract, Cinnamon Essential Oil', '100g'),
('Pumpkin Body Soap', 'Warming pumpkin spice body soap', 28.99, 35, 'Pumpkin soap.jpeg', 'Pumpkin', 'Saponified oils (Olive, Coconut, Palm), Pumpkin Seed Oil, Clove Essential Oil', '120g'),
('Pumpkin Bath Bomb', 'Autumn inspired pumpkin bath bomb', 21.99, 40, 'Pumpkin soap.jpeg', 'Pumpkin', 'Sodium Bicarbonate, Citric Acid, Pumpkin Extract, Natural Color', '160g');

-- rose collection 
INSERT INTO products (name, description, price, stock, image, collection_name, ingredients, weight) VALUES
('Rose Facial Bar', 'Nourishing facial soap with rose', 35.99, 30, 'Rose soap.jpeg', 'Rose', 'Saponified oils (Olive, Coconut, Palm), Rose Essential Oil, Pink Clay', '100g'),
('Rose Body Soap', 'Luxurious rose body soap', 29.99, 35, 'Rose soap.jpeg', 'Rose', 'Saponified oils (Olive, Coconut, Palm), Rose Essential Oil, Shea Butter', '120g'),
('Rose Bath Bomb', 'Elegant rose bath bomb', 22.99, 40, 'rose.jpeg', 'Rose', 'Sodium Bicarbonate, Citric Acid, Rose Essential Oil, Natural Color', '160g');