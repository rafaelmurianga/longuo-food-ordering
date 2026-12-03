<?php
// Set DB_HOST, DB_USER, DB_PASS and DB_NAME in the server environment.
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'longuo_food';
if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbname)) { http_response_code(500); exit('Invalid database name configuration.'); }
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) { http_response_code(500); exit('Database connection failed. Check DB_HOST, DB_USER and DB_PASS.'); }
$conn->set_charset('utf8mb4');
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) { http_response_code(500); exit('Could not access configured database.'); }
$conn->select_db($dbname);
$schema = [
"CREATE TABLE IF NOT EXISTS products (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,description VARCHAR(255) NOT NULL DEFAULT '',category VARCHAR(60) NOT NULL DEFAULT 'Main',price DECIMAL(10,2) NOT NULL,image_url VARCHAR(500) NOT NULL DEFAULT '',is_available TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB",
"CREATE TABLE IF NOT EXISTS orders (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,order_code VARCHAR(24) NOT NULL UNIQUE,customer_name VARCHAR(120) NOT NULL,phone VARCHAR(40) NOT NULL,delivery_address VARCHAR(500) NOT NULL,notes VARCHAR(500) NOT NULL DEFAULT '',total DECIMAL(10,2) NOT NULL,status ENUM('Received','Preparing','On the way','Ready for pickup','Completed','Cancelled') NOT NULL DEFAULT 'Received',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_orders_phone(phone),INDEX idx_orders_created(created_at)) ENGINE=InnoDB",
"CREATE TABLE IF NOT EXISTS order_items (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,order_id INT UNSIGNED NOT NULL,product_id INT UNSIGNED NULL,product_name VARCHAR(120) NOT NULL,unit_price DECIMAL(10,2) NOT NULL,quantity INT UNSIGNED NOT NULL,CONSTRAINT fk_order_items_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,CONSTRAINT fk_order_items_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL) ENGINE=InnoDB"
];
foreach ($schema as $sql) if (!$conn->query($sql)) { http_response_code(500); exit('Could not initialize ordering database.'); }
$count = $conn->query('SELECT COUNT(*) n FROM products');
if ($count && (int)$count->fetch_assoc()['n'] === 0) {
 $menu = [
 ['Longuo signature burger','Grilled beef, cheddar, crisp lettuce and house sauce.','Burgers',14500,'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=85'],
 ['Crispy chicken & chips','Golden chicken served with seasoned fries.','Mains',18000,'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=900&q=85'],
 ['Creamy chicken pasta','Tender chicken in silky garlic cream sauce.','Mains',22000,'https://images.unsplash.com/photo-1645112411341-6c4fd023714a?auto=format&fit=crop&w=900&q=85'],
 ['Garden harvest salad','Fresh greens, avocado, tomato and citrus dressing.','Fresh',12500,'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85'],
 ['Beef loaded fries','Crispy fries topped with slow-cooked beef and cheese.','Sides',16000,'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=85'],
 ['Margherita flatbread','Mozzarella, sweet tomato and fragrant basil.','Mains',17000,'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=900&q=85'],
 ['Mango sunshine smoothie','Mango, banana and yoghurt.','Drinks',8000,'https://images.unsplash.com/photo-1505252585461-04db1eb84625?auto=format&fit=crop&w=900&q=85'],
 ['Chocolate brownie','Warm, fudgy chocolate brownie baked in-house.','Desserts',7500,'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85']
 ];
 $stmt=$conn->prepare('INSERT INTO products(name,description,category,price,image_url) VALUES(?,?,?,?,?)');
 foreach($menu as $m){$stmt->bind_param('sssds',$m[0],$m[1],$m[2],$m[3],$m[4]);$stmt->execute();}$stmt->close();
}
?>