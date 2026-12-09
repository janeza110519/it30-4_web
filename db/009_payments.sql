CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,

  booking_id INT NOT NULL UNIQUE,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  payment_status ENUM('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  CONSTRAINT fk_payment_booking 
  FOREIGN KEY (booking_id) 
  REFERENCES bookings(booking_id) 
  ON DELETE CASCADE
  
);