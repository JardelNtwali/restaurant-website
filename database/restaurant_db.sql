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
  guests INT NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Chicken Plate','Main Course','Tender grilled chicken served with seasoned sides and fresh vegetables.',8500,'grilled-chicken.jpg'),
('Beef Burger','Main Course','Juicy beef patty with lettuce, tomato and our house sauce.',7000,'beef-burger.jpg'),
('Classic Pizza','Main Course','A crisp, golden base topped with tomato, cheese and herbs.',9500,'pizza.jpg'),
('Vegetable Rice','Main Course','Fluffy rice tossed with colourful seasonal vegetables.',5500,'vegetable-rice.jpg'),
('Chicken Wrap','Snacks','A soft wrap filled with chicken, crunchy vegetables and sauce.',5000,'chicken-wrap.jpg'),
('Fresh Garden Salad','Snacks','A refreshing mix of greens, tomatoes, cucumber and dressing.',4500,'garden-salad.jpg'),
('Fresh Fruit Juice','Drinks','A chilled seasonal fruit juice, freshly prepared.',3000,'fruit-juice.jpg'),
('Chocolate Cake','Desserts','A soft chocolate slice for a sweet finish to your meal.',4000,'chocolate-cake.jpg');
