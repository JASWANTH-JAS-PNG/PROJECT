-- Database: blog_db
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  short_description TEXT,
  content TEXT,
  image VARCHAR(255),
  category_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Seed admin (username: admin, password: password123)
-- Stored as plaintext intentionally so login.php can re-hash on first successful login
INSERT INTO admins (username, password_hash) VALUES ('admin', 'password123');

-- Seed categories
INSERT INTO categories (name) VALUES ('General'), ('Admit Card'), ('Result');

-- Sample posts
INSERT INTO posts (title, short_description, content, image, category_id, created_at) VALUES
('Welcome to the Blog', 'Short intro', 'Full content of welcome post', '', 1, '2026-01-01 10:00:00'),
('Admit Card Released', 'Download info', 'Details about admit card', '', 2, '2026-05-01 09:30:00'),
('Exam Result Published', 'Check result', 'Result details', '', 3, '2026-06-01 08:00:00');