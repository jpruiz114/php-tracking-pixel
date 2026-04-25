-- Runs on first MySQL container startup (docker-compose). Database name matches MYSQL_DATABASE.

USE iplogs;

CREATE TABLE IF NOT EXISTS IpLogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  Ip VARCHAR(45) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
