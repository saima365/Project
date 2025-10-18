CREATE TABLE IF NOT EXISTS core_purchase_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT ,
    product_id INT ,
    quantity INT ,
    unit_price DECIMAL(10,2),
    discount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
