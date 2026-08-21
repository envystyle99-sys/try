
-- Open Dreams database schema
CREATE DATABASE IF NOT EXISTS opendreams CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE opendreams;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(120),
  last_name VARCHAR(120),
  email VARCHAR(255) UNIQUE,
  phone VARCHAR(50),
  region VARCHAR(120),
  school VARCHAR(255),
  graduation_year SMALLINT,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  doctype VARCHAR(80),
  filename VARCHAR(255),
  status ENUM('submitted','approved','rejected') DEFAULT 'submitted',
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  description TEXT,
  event_date DATETIME,
  location VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(255) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE INDEX idx_user_created ON users(created_at);
CREATE INDEX idx_documents_user ON documents(user_id);
