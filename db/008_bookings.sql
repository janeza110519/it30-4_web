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

  CONSTRAINT fk_booking_user 
  FOREIGN KEY (user_id) 
  REFERENCES users(user_id),

  CONSTRAINT fk_booking_service 
  FOREIGN KEY (service_id) 
  REFERENCES services(service_id)
  
);