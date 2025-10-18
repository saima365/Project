CREATE TABLE IF NOT EXISTS core_production_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    production_id INT ,
    product_id INT ,
    quantity INT ,
    price DECIMAL(10,2) ,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    
)

