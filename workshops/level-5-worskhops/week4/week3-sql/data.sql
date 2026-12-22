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
