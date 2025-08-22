/* ****************************************

#1 td845 : students.sql
Author: Tyler Dougherty
Drexel ID: td845
Purpose: INFO152-HW2, 
         Create DB, Students table, insert records,
         Create user account and assign privileges

**************************************** */


-- #1.1 td845 : Drop the database in case if the name you choose for the database already exists
 DROP DATABASE IF EXISTS students_db;


-- #1.2 td845 : Create the database
CREATE DATABASE students_db;


-- #1.3 td845 : Select the database
USE students_db;


-- #1.4 td845 : Create Students table
CREATE TABLE Students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20),
    major VARCHAR(100),
    gpa DECIMAL(3,2)
);


-- #1.5 td845 : Insert 5 artificial student records
INSERT INTO Students (full_name, academic_year, major, gpa) VALUES
('Alice Johnson', 'Freshman', 'Information Systems', 3.50),
('Brian Smith', 'Sophomore', 'Computer Science', 3.80),
('Cathy Lee', 'Junior', 'Data Science', 3.20),
('David Brown', 'Senior', 'Computing & Security Tech', 3.95),
('Ella Martinez', 'Sophomore', 'Computer Science', 2.90);


-- #1.6 td845 : Create a user account and grant privileges
CREATE USER IF NOT EXISTS 'student_user'@'localhost' IDENTIFIED BY 'password123';
GRANT SELECT, INSERT ON students_db.Students TO 'student_user'@'localhost';
