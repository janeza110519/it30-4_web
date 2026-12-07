CREATE DATABASE IF NOT EXISTS online_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE online_booking;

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

CREATE TABLE services (
  service_id INT AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(100) NOT NULL,
  description TEXT,
  price_per_kg DECIMAL(10,2) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE user_sessions (
  session_id VARCHAR(128) PRIMARY KEY,
  user_id INT NOT NULL,
  session_start DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  session_end DATETIME NULL,
  session_duration INT NULL COMMENT 'Duration in seconds',
  CONSTRAINT fk_user_sessions_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE activity_logs (
  activity_log_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  user_email VARCHAR(120) NOT NULL,
  activity_log_action VARCHAR(255) NOT NULL,
  activity_log_status ENUM('success','failed') NOT NULL DEFAULT 'success',
  activity_log_created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_logs_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  customer_address TEXT NOT NULL,
  weight_kg DECIMAL(7,2) NOT NULL,
  preferred_date DATE NOT NULL,
  fulfillment ENUM('Pickup','Drop-off') NOT NULL,
  special_instructions TEXT,
  status ENUM('Pending','Confirmed','Processing','Ready for Pickup','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(user_id),
  CONSTRAINT fk_booking_service FOREIGN KEY (service_id) REFERENCES services(service_id)
);

CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL UNIQUE,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  payment_status ENUM('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_payment_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
);


INSERT INTO services(service_name,description,price_per_kg) VALUES
('Wash and Dry','Washing and drying of everyday laundry.',45.00),
('Wash, Dry, and Fold','Complete laundry care, neatly folded.',60.00),
('Ironing','Ironing service for clean garments.',35.00),
('Dry Cleaning','Special care for delicate garments.',120.00);

-- Generate password hashes in PHP using password_hash('password', PASSWORD_DEFAULT).
-- Create the first admin account using the registration/admin setup instructions in README.txt.

-- Initial staff accounts. Change both passwords after signing in.
-- Both demo passwords are: password

INSERT INTO users (user_username,user_name,user_password,user_role) VALUES
('admin','System Administrator','$2y$12$6McPns.npOxlsIdB8pV3L.q.jjZzeq3/m4lcRyKr9nAP6163N8CIO','admin'),
('manager','Laundry Manager','$2y$12$6McPns.npOxlsIdB8pV3L.q.jjZzeq3/m4lcRyKr9nAP6163N8CIO','manager');