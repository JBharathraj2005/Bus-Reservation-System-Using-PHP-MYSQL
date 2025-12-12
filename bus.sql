-- Create Database
CREATE DATABASE IF NOT EXISTS bus_reservation_db1234;
USE bus_reservation_db1234;

-- Create Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Updated Buses Table
CREATE TABLE IF NOT EXISTS buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_number VARCHAR(50) NOT NULL,
    route VARCHAR(255) NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    seats_available INT NOT NULL
);

-- Reservations Table
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    bus_id INT,
    reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (bus_id) REFERENCES buses(id)
);

-- Sample Users
INSERT INTO users (username, password) VALUES ('john_doe', 'password123');
INSERT INTO users (username, password) VALUES ('jane_smith', 'password456');

-- Sample Buses (10 Records)
INSERT INTO buses (bus_number, route, departure_time, arrival_time, seats_available) VALUES
('KA-01-1001', 'City A to City B', '08:00:00', '12:00:00', 40),
('KA-01-1002', 'City B to City C', '09:00:00', '13:30:00', 35),
('KA-01-1003', 'City A to City C', '10:00:00', '14:00:00', 45),
('KA-01-1004', 'City D to City E', '11:00:00', '15:00:00', 30),
('KA-01-1005', 'City F to City G', '12:00:00', '16:00:00', 50),
('KA-01-1006', 'City H to City I', '13:00:00', '17:00:00', 25),
('KA-01-1007', 'City J to City K', '14:00:00', '18:00:00', 20),
('KA-01-1008', 'City L to City M', '15:00:00', '19:00:00', 60),
('KA-01-1009', 'City N to City O', '16:00:00', '20:00:00', 55),
('KA-01-1010', 'City P to City Q', '17:00:00', '21:00:00', 32);
