CREATE DATABASE IF NOT EXISTS digital_audio CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE digital_audio;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('client','admin') NOT NULL DEFAULT 'client',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  market_price DECIMAL(10,2) DEFAULT NULL,
  category VARCHAR(100) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  img TEXT,
  img_1 TEXT,
  img_2 TEXT,
  img_3 TEXT,
  img_4 TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT
);

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('qr_code', 'https://wa.me/59169604435?text=Quiero%20pagar%20con%20código%20QR%20en%20Digital%20Audio'),
('exchange_rate', '9.60');

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(255) NOT NULL,
  payment_method VARCHAR(100) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status VARCHAR(100) NOT NULL DEFAULT 'Pendiente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

INSERT IGNORE INTO users (username, password, role) VALUES ('admin', '$2y$10$MNfwXuMUC8QwtHGYilV6cesAaKkK2FcvRsSfNG4Zxjog/KjSCo3ay', 'admin');

INSERT IGNORE INTO products (name, description, price, market_price, category, stock, img, img_1, img_2, img_3, img_4) VALUES
('Consola Digital CQ-20B', 'Mezcladora digital inteligente compacta con interfaz multicanal integrada.', 950.00, 1040.00, 'Consolas', 5, 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600'),
('Micrófono de Estudio Profesional', 'Micrófono de condensador ideal para capturas vocales limpias de alta resolución.', 250.00, 290.00, 'Micrófonos', 1, 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600', 'https://images.unsplash.com/photo-1589903308904-1010c2294adc?q=80&w=600', 'https://images.unsplash.com/photo-1518444028785-bf2e8f0d0c5b?q=80&w=600', 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=600', 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=600'),
('Audífonos de Monitoreo', 'Auriculares profesionales de respuesta plana para mezcla en estudio.', 150.00, 175.00, 'Audífonos', 12, 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?q=80&w=600', 'https://images.unsplash.com/photo-1518444028785-bf2e8f0d0c5b?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600', 'https://images.unsplash.com/photo-1519892300165-cb5f5a2f7c1b?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600'),
('Parlante Monitor Activo', 'Monitores activos biamplificados de alta fidelidad acústica.', 400.00, 460.00, 'Parlantes', 6, 'https://images.unsplash.com/photo-1616763355548-1b606f439f86?q=80&w=600', 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=600', 'https://images.unsplash.com/photo-1519892300165-cb5f5a2f7c1b?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600', 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600'),
('Parlante JBL Profesional', 'Parlante activo JBL para eventos, refuerzo de sonido y reproducción de alta potencia.', 780.00, 860.00, 'Parlantes', 4, 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=600', 'https://images.unsplash.com/photo-1616763355548-1b606f439f86?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600'),
('Parlante FBT Activo', 'Sistema activo FBT con buena presión sonora y respuesta clara para eventos y escenarios.', 840.00, 920.00, 'Parlantes', 3, 'https://images.unsplash.com/photo-1519892300165-cb5f5a2f7c1b?q=80&w=600', 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600'),
('In Ear KZ', 'Monitores in ear marca KZ para monitoreo personal en vivo y ensayo.', 120.00, 145.00, 'In Ears', 10, 'https://images.unsplash.com/photo-1518444028785-bf2e8f0d0c5b?q=80&w=600', 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?q=80&w=600', 'https://images.unsplash.com/photo-1519892300165-cb5f5a2f7c1b?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600'),
('Micrófono Behringer', 'Micrófono versátil Behringer para voz, ensayo y uso general en escenario.', 180.00, 210.00, 'Micrófonos', 8, 'https://images.unsplash.com/photo-1589903308904-1010c2294adc?q=80&w=600', 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600', 'https://images.unsplash.com/photo-1518444028785-bf2e8f0d0c5b?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600'),
('Micrófono de Estudio', 'Micrófono de estudio para grabación de voz e instrumentos con detalle y claridad.', 320.00, 360.00, 'Micrófonos', 5, 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600', 'https://images.unsplash.com/photo-1589903308904-1010c2294adc?q=80&w=600', 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=600', 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600'),
('Interfaz de Audio USB', 'Interfaz de audio para grabación y producción musical con entrada y salida de baja latencia.', 290.00, 335.00, 'Interfaces de Audio', 6, 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=600', 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600'),
('Consola Digital XR18', 'Consola digital XR18 con control remoto para mezcla y eventos en vivo.', 1250.00, 1390.00, 'Consolas', 2, 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600', 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=600'),
('Consola Digital MR18', 'Consola digital MR18 compacta para control digital y trabajo en escenario.', 1180.00, 1320.00, 'Consolas', 2, 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600'),
('Consola Digital X32', 'Consola digital X32 profesional para escenarios, iglesias y producción en vivo.', 1850.00, 2050.00, 'Consolas', 2, 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600'),
('Consola Digital M32', 'Consola digital M32 con control avanzado y flujo de trabajo profesional.', 1980.00, 2190.00, 'Consolas', 2, 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600', 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600'),
('Consola Soundcraft', 'Consola Soundcraft para mezcla en vivo con sonido limpio y operación confiable.', 980.00, 1090.00, 'Consolas', 3, 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?q=80&w=600', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=600', 'https://images.unsplash.com/photo-1558449033-d02aefc7ed0d?q=80&w=600', 'https://images.unsplash.com/photo-1516728778615-2d590ea1856f?q=80&w=600', 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?q=80&w=600');
