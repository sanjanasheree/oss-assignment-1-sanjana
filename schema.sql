CREATE DATABASE IF NOT EXISTS disaster_relief_db;
USE disaster_relief_db;

CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    requester_name VARCHAR(100) NOT NULL,
    location VARCHAR(150) NOT NULL,
    urgency_level ENUM('Low', 'Medium', 'High', 'Critical') NOT NULL,
    needs TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserting a sample record to test the connection immediately
INSERT INTO requests (requester_name, location, urgency_level, needs) 
VALUES ('Community Center Admin', 'Thudiyalur, Coimbatore', 'Medium', 'Drinking water and non-perishable food items.');
