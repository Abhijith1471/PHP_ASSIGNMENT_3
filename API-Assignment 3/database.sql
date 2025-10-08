CREATE DATABASE user_profiles_db;

USE user_profiles_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  bio TEXT,
  image VARCHAR(255)
);
