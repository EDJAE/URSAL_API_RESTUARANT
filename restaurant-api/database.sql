CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS menu_items (
    id          INT(11)         NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)    NOT NULL,
    price       DECIMAL(10,2)   NOT NULL,
    category    VARCHAR(50)     NOT NULL,
    description VARCHAR(255)    NOT NULL,
    status      VARCHAR(20)     NOT NULL DEFAULT 'Available',
    image_url   VARCHAR(300)    DEFAULT '',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO menu_items (name, price, category, description, status, image_url) VALUES
('Crispy Lechon Kawali',  320.00, 'Main Course', 'Deep-fried pork belly, extra crispy with liver sauce', 'Available', ''),
('Sinigang na Baboy',     280.00, 'Main Course', 'Pork ribs in tamarind broth with fresh vegetables',   'Available', ''),
('Mango Float',           150.00, 'Dessert',     'Layers of graham crackers, cream, and fresh mangoes', 'Available', ''),
('Buko Juice',             80.00, 'Drinks',      'Fresh young coconut juice, served chilled',            'Available', ''),
('Chicken Inasal',        250.00, 'Main Course', 'Grilled marinated chicken with garlic rice',           'Sold Out',  '');
