-- Run this ONCE in phpMyAdmin SQL tab for an existing booking_db database.
USE online_booking;

ALTER TABLE users
  ADD COLUMN user_username VARCHAR(60) NULL AFTER user_id,
  ADD COLUMN user_phone VARCHAR(30) NULL,
  ADD COLUMN user_address TEXT NULL;

-- Create a unique starting username for every existing account.
UPDATE users
SET user_username = CONCAT(LEFT(SUBSTRING_INDEX(COALESCE(user_email, 'account'), '@', 1), 45), user_id)
WHERE user_username IS NULL OR user_username = '';

ALTER TABLE users
  MODIFY user_username VARCHAR(60) NOT NULL,
  ADD UNIQUE KEY uq_users_username (user_username),
  MODIFY user_email VARCHAR(120) NULL;

-- Existing accounts can now sign in using their generated username.
-- Example: an account with email admin@laundry.local and user_id 1 becomes admin1.
-- You may change usernames directly in the users table after migration.
