-- Member 1 (Team Leader): seed data for testing
-- Import in phpMyAdmin (http://localhost:8081) after database.sql,
-- or: docker exec -i mysql-db mysql -uroot -prootpassword < database/seed.sql
USE student_records;

INSERT INTO students (name, course, year_level) VALUES
('Ana Santos', 'BSIT', 2),
('Juan Dela Cruz', 'BSCS', 1),
('Maria Clara', 'BSIT', 3),
('Jose Rizal', 'BSIS', 4),
('Gabriela Silang', 'BSCS', 5);
