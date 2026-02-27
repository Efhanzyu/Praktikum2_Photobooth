-- ============================================
-- DATABASE: Photo Booth Web App (PHP Version)
-- Mata Kuliah: Server Side Scripting
-- Dosen: Ir. Alam Rahmatulloh, S.T., M.T., MCE., IPM.
-- ============================================

CREATE DATABASE IF NOT EXISTS photobooth_db;
USE photobooth_db;

CREATE TABLE IF NOT EXISTS photos (
  id INTEGER PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  caption TEXT,
  filename VARCHAR(255) NOT NULL,
  original_name VARCHAR(255),
  file_size INT,
  uploader_name VARCHAR(100),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
