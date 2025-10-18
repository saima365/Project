CREATE TABLE IF NOT EXISTS core_productions(
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    quantity INT,
    production_cost DECIMAL(10,2) ,
    overhead_cost DECIMAL(10,2) ,
    total_cost DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
