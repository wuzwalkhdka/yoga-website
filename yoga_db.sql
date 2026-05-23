-- ============================================================
-- Yoga Studio Database
-- Import this file in phpMyAdmin under your yoga_db database
-- ============================================================

CREATE DATABASE IF NOT EXISTS yoga_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yoga_db;

-- ===================== USERS (Members + Admins) =====================
DROP TABLE IF EXISTS class_bookings;
DROP TABLE IF EXISTS food_logs;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS trainers;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  fullname    VARCHAR(100) NOT NULL,
  email       VARCHAR(100) UNIQUE NOT NULL,
  phone       VARCHAR(20),
  plan        VARCHAR(50),
  goals       TEXT,
  password    VARCHAR(255) NOT NULL,
  role        ENUM('member','admin') DEFAULT 'member',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================== TRAINERS (Instructors — standalone) =====================
CREATE TABLE trainers (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  fullname    VARCHAR(100) NOT NULL,
  email       VARCHAR(100) UNIQUE NOT NULL,
  phone       VARCHAR(20),
  specialty   VARCHAR(100),
  experience  INT DEFAULT 0,
  schedule    VARCHAR(255),
  password    VARCHAR(255) NOT NULL,
  role        VARCHAR(20) DEFAULT 'trainer',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================== YOGA CLASSES =====================
CREATE TABLE classes (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  trainer_id   INT,
  class_name   VARCHAR(100),
  class_type   VARCHAR(50),
  class_date   DATE,
  class_time   TIME,
  duration     INT,
  max_capacity INT DEFAULT 20,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE SET NULL
);

-- ===================== BOOKINGS =====================
CREATE TABLE class_bookings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT,
  class_name  VARCHAR(100),
  class_day   VARCHAR(50),
  class_time  VARCHAR(50),
  instructor  VARCHAR(100),
  booked_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===================== CONTACT MESSAGES =====================
CREATE TABLE contact_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100),
  email      VARCHAR(100),
  subject    VARCHAR(100),
  message    TEXT,
  status     ENUM('pending','read') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================== WELLNESS / FOOD LOGS =====================
CREATE TABLE food_logs (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT,
  food_name  VARCHAR(100),
  calories   INT,
  protein    INT,
  carbs      INT,
  fat        INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===================== ADMIN SEED ACCOUNT =====================
-- Run setup_admin.php in your browser after importing to create the admin account
-- OR manually insert with a pre-hashed password.
-- Default: admin@yogastudio.com / admin123
-- Hash below is bcrypt of "admin123"
INSERT IGNORE INTO users (fullname, email, phone, password, role) VALUES
('Studio Admin', 'admin@yogastudio.com', '0400000000',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
