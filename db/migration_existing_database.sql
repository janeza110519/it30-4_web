USE online_booking;

-- Back up the database before running this migration.
-- Existing customer user_id values remain unchanged, so their bookings remain linked.
ALTER TABLE users
  MODIFY email VARCHAR(120) NULL,
  MODIFY phone VARCHAR(30) NULL,
  MODIFY address TEXT NULL,
  ADD COLUMN role ENUM('user','manager','admin') NOT NULL DEFAULT 'user' AFTER password,
  ADD INDEX idx_users_role (role);

-- Move staff accounts into the unified users table, preserving their password hashes.
INSERT INTO users (full_name, username, email, phone, address, password, role, is_active)
SELECT full_name, username, NULL, NULL, NULL, password, 'admin', is_active
FROM admins;

INSERT INTO users (full_name, username, email, phone, address, password, role, is_active)
SELECT full_name, username, NULL, NULL, NULL, password, 'manager', is_active
FROM managers;

CREATE TABLE activity_logs (
  activity_log_id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  user_email VARCHAR(120) NULL,
  activity_log_action VARCHAR(255) NOT NULL,
  activity_log_status VARCHAR(30) NOT NULL DEFAULT 'success',
  activity_log_ip_address VARCHAR(45) NULL,
  activity_log_user_agent TEXT NULL,
  activity_log_created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_activity_user (user_id),
  INDEX idx_activity_created (activity_log_created_at),
  CONSTRAINT fk_activity_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE user_sessions (
  session_id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  session_start DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  session_end DATETIME NULL,
  session_duration INT NULL,
  INDEX idx_sessions_user (user_id),
  INDEX idx_sessions_start (session_start),
  CONSTRAINT fk_session_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Remove old staff tables only after confirming the copied accounts appear in users.
DROP TABLE admins;
DROP TABLE managers;
