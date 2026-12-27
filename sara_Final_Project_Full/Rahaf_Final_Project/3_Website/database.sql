-- Database for the Training Centre website
-- To run it: phpMyAdmin > Import > choose this file > Import

CREATE DATABASE IF NOT EXISTS training_form;
USE training_form;

-- Running this file again starts with the original data
DROP TABLE IF EXISTS trainees;
DROP TABLE IF EXISTS courses;

-- Courses table (from course.csv)
CREATE TABLE courses (
  course_code VARCHAR(10) PRIMARY KEY,
  course VARCHAR(50) NOT NULL,
  level VARCHAR(50) NOT NULL,
  tutor VARCHAR(50) NOT NULL,
  duration_months INT NOT NULL,
  start_date DATE NOT NULL
);

-- Trainees table: the same fields as the Trainee Form
CREATE TABLE trainees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  firstname VARCHAR(50) NOT NULL,
  surname VARCHAR(50) NOT NULL,
  date_of_birth DATE NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  course VARCHAR(100) NOT NULL,
  enroll_date DATE NOT NULL,
  course_code VARCHAR(10) NOT NULL,
  -- The course code must exist in the courses table
  FOREIGN KEY (course_code) REFERENCES courses(course_code)
);

INSERT INTO courses VALUES
('SD123', 'Software Development', 'Diploma', 'M. Baz', 24, '2015-09-01'),
('BUS123', 'Business', 'Associate Diploma', 'G. Abadi', 12, '2014-09-01'),
('ENG123', 'Engineering', 'Diploma', 'Y. Kalb', 24, '2015-09-01');

-- Trainee data (from trainee.csv, without the two repeated rows)
INSERT INTO trainees (firstname, surname, date_of_birth, telephone, email, course, enroll_date, course_code) VALUES
('Gafar', 'Shamoon', '1998-03-23', '0966 50 011 2345', 'gafar.shamoon@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Kamal', 'Totah', '1997-02-01', '0966 53 012 2539', 'kamal.totah@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Zahra', 'Fakhoury', '1997-06-03', '0966 11 011 7834', 'zahra.fakhoury@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Bayan', 'Maalouf', '1997-07-07', '0966 12 011 2345', 'bayn.maaloof@cmail.sa', 'Java programming', '2015-01-24', 'SD123'),
('Nadia', 'Nazari', '1998-05-03', '0966 16 011 2345', 'nadia.nazari@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Saad', 'Mifsud', '1997-11-30', '0966 58 013 2345', 'saad.mifsud@cmail.sa', 'Java programming', '2015-01-25', 'SD123'),
('Betul', 'Dagher', '1993-08-24', '0966 59 011 8133', 'betul.dagher@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Nura', 'Nassar', '1996-10-29', '0966 51 016 4289', 'nura.nassar@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Abdul', 'Haddad', '1996-07-15', '0966 52 018 5513', 'abdul.haddad@cmail.sa', 'Java programming', '2015-01-21', 'SD123'),
('Faizah', 'Basara', '1997-06-18', '0966 59 011 8253', 'faizah.basara@cmail.sa', 'Database Theory', '2015-07-25', 'SD123'),
('Kamal', 'Totah', '1997-02-01', '0966 53 012 2539', 'kamal.totah@cmail.sa', 'Database Theory', '2015-07-23', 'SD123'),
('Zahra', 'Fakhoury', '1997-06-03', '0966 11 011 7834', 'zahra.fakhoury@cmail.sa', 'Presentation Skills', '2015-08-24', 'BUS123'),
('Bayan', 'Maalouf', '1997-07-07', '0966 12 011 2345', 'bayn.maaloof@cmail.sa', 'Website design', '2015-04-22', 'SD123'),
('Nadia', 'Nazari', '1998-05-03', '0966 16 011 2345', 'nadia.nazari@cmail.sa', 'Database Theory', '2015-07-23', 'SD123'),
('Saad', 'Mifsud', '1997-11-30', '0966 58 013 2345', 'saad.mifsud@cmail.sa', 'Website design', '2015-04-25', 'SD123'),
('Betul', 'Dagher', '1993-08-24', '0966 59 011 8133', 'betul.dagher@cmail.sa', 'Website design', '2015-04-22', 'SD123'),
('Nura', 'Nassar', '1996-10-29', '0966 51 016 4289', 'nura.nassar@cmail.sa', 'Database Theory', '2015-07-23', 'SD123'),
('Abdul', 'Haddad', '1996-07-15', '0966 52 018 5513', 'abdul.haddad@cmail.sa', 'Presentation Skills', '2015-08-24', 'BUS123');
