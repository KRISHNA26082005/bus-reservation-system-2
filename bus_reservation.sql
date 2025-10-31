-- Database: bus_reservation
CREATE DATABASE IF NOT EXISTS bus_reservation;
USE bus_reservation;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  email VARCHAR(120) UNIQUE,
  password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS buses (
  bus_id INT AUTO_INCREMENT PRIMARY KEY,
  bus_name VARCHAR(120),
  source VARCHAR(100),
  destination VARCHAR(100),
  departure_time TIME,
  travel_date DATE,
  total_seats INT,
  available_seats INT,
  fare DECIMAL(10,2)
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bus_id INT,
  seats_booked INT,
  user_email VARCHAR(120),
  total_fare DECIMAL(10,2),
  booking_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (bus_id) REFERENCES buses(bus_id) ON DELETE CASCADE
);

-- sample data
INSERT INTO buses (bus_name,source,destination,departure_time,travel_date,total_seats,available_seats,fare) VALUES
('ExpressLine','Delhi','Jaipur','10:00:00',DATE_ADD(CURDATE(), INTERVAL 7 DAY),40,40,500.00),
('CityConnect','Mumbai','Pune','09:00:00',DATE_ADD(CURDATE(), INTERVAL 2 DAY),30,30,300.00),
('GreenBus','Bangalore','Chennai','23:00:00',DATE_ADD(CURDATE(), INTERVAL 3 DAY),50,50,600.00);
