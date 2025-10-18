CREATE TABLE IF NOT EXISTS core_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    amount DECIMAL(10,2),
    payment_method ENUM('cash', 'card', 'paypal'),
    payment_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'failed')
)

