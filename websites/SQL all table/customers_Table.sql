CREATE TABLE IF NOT EXISTS core_customers(
id INT PRIMARY KEY AUTO_INCREMENT,
name varchar(50),
email varchar (100),
phone varchar(20),
address varchar(100),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)

probot create-mvc -m Order -px core_ -t orders -d admin1