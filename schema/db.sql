USE tourism_db;

-- Users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('ranger', 'admin') DEFAULT 'ranger',
    park_location VARCHAR(100),
    avatar_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Wildlife sightings table
CREATE TABLE sightings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    location ENUM('Volcanoes National Park', 'Akagera National Park', 'Nyungwe National Park', 'Gishwati-Mukura National Park') NOT NULL,
    species VARCHAR(255) NOT NULL,
    animal_details TEXT NOT NULL,
    sighting_date DATE NOT NULL,
    sighting_time TIME NOT NULL,
    observer_name VARCHAR(255),
    observer_email VARCHAR(255),
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    images JSON,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Parks table
CREATE TABLE parks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    status ENUM('online', 'maintenance', 'offline') DEFAULT 'online',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Species table
CREATE TABLE species (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    scientific_name VARCHAR(255),
    conservation_status VARCHAR(100),
    description TEXT,
    image_url VARCHAR(500)
);

-- Insert initial data
INSERT INTO users (username, email, password_hash, full_name, role, park_location) VALUES 
('admin', 'admin@kigalwildlife.gov.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'Headquarters'),
('ranger.jean', 'jean.paul@kigalwildlife.gov.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jean Paul N.', 'ranger', 'Akagera National Park');

INSERT INTO parks (name, location, status, description) VALUES 
('Volcanoes National Park', 'Northern Province', 'online', 'Home to mountain gorillas and golden monkeys'),
('Akagera National Park', 'Eastern Province', 'online', 'Big Five safari destination'),
('Nyungwe National Park', 'Southern Province', 'online', 'Ancient rainforest with chimpanzees'),
('Gishwati-Mukura National Park', 'Western Province', 'maintenance', 'Newest national park');

INSERT INTO species (name, scientific_name, conservation_status) VALUES 
('Mountain Gorilla', 'Gorilla beringei beringei', 'Endangered'),
('Lion', 'Panthera leo', 'Vulnerable'),
('African Elephant', 'Loxodonta africana', 'Endangered'),
('Chimpanzee', 'Pan troglodytes', 'Endangered'),
('Leopard', 'Panthera pardus', 'Vulnerable');