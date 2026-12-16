CREATE DATABASE IF NOT EXISTS campushire_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campushire_db;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  company VARCHAR(120) NOT NULL,
  location VARCHAR(120) NOT NULL,
  salary VARCHAR(80) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS applications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  status ENUM('Pending','Selected','Rejected') NOT NULL DEFAULT 'Pending',
  applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_student_job UNIQUE (student_id, job_id),
  CONSTRAINT fk_app_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_app_job FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo administrator: admin@campushire.test / admin123
INSERT INTO users (name,email,password,role) VALUES
('CampusHire Admin','admin@campushire.test','$2b$12$VyxV6eqXcJzcTWoKBMexPeYxnWDcFDahwC.nv97boeActsUhzkgj6','admin')
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO jobs (title,company,location,salary,description) VALUES
('Junior Web Developer','BrightStack Technologies','Bengaluru, India','₹5–7 LPA','Build accessible, responsive web experiences with our product engineering team. Ideal for a curious graduate comfortable with HTML, CSS, JavaScript and PHP.'),
('Data Analyst Intern','Northstar Analytics','Hybrid · Pune, India','₹25,000 / month','Help turn business data into clear insights. Work with spreadsheets, SQL and dashboards while learning from experienced analysts.'),
('Graduate Software Engineer','Orbit Systems','Hyderabad, India','₹7–10 LPA','Join a supportive engineering team shipping reliable software. Strong fundamentals, a learning mindset and a portfolio project are welcome.'),
('UI/UX Design Associate','Paperplane Studio','Remote · India','₹4–6 LPA','Support the design team with research, wireframes and polished interfaces. Share your portfolio and a thoughtful eye for detail.');
