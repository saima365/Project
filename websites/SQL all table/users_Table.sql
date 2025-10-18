CREATE TABLE IF NOT EXISTS core_users(
id INT PRIMARY KEY AUTO_INCREMENT,
name varchar(50),
email varchar (100),
phone varchar(20),
role_id INT,
username varchar(50),
password_hash varchar(255),
status text,
image varchar (255),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)