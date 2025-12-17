
CREATE DATABASE my_institute;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('allowed', 'blocked') NOT NULL
);

CREATE TABLE institute_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institute_name VARCHAR(255) NOT NULL,
    location_country VARCHAR(100) NOT NULL,
    location_city VARCHAR(100) NOT NULL,
    location_tole VARCHAR(100) NOT NULL,
    logo_path VARCHAR(255) NOT NULL,
    institute_type VARCHAR(100) NOT NULL,
    established_date DATE NOT NULL,
    join_date DATE NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    contact_email VARCHAR(100) NOT NULL,
    official_website VARCHAR(255),
    pan_no VARCHAR(50),
    founder_name VARCHAR(255) NOT NULL,
    founder_address VARCHAR(255) NOT NULL,
    founder_phone VARCHAR(20) NOT NULL,
    founder_email VARCHAR(100),
    founder_photo VARCHAR(255) NOT NULL,
    accountant_name VARCHAR(255) NOT NULL,
    accountant_address VARCHAR(255) NOT NULL,
    accountant_phone VARCHAR(20) NOT NULL,
    accountant_email VARCHAR(100),
    about_institute TEXT,
    password VARCHAR(255) NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY (pan_no),
    INDEX (institute_name),
    INDEX (location_city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE addcourses (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Unique ID for each course (auto-incremented)
    course_id VARCHAR(50) NOT NULL UNIQUE, -- Unique course ID (e.g., "C101")
    course_name VARCHAR(100) NOT NULL, -- Name of the course
    duration VARCHAR(50) NOT NULL, -- Duration of the course (e.g., "6 months")
    course_fees DECIMAL(10, 2) NOT NULL, -- Course fees (e.g., 5000.00)
    assigned_staff VARCHAR(100) NOT NULL, -- Name of the assigned staff member
    description TEXT, -- Description of the course
    institute_id INT NOT NULL, -- Foreign key referencing the institute
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Timestamp for when the course was added
    FOREIGN KEY (institute_id) REFERENCES institute_details(id) -- Optional: If you have an institutes table
);




CREATE TABLE students (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    temporary_address VARCHAR(255),
    permanent_address VARCHAR(255),
    gender ENUM('Male', 'Female', 'Other'),
    qualification VARCHAR(255),
    previous_education VARCHAR(255),
    dob DATE,
    contact_phone VARCHAR(15),
    contact_email VARCHAR(255),
    guardian_name VARCHAR(255),
    guardian_contact VARCHAR(15),
    guardian_email VARCHAR(255),
    courses_enrolled VARCHAR(255),
    class_year DATE,
    course_fee DECIMAL(10,2),
    duration VARCHAR(50),
    time VARCHAR(50),
    complaints_feedback TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    institute_id INT NOT NULL,
    FOREIGN KEY (institute_id) REFERENCES institute_details(id) 
) ;



CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    photo VARCHAR(255),
    position VARCHAR(255) NOT NULL,
    qualification VARCHAR(255),
    dob DATE,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT,
    salary DECIMAL(10, 2) NOT NULL,
    institute_id INT NOT NULL,
    FOREIGN KEY (institute_id) REFERENCES institute_details(id)
);



CREATE TABLE Books (
    id INT PRIMARY KEY, -- Auto-incrementing primary key
    name VARCHAR(255) NOT NULL,     -- Name of the book
    auther VARCHAR(255),            -- Author of the book
    publisher VARCHAR(255),         -- Publisher of the book
   edition VARCHAR(50),                -- Edition of the book
    ISB  VARCHAR(20),                   -- ISBN number of the book
    type VARCHAR(100),              -- Category of the book
    available INT,                 -- Number of copies available
    price DECIMAL(10, 2),                 -- Price of the book
    institute_id INT NOT NULL,
    FOREIGN KEY (institute_id) REFERENCES institute_details(id)
);

CREATE TABLE library_member (
    member_id      INT PRIMARY KEY AUTO_INCREMENT,  -- Unique ID for each member
    name          VARCHAR(255) NOT NULL,            -- Full name of the member
    email         VARCHAR(255) UNIQUE NOT NULL,     -- Email (must be unique)
    phone         VARCHAR(15) UNIQUE NOT NULL,      -- Contact number (must be unique)
    address       TEXT,                             -- Member's address
    membership_type VARCHAR(50) NOT NULL,          -- Type of membership (Student, Staff, etc.)
    join_date     DATE DEFAULT CURRENT_DATE,       -- Registration date
    status        ENUM('Active', 'Inactive') DEFAULT 'Active', -- Membership status
     institute_id INT NOT NULL,
    FOREIGN KEY (institute_id) REFERENCES institute_details(id)
);

CREATE TABLE IssuedBooks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE,
    institute_id INT NOT NULL,
    FOREIGN KEY (member_id) REFERENCES library_member(member_id),
    FOREIGN KEY (id) REFERENCES books(id),
    FOREIGN KEY (institute_id) REFERENCES institute_details(id)
);

CREATE TABLE fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    fee_type VARCHAR(50) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    due_date DATE NOT NULL,
    institute_id INT NOT NULL,
    FOREIGN KEY (institute_id) REFERENCES institute_details(id)
);

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    date DATE NOT NULL,
    department VARCHAR(100),
    institute_id INT NOT NULL,
    FOREIGN KEY (institute_id) REFERENCES institute_details(id)
);

