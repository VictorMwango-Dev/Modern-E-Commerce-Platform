-- Set Root Password for MariaDB
-- Run with: sudo mysql < database/set_root_password.sql

ALTER USER 'root'@'localhost' IDENTIFIED BY '12747alumina';
FLUSH PRIVILEGES;

SELECT 'Root password set successfully!' AS status;
