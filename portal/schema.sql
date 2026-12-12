CREATE DATABASE IF NOT EXISTS mohaladitwe_school CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mohaladitwe_school;

CREATE TABLE IF NOT EXISTS portal_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  full_name VARCHAR(180) NOT NULL,
  role ENUM('teacher','learner','parent') NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  must_change_password TINYINT(1) NOT NULL DEFAULT 1,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS classes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(100) NOT NULL,
  grade TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS teacher_classes (
  teacher_id INT UNSIGNED NOT NULL,
  class_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (teacher_id,class_id),
  CONSTRAINT fk_teacher_class_user FOREIGN KEY (teacher_id) REFERENCES portal_users(id) ON DELETE CASCADE,
  CONSTRAINT fk_teacher_class_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS learners (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  admission_number VARCHAR(80) NOT NULL UNIQUE,
  grade TINYINT UNSIGNED NOT NULL,
  class_id INT UNSIGNED NULL,
  admitted TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_learner_user FOREIGN KEY (user_id) REFERENCES portal_users(id) ON DELETE CASCADE,
  CONSTRAINT fk_learner_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS parent_learners (
  parent_user_id INT UNSIGNED NOT NULL,
  learner_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (parent_user_id, learner_id),
  CONSTRAINT fk_parent_user FOREIGN KEY (parent_user_id) REFERENCES portal_users(id) ON DELETE CASCADE,
  CONSTRAINT fk_parent_learner FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS timetable_slots (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_id INT UNSIGNED NOT NULL,
  subject VARCHAR(120) NOT NULL,
  day_of_week TINYINT UNSIGNED NOT NULL,
  starts_at TIME NOT NULL,
  ends_at TIME NOT NULL,
  room VARCHAR(80) NOT NULL DEFAULT '',
  CONSTRAINT fk_slot_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS school_events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title_en VARCHAR(180) NOT NULL,
  title_st VARCHAR(180) NOT NULL,
  details_en TEXT NOT NULL,
  details_st TEXT NOT NULL,
  starts_at DATETIME NOT NULL,
  ends_at DATETIME NULL,
  audience ENUM('all','staff') NOT NULL DEFAULT 'all',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS portal_news (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title_en VARCHAR(180) NOT NULL,
  title_st VARCHAR(180) NOT NULL,
  message_en TEXT NOT NULL,
  message_st TEXT NOT NULL,
  audience ENUM('all','staff') NOT NULL DEFAULT 'all',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS support_classes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_id INT UNSIGNED NOT NULL,
  teacher_id INT UNSIGNED NOT NULL,
  subject VARCHAR(120) NOT NULL,
  title VARCHAR(160) NOT NULL,
  private_note TEXT NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_support_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  CONSTRAINT fk_support_teacher FOREIGN KEY (teacher_id) REFERENCES portal_users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS support_members (
  support_class_id INT UNSIGNED NOT NULL,
  learner_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (support_class_id, learner_id),
  CONSTRAINT fk_member_support FOREIGN KEY (support_class_id) REFERENCES support_classes(id) ON DELETE CASCADE,
  CONSTRAINT fk_member_learner FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS support_sessions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  support_class_id INT UNSIGNED NOT NULL,
  day_of_week TINYINT UNSIGNED NOT NULL,
  starts_at TIME NOT NULL,
  ends_at TIME NOT NULL,
  room VARCHAR(80) NOT NULL DEFAULT '',
  CONSTRAINT fk_session_support FOREIGN KEY (support_class_id) REFERENCES support_classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS support_progress (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  support_class_id INT UNSIGNED NOT NULL,
  teacher_id INT UNSIGNED NOT NULL,
  learner_id INT UNSIGNED NOT NULL,
  note TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_progress_support FOREIGN KEY (support_class_id) REFERENCES support_classes(id) ON DELETE CASCADE,
  CONSTRAINT fk_progress_teacher FOREIGN KEY (teacher_id) REFERENCES portal_users(id) ON DELETE CASCADE,
  CONSTRAINT fk_progress_learner FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE
) ENGINE=InnoDB;
