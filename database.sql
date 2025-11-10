-- FreshFold Laundry Contact Form Database
-- Create the database
CREATE DATABASE IF NOT EXISTS freshfold_laundry;
USE freshfold_laundry;

-- Create the contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    service VARCHAR(50),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'read', 'replied') DEFAULT 'new'
);

-- Create an admin user for managing messages (optional)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user (password: admin123)
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@freshfoldlaundry.com');

-- Create indexes for better performance
CREATE INDEX idx_contacts_email ON contacts(email);
CREATE INDEX idx_contacts_status ON contacts(status);
CREATE INDEX idx_contacts_created_at ON contacts(created_at);

-- Sample data for testing
INSERT INTO contacts (name, email, phone, service, message) VALUES 
('John Doe', 'john@example.com', '+233201234567', 'wash-fold', 'I need laundry service for my family. Please contact me for pricing.'),
('Jane Smith', 'jane@example.com', '+233209876543', 'dry-cleaning', 'I have some delicate items that need dry cleaning. Do you handle silk and wool?'),
('Mike Johnson', 'mike@example.com', '+233205551234', 'pickup-delivery', 'I would like to schedule regular pickup and delivery service for my business.'); 