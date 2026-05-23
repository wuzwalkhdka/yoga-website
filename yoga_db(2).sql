CREATE DATABASE IF NOT EXISTS yoga_db;
USE yoga_db;

-- USERS
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  password VARCHAR(255),
  role ENUM('member','trainer','admin') DEFAULT 'member',
  plan VARCHAR(50),
  goals TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TRAINERS (INSTRUCTORS)
CREATE TABLE trainers (
  id INT PRIMARY KEY,
  specialty VARCHAR(100),
  experience VARCHAR(50),
  schedule VARCHAR(255)
);

-- YOGA CLASSES
CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(100),
  class_type VARCHAR(50),
  class_date DATE,
  class_time TIME,
  duration INT,
  trainer_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- BOOKINGS
CREATE TABLE class_bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  class_name VARCHAR(100),
  class_day VARCHAR(50),
  class_time VARCHAR(50),
  instructor VARCHAR(100),
  booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CONTACT
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  subject VARCHAR(100),
  message TEXT,
  status ENUM('pending','read') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- WELLNESS
CREATE TABLE food_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  food_name VARCHAR(100),
  calories INT,
  protein INT,
  carbs INT,
  fat INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);