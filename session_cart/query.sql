CREATE DATABASE shopping_cart;
USE shopping_cart;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

INSERT INTO products (name, price) VALUES
('Pen', 10.00),
('Notebook', 50.00),
('Bag', 300.00),
('Bottle', 100.00);