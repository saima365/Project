CREATE TABLE IF NOT EXISTS core_purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT,
    subtotal DECIMAL(10,2),
    discount_amount DECIMAL(10,2),
    net_total DECIMAL(10,2),
    status_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
