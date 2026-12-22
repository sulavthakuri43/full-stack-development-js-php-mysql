-- Kopila: everything in one file (schema + sample data + week 4 change).
-- Run in phpMyAdmin > your database > SQL tab. It deletes and recreates the six tables.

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

-- Kopila Learning Platform: sample data
-- Run AFTER schema.sql. Insert parent tables first, then child tables.

-- levels (Advanced has no courses on purpose: used to show LEFT JOIN)
INSERT INTO levels (level_id, level_name) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

-- subjects (Computer Science has no courses on purpose)
INSERT INTO subjects (subject_id, subject_name, description, image, alt_text) VALUES
(1, 'Science', 'Physics, chemistry and biology explained with diagrams.', 'images/science.svg', 'A glass flask filled with green liquid'),
(2, 'Mathematics', 'Algebra, geometry and worked examples.', 'images/math.svg', 'Maths symbols including plus, minus, a triangle and a circle'),
(3, 'English', 'Grammar, essay writing and reading practice.', 'images/language.svg', 'An open book with lines of text on both pages'),
(4, 'Social Studies', 'History, geography and civics summaries.', 'images/history.svg', 'A classical building with columns'),
(5, 'Study Skills', 'Habits that help students plan, practise and review.', 'images/hero.svg', 'A sprout with green leaves and a pink bud growing from a book'),
(6, 'Computer Science', 'Introduction to computers and programming.', NULL, NULL);

-- courses (course 6 has no materials or media on purpose)
INSERT INTO courses (course_id, title, description, image, alt_text, level_id, length_weeks, subject_id) VALUES
(1, 'Grade 8 Science Foundations', 'Physics, chemistry and biology explained with diagrams and simple experiments.', 'images/science.svg', 'A glass flask filled with green liquid', 1, 6, 1),
(2, 'Algebra Made Simple', 'Equations, expressions and worked examples, one small step at a time.', 'images/math.svg', 'Maths symbols including plus, minus, a triangle and a circle', 1, 4, 2),
(3, 'English Essay Writing', 'Plan, draft and polish clear essays with a reusable writing checklist.', 'images/language.svg', 'An open book with lines of text on both pages', 2, 5, 3),
(4, 'Nepal and the World: History', 'Timelines and summaries that connect national and world history.', 'images/history.svg', 'A classical building with columns', 2, 3, 4),
(5, 'Study Skills Essentials', 'Plan, practise and review: habits that help you remember more.', 'images/hero.svg', 'A sprout with green leaves and a pink bud growing from a book', 1, 1, 5),
(6, 'Civics and Citizenship', 'How government, rights and responsibilities work in everyday life.', 'images/history.svg', 'A classical building with columns', 2, 2, 4);

-- materials
INSERT INTO materials (material_id, title, file_type, file_path, course_id) VALUES
(1, 'Grade 8 science notes', 'PDF', 'materials/grade8-science-notes.pdf', 1),
(2, 'Science experiment guide', 'Guide', 'materials/science-experiment-guide.pdf', 1),
(3, 'Algebra practice sheets', 'PDF', 'materials/algebra-practice-sheets.pdf', 2),
(4, 'Past question papers', 'PDF', 'materials/past-question-papers.pdf', 2),
(5, 'Essay writing guide', 'Guide', 'materials/essay-writing-guide.pdf', 3),
(6, 'Geography map pack', 'Images', 'materials/geography-map-pack.zip', 4),
(7, 'Exam revision checklist', 'Print', 'materials/exam-revision-checklist.pdf', 5);

-- media
INSERT INTO media (media_id, title, media_type, file_path, poster_image, duration_seconds, course_id) VALUES
(1, 'Video lesson: smarter study habits', 'video', 'media/study-skills.mp4', 'images/video-poster.jpg', 6, 5),
(2, 'Audio tip: prepare the night before an exam', 'audio', 'media/study-tip.mp3', NULL, 6, 5),
(3, 'Photosynthesis explained', 'video', 'media/photosynthesis.mp4', NULL, 420, 1);

-- announcements
INSERT INTO announcements (announcement_id, title, description, event_date) VALUES
(1, 'Term exams begin', 'Check the revision checklist and past papers before the first paper.', '2026-12-10'),
(2, 'Scholarship applications open', 'Prepare your marksheet and a short personal statement.', '2026-12-20'),
(3, 'New syllabus notes added', 'Updated science and maths notes are now available to read.', '2027-01-05');

-- Week 4: run this ONCE in phpMyAdmin, after schema.sql and data.sql.
-- Uploading an image is optional, so a course may have no image.
ALTER TABLE courses MODIFY image VARCHAR(255) NULL;
