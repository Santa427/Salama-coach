CREATE DATABASE IF NOT EXISTS salama_coach;
USE salama_coach;

CREATE TABLE IF NOT EXISTS users(
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','agent','user') NOT NULL
);


CREATE TABLE IF NOT EXISTS buses(
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_name VARCHAR(50) NOT NULL,
    route VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    seat_no INT NOT NULL,
    phone VARCHAR (15),
    payment_status ENUM('booked','pending') DEFAULT 'booked',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    travel_date DATE,
    travel_time VARCHAR (20),
    travel_from VARCHAR (50),
    travel_to VARCHAR (50),
    FOREIGN KEY(username) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(bus_id) REFERENCES buses(id) ON DELETE CASCADE
);
