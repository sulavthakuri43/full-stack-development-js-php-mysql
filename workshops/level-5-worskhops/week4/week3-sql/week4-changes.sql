-- Week 4: run this ONCE in phpMyAdmin, after schema.sql and data.sql.
-- Uploading an image is optional, so a course may have no image.
ALTER TABLE courses MODIFY image VARCHAR(255) NULL;
