CREATE TABLE activity_logs (

  activity_log_id INT AUTO_INCREMENT PRIMARY KEY,

  user_id INT NULL,
  user_email VARCHAR(120) NOT NULL,
  activity_log_action VARCHAR(255) NOT NULL,
  activity_log_status ENUM('success','failed') NOT NULL DEFAULT 'success',
  activity_log_created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_activity_logs_user 
  FOREIGN KEY (user_id) 
  REFERENCES users(user_id) 
  ON DELETE SET NULL
  
);