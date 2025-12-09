CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE about (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NULL,
    content TEXT NULL,
    image VARCHAR(255) NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category VARCHAR(100) NULL,
    skill_name VARCHAR(100) NULL,
    icon VARCHAR(50) NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type ENUM('academic', 'professional') NOT NULL DEFAULT 'academic',
    title VARCHAR(255) NULL,
    company VARCHAR(255) NULL,
    description TEXT NULL,
    technologies TEXT NULL,
    image VARCHAR(255) NULL,
    project_url VARCHAR(255) NULL,
    github_url VARCHAR(255) NULL,
    start_date DATE NULL,
    end_date DATE NULL,
    hours INT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE education (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type ENUM('education', 'certification', 'seminar') NOT NULL,
    institution VARCHAR(255) NULL,
    degree VARCHAR(255) NULL,
    field VARCHAR(255) NULL,
    start_year VARCHAR(10) NULL,
    end_year VARCHAR(10) NULL,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin
INSERT INTO admin (username, password) VALUES 
('admin', '$2a$12$DTcDiCrzwnWFW7Q6M9/wI.WaLFgBUxX6riEaLKlamw.5ZjXtc2hU6');
 