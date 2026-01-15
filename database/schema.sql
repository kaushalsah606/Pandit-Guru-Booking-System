-- Create database
CREATE DATABASE IF NOT EXISTS pandit;
USE pandit;

-- Services table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    duration INT DEFAULT 60,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Pandits table
CREATE TABLE pandits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    email VARCHAR(255),
    address TEXT,
    specialization TEXT,
    experience INT DEFAULT 0,
    photo VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT,
    pandit_id INT,
    user_name VARCHAR(255) NOT NULL,
    user_phone VARCHAR(15) NOT NULL,
    user_address TEXT,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    FOREIGN KEY (pandit_id) REFERENCES pandits(id) ON DELETE SET NULL
);

-- Settings table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin users table
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$7rLSvRVyTQORapkDOqmkhetjF6H9lJHOHJqPF4Jd0oze0. jQgHSUi', 'admin@panditbooking.com');

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES 
('aakash_sms_token', ''),
('admin_mobile_number', '');

-- Insert sample services
INSERT INTO services (name, description, price, duration) VALUES 
('Satyanarayan Puja', 'Complete Satyanarayan Puja with all rituals', 2500.00, 120),
('Griha Pravesh', 'House warming ceremony with proper rituals', 3500.00, 180),
('Vivah Sanskar', 'Complete wedding ceremony rituals', 15000.00, 360),
('Janmashtami Puja', 'Krishna Janmashtami celebration puja', 1500.00, 90),
('Durga Puja', 'Navratri Durga Puja ceremony', 2000.00, 150);

-- Insert sample pandits
INSERT INTO pandits (name, phone, email, address, specialization, experience, status) VALUES 
('Pandit Rajesh Sharma', '9876543210', 'rajesh@example.com', 'Delhi', 'Vedic Rituals, Wedding Ceremonies', 15, 'active'),
('Pandit Suresh Kumar', '9876543211', 'suresh@example.com', 'Mumbai', 'Puja Ceremonies, Griha Pravesh', 12, 'active'),
('Pandit Mahesh Gupta', '9876543212', 'mahesh@example.com', 'Bangalore', 'Festival Pujas, Satyanarayan Puja', 8, 'active'),
('Pandit Ramesh Tiwari', '9876543213', 'ramesh@example.com', 'Pune', 'Wedding Rituals, Religious Ceremonies', 20, 'active');
