CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,


  user_username VARCHAR(60) NOT NULL UNIQUE,
  user_email VARCHAR(120) NULL UNIQUE,
  user_name VARCHAR(120) NOT NULL,
  user_password VARCHAR(255) NOT NULL,
  user_phone VARCHAR(30) NULL,
  user_address TEXT NULL,
  user_role ENUM('admin','manager','user') NOT NULL DEFAULT 'user',
  
  user_created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);