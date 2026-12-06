CREATE DATABASE IF NOT EXISTS online_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_booking;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  address TEXT NOT NULL,
  password VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE managers (
  manager_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE services (
  service_id INT AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(100) NOT NULL,
  description TEXT,
  price_per_kg DECIMAL(10,2) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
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
('Wash and Dry','Washing and drying the laundry.',45.00),
('Wash, Dry, and Fold','Complete laundry care, neatly folded.',60.00),
('Ironing','Ironing service for clean garments.',35.00),
('Dry Cleaning','Special care for delicate garments.',120.00);

-- Demo credentials (change these after first login):
-- Admin: admin / password
-- Manager: manager / password
-- Hashes below are generated using PHP password_hash("password", PASSWORD_DEFAULT).
INSERT INTO admins(
    full_name,
    username,
    password
) VALUES
('System Administrator','admin','$2y$12$6McPns.npOxlsIdB8pV3L.q.jjZzeq3/m4lcRyKr9nAP6163N8CIO');
INSERT INTO managers(
    full_name,
    username,
    password  
) VALUES
('Laundry Manager','manager','$2y$12$6McPns.npOxlsIdB8pV3L.q.jjZzeq3/m4lcRyKr9nAP6163N8CIO');
