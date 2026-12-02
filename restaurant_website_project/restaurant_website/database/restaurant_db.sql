-- Savanna Table restaurant website database
CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample menu records. Images are loaded from Unsplash.
INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Chicken Plate', 'Main Course', 'Herb-marinated chicken served with seasonal vegetables and a house sauce.', 8500.00, 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=900&q=85'),
('Beef Brochettes', 'Main Course', 'Tender grilled beef skewers with golden potatoes and fresh salad.', 7500.00, 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=85'),
('Creamy Mushroom Pasta', 'Main Course', 'Pasta tossed in a creamy mushroom sauce with herbs and parmesan.', 9000.00, 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=85'),
('Garden Fresh Salad', 'Starters', 'Crisp greens, avocado, tomatoes and a bright citrus dressing.', 5500.00, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85'),
('Crispy Plantain Bites', 'Starters', 'Golden plantain bites served with a lightly spiced dipping sauce.', 4000.00, 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=900&q=85'),
('Passion Fruit Cheesecake', 'Desserts', 'Smooth cheesecake finished with a tangy passion fruit topping.', 4500.00, 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=900&q=85'),
('Chocolate Lava Cake', 'Desserts', 'Warm chocolate cake with a rich, soft centre.', 5000.00, 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85'),
('Fresh Passion Cooler', 'Drinks', 'A refreshing passion fruit drink, freshly prepared to order.', 2500.00, 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=85');
