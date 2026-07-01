DROP DATABASE IF EXISTS fleure_db;
CREATE DATABASE fleure_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fleure_db;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL DEFAULT 2,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password VARCHAR(255) NOT NULL,
  address VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE flowers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  color VARCHAR(50),
  season VARCHAR(50),
  care TEXT
) ENGINE=InnoDB;

CREATE TABLE bouquets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL,
  stock INT DEFAULT 0,
  is_featured TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE bouquet_flowers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bouquet_id INT NOT NULL,
  flower_id INT NOT NULL,
  quantity INT DEFAULT 1,
  FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE,
  FOREIGN KEY (flower_id) REFERENCES flowers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status VARCHAR(40) DEFAULT 'Новый',
  delivery_address VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  bouquet_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (bouquet_id) REFERENCES bouquets(id)
) ENGINE=InnoDB;

CREATE TABLE favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  bouquet_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_fav (user_id,bouquet_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  bouquet_id INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (bouquet_id) REFERENCES bouquets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO roles(name) VALUES ('admin'),('client');
INSERT INTO users(role_id,full_name,email,phone,password,address) VALUES
(1,'Администратор Fleuré','admin@fleure.local','+70000000000','admin123','Москва'),
(2,'Анна Иванова','anna@example.com','+79991112233','client123','Москва, ул. Цветочная, 15');

INSERT INTO categories(name,description) VALUES
('Романтические букеты','Элегантные букеты для любви и особенных моментов'),
('Свадебные букеты','Премиальные цветочные композиции для свадеб и церемоний'),
('Букеты на день рождения','Яркие букеты для праздников и поздравлений'),
('Подарочные боксы','Фирменные цветочные боксы в премиальной упаковке'),
('Сезонные цветы','Свежие сезонные композиции');

INSERT INTO flowers(name,color,season,care) VALUES
('Роза','Розовый','Круглый год','Держите в прохладной воде и ежедневно подрезайте стебли.'),
('Пион','Нежно-розовый','Весна','Избегайте прямого солнца и регулярно обновляйте воду.'),
('Тюльпан','Белый','Весна','Храните в прохладном помещении.'),
('Лилия','Белый','Лето','Удаляйте пыльцу и поддерживайте воду чистой.'),
('Гортензия','Голубой','Лето','Нуждается в большом количестве воды.'),
('Эвкалипт','Зелёный','Круглый год','Используется как зелень, держите стебли влажными.');

INSERT INTO bouquets(category_id,name,description,price,image,stock,is_featured) VALUES
(1,'Романтический румянец','Нежные розовые розы, пионы и эвкалипт в премиальной упаковке.',59000,'https://images.unsplash.com/photo-1561181286-d3fee7d55364?auto=format&fit=crop&w=900&q=80',25,1),
(2,'Белая элегантность','Белые розы и лилии для особенных событий.',69000,'https://images.unsplash.com/photo-1487070183336-b863922373d4?auto=format&fit=crop&w=900&q=80',18,1),
(3,'Солнечная радость','Тёплые жёлтые цветы для дней рождения и радостных моментов.',49000,'https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?auto=format&fit=crop&w=900&q=80',30,1),
(4,'Бархатная роза','Премиальные розы в фирменной круглой коробке.',79000,'https://images.unsplash.com/photo-1518709779341-56cf4535e94b?auto=format&fit=crop&w=900&q=80',12,1),
(5,'Лавандовая мечта','Нежная сезонная композиция в лавандовых оттенках.',55000,'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=900&q=80',20,0),
(1,'Красная страсть','Классические красные розы с атласной лентой.',75000,'https://images.unsplash.com/photo-1548094990-c16ca90f1f0d?auto=format&fit=crop&w=900&q=80',16,0);

INSERT INTO bouquet_flowers(bouquet_id,flower_id,quantity) VALUES
(1,1,15),(1,2,5),(1,6,4),(2,1,12),(2,4,6),(3,3,10),(4,1,25),(5,5,7),(6,1,21);

INSERT INTO orders(user_id,total,status,delivery_address) VALUES
(2,59000,'Доставлен','Москва, ул. Цветочная, 15'),(2,128000,'В обработке','Москва, центр');
INSERT INTO order_items(order_id,bouquet_id,quantity,price) VALUES
(1,1,1,59000),(2,2,1,69000),(2,1,1,59000);
INSERT INTO reviews(user_id,bouquet_id,rating,comment) VALUES
(2,1,5,'Очень красивый букет и быстрая доставка.'),(2,2,5,'Элегантно и свежо.');
INSERT INTO favorites(user_id,bouquet_id) VALUES (2,1),(2,4);
INSERT INTO contacts(name,email,message) VALUES ('Мария','maria@mail.com','Свяжитесь со мной по поводу свадебных букетов.');

CREATE VIEW view_featured_bouquets AS SELECT b.id,b.name,c.name AS category,b.price,b.stock FROM bouquets b JOIN categories c ON b.category_id=c.id WHERE b.is_featured=1;
CREATE VIEW view_order_details AS SELECT o.id AS order_id,u.full_name,o.total,o.status,o.created_at FROM orders o JOIN users u ON o.user_id=u.id;
CREATE VIEW view_bouquet_composition AS SELECT b.name AS bouquet,f.name AS flower,bf.quantity FROM bouquet_flowers bf JOIN bouquets b ON bf.bouquet_id=b.id JOIN flowers f ON bf.flower_id=f.id;
CREATE VIEW view_reviews AS SELECT b.name AS bouquet,u.full_name,r.rating,r.comment FROM reviews r JOIN bouquets b ON r.bouquet_id=b.id JOIN users u ON r.user_id=u.id;
CREATE VIEW view_sales_by_category AS SELECT c.name AS category, SUM(oi.quantity*oi.price) AS sales_total FROM order_items oi JOIN bouquets b ON oi.bouquet_id=b.id JOIN categories c ON b.category_id=c.id GROUP BY c.id,c.name;
