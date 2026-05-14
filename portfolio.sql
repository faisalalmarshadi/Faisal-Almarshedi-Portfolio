

-- Table for Page Information (Home and About)
DROP TABLE IF EXISTS page_info;
CREATE TABLE page_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_name VARCHAR(50) NOT NULL,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL
);

-- Table for Skills
DROP TABLE IF EXISTS skills;
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL
);

-- Table for Projects
DROP TABLE IF EXISTS projects;
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_title VARCHAR(100) NOT NULL,
    project_desc TEXT NOT NULL
);

-- Table for Contact Messages
DROP TABLE IF EXISTS messages;
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(100) NOT NULL,
    message_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Data for Page Info
INSERT INTO page_info (section_name, title, content) VALUES ('home', 'Welcome to My Portfolio', 'Hi, I am Faisal Almarshedi, a Senior Software Engineering student.');
INSERT INTO page_info (section_name, title, content) VALUES ('about', 'About Me', 'Senior Software Engineering student at the University of Hail with strong foundations in software systems, programming, and information security. Experienced with Java, Python, and database systems, with certifications from Oracle and SDAIA. Seeking a cooperative training opportunity to apply software engineering and cybersecurity practices in real-world systems.');

-- Insert Data for Skills
INSERT INTO skills (skill_name) VALUES ('Java & Python');
INSERT INTO skills (skill_name) VALUES ('Web Development (HTML, CSS, PHP)');
INSERT INTO skills (skill_name) VALUES ('MySQL Databases');
INSERT INTO skills (skill_name) VALUES ('Git & GitHub');

-- Insert Data for Projects
INSERT INTO projects (project_title, project_desc) VALUES ('Educational Resource Sharing Platform', 'Designed the system architecture and database schema for an academic resource-sharing platform. Created UML diagrams to model system functionality.');
INSERT INTO projects (project_title, project_desc) VALUES ('Personal Achievement Tracking System', 'Designed a conceptual system for tracking personal performance and achievements. Modeled system components to support performance tracking.');
INSERT INTO projects (project_title, project_desc) VALUES ('Student Marks Management System', 'Developed a CRUD web application using PHP and MySQL to manage student records. Features include user authentication, adding, editing, and searching student marks.');
