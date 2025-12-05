-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('student', 'admin', 'instructor') DEFAULT 'student',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Courses Table
CREATE TABLE IF NOT EXISTS `courses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT,
    `thumbnail_url` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Modules Table
CREATE TABLE IF NOT EXISTS `modules` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `order_index` INT DEFAULT 0,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- Add certificate_requests table
CREATE TABLE IF NOT EXISTS `certificate_requests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `request_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add unique_code to certificates if it doesn't exist
ALTER TABLE `certificates` ADD COLUMN `unique_code` VARCHAR(255) NOT NULL UNIQUE;

-- Add unique_code to certificates if it doesn't exist
ALTER TABLE `certificates` ADD COLUMN `unique_code` VARCHAR(255) NOT NULL UNIQUE;

-- Lessons Table
CREATE TABLE IF NOT EXISTS `lessons` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `module_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `type` ENUM('video', 'text', 'pdf', 'quiz') NOT NULL,
    `content_url` VARCHAR(255),
    `body_text` LONGTEXT,
    `order_index` INT DEFAULT 0,
    FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Enrollments/Progress Table
CREATE TABLE IF NOT EXISTS `enrollments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `completed_lessons` JSON, -- Store IDs of completed lessons
    `status` ENUM('active', 'completed') DEFAULT 'active',
    `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `completion_date` TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Quizzes Table (Simple Structure)
CREATE TABLE IF NOT EXISTS `quizzes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `lesson_id` INT NOT NULL,
    `question` TEXT NOT NULL,
    `options` JSON NOT NULL, -- {"a": "Option A", "b": "Option B", ...}
    `correct_answer` CHAR(1) NOT NULL, -- 'a', 'b', etc.
    FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('Student User', 'student@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'); -- password: password

INSERT INTO `courses` (`title`, `slug`, `description`, `thumbnail_url`) VALUES
('Intro to Python for AI', 'intro-python-ai', 'Learn the basics of Python specifically for AI applications.', 'https://via.placeholder.com/640x360.png?text=Python+AI');

INSERT INTO `modules` (`course_id`, `title`, `order_index`) VALUES
(1, 'Getting Started', 1),
(1, 'Data Structures', 2);

INSERT INTO `lessons` (`module_id`, `title`, `type`, `content_url`, `body_text`, `order_index`) VALUES
(1, 'Welcome to the Course', 'video', 'https://www.youtube.com/embed/dQw4w9WgXcQ', NULL, 1),
(1, 'Setup Environment', 'text', NULL, '<h2>Install Python</h2><p>Go to python.org...</p>', 2),
(2, 'Module 2 Quiz', 'quiz', NULL, NULL, 1);

-- Quiz Questions
INSERT INTO `quizzes` (`lesson_id`, `question`, `options`, `correct_answer`) VALUES
(3, 'What is Python?', '{"a": "A snake", "b": "A programming language", "c": "A game", "d": "A database"}', 'b'),
(3, 'Which company created Python?', '{"a": "Microsoft", "b": "Google", "c": "Guido van Rossum", "d": "Apple"}', 'c');

-- Certificates Table
CREATE TABLE IF NOT EXISTS `certificates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `unique_code` VARCHAR(255) NOT NULL UNIQUE,
    `issue_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE quiz_attempts ADD COLUMN user_answers TEXT;