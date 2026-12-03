-- Exécuter après les migrations et le seeder Laravel.
SELECT p.name,c.name FROM products p JOIN categories c ON c.id=p.category_id;
SELECT u.name,p.phone FROM users u LEFT JOIN profiles p ON p.user_id=u.id;
SELECT p.name,s.name,ps.purchase_price FROM products p JOIN product_supplier ps ON ps.product_id=p.id JOIN suppliers s ON s.id=ps.supplier_id;
SELECT p.name,SUM(s.quantity) FROM products p JOIN stocks s ON s.product_id=p.id GROUP BY p.id,p.name;
SELECT c.name,m.quantity FROM categories c JOIN products p ON p.category_id=c.id JOIN stock_movements m ON m.product_id=p.id;
SELECT c.name FROM categories c WHERE NOT EXISTS(SELECT 1 FROM products p WHERE p.category_id=c.id);
SELECT documentable_type,documentable_id,name FROM documents;

