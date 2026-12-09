CREATE TABLE user_sessions (

  session_id VARCHAR(128) PRIMARY KEY,
  user_id INT NOT NULL,
  session_start DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  session_end DATETIME NULL,
  session_duration INT NULL COMMENT 'Duration in seconds',

  CONSTRAINT fk_user_sessions_user 
  FOREIGN KEY (user_id) 
  REFERENCES users(user_id) 
  ON DELETE CASCADE
  
);