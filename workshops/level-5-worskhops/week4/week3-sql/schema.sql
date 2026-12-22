-- Kopila Learning Platform: database schema
-- Run this file in phpMyAdmin (SQL tab) inside your own project database.

-- Drop in reverse order so foreign keys do not block the drop.
DROP TABLE IF EXISTS media;
DROP TABLE IF EXISTS materials;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS levels;

-- 1. levels
CREATE TABLE levels (
    level_id    INT AUTO_INCREMENT PRIMARY KEY,
    level_name  VARCHAR(50) NOT NULL UNIQUE,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. subjects
CREATE TABLE subjects (
    subject_id    INT AUTO_INCREMENT PRIMARY KEY,
    subject_name  VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT NULL,
    image         VARCHAR(255) NULL,
    alt_text      VARCHAR(255) NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. courses
-- A level or subject cannot be deleted while courses still use it (RESTRICT).
CREATE TABLE courses (
    course_id     INT AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(150) NOT NULL,
    description   TEXT NOT NULL,
    image         VARCHAR(255) NOT NULL,
    alt_text      VARCHAR(255) NOT NULL,
    level_id      INT NOT NULL,
    length_weeks  INT NOT NULL CHECK (length_weeks > 0),
    subject_id    INT NOT NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (level_id)   REFERENCES levels (level_id)     ON DELETE RESTRICT,
    FOREIGN KEY (subject_id) REFERENCES subjects (subject_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. materials
-- Deleting a course also deletes its materials (CASCADE).
CREATE TABLE materials (
    material_id  INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(150) NOT NULL,
    file_type    VARCHAR(30) NOT NULL,
    file_path    VARCHAR(255) NOT NULL,
    course_id    INT NOT NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses (course_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. media
-- Deleting a course also deletes its videos and audio (CASCADE).
CREATE TABLE media (
    media_id          INT AUTO_INCREMENT PRIMARY KEY,
    title             VARCHAR(150) NOT NULL,
    media_type        ENUM('video', 'audio') NOT NULL,
    file_path         VARCHAR(255) NOT NULL,
    poster_image      VARCHAR(255) NULL,
    duration_seconds  INT NOT NULL CHECK (duration_seconds > 0),
    course_id         INT NOT NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses (course_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. announcements (stands alone, no relationships)
CREATE TABLE announcements (
    announcement_id  INT AUTO_INCREMENT PRIMARY KEY,
    title            VARCHAR(150) NOT NULL,
    description      TEXT NOT NULL,
    event_date       DATE NOT NULL,
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
