-- Travel Management System Database Schema
-- Created for hotel booking, flight reservation, and contact management

CREATE DATABASE IF NOT EXISTS travel_management;
USE travel_management;

-- Users table for customer accounts
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    country VARCHAR(50),
    state VARCHAR(50),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Hotels table
CREATE TABLE hotels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(200) NOT NULL,
    country VARCHAR(50) NOT NULL,
    state VARCHAR(50),
    price_per_night DECIMAL(10,2) NOT NULL,
    rating DECIMAL(3,1) DEFAULT 0.0,
    amenities TEXT,
    image_url VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Hotel bookings table
CREATE TABLE hotel_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    hotel_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    guests INT DEFAULT 1,
    rooms INT DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    booking_status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
);

-- Flights table
CREATE TABLE flights (
    id INT PRIMARY KEY AUTO_INCREMENT,
    airline VARCHAR(100) NOT NULL,
    flight_number VARCHAR(20) NOT NULL,
    departure_airport VARCHAR(10) NOT NULL,
    arrival_airport VARCHAR(10) NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT DEFAULT 0,
    aircraft_type VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Flight bookings table
CREATE TABLE flight_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    flight_id INT NOT NULL,
    passengers INT DEFAULT 1,
    seat_class ENUM('economy', 'business', 'first') DEFAULT 'economy',
    total_amount DECIMAL(10,2) NOT NULL,
    booking_status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    country VARCHAR(50),
    state VARCHAR(50),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'closed') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Pricing plans table
CREATE TABLE pricing_plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    plan_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    features TEXT,
    is_popular BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Offers and vouchers table
CREATE TABLE offers_vouchers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    min_amount DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2),
    valid_from DATE NOT NULL,
    valid_until DATE NOT NULL,
    usage_limit INT,
    used_count INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO hotels (name, description, location, country, state, price_per_night, rating, amenities, image_url) VALUES
('Grand Hotel Plaza', 'Luxurious hotel in the heart of the city with stunning views', 'New York', 'USA', 'NY', 299.99, 4.5, 'WiFi,Pool,Gym,Spa,Restaurant', 'images/hotels/grand-plaza.jpg'),
('Beach Resort Paradise', 'Beautiful beachfront resort with private beach access', 'Miami', 'USA', 'FL', 199.99, 4.2, 'WiFi,Pool,Beach,Gym,Restaurant', 'images/hotels/beach-paradise.jpg'),
('Mountain Lodge Retreat', 'Cozy lodge nestled in the mountains with hiking trails', 'Denver', 'USA', 'CO', 149.99, 4.0, 'WiFi,Fireplace,Hiking,Restaurant', 'images/hotels/mountain-lodge.jpg');

INSERT INTO flights (airline, flight_number, departure_airport, arrival_airport, departure_time, arrival_time, price, available_seats, aircraft_type) VALUES
('American Airlines', 'AA123', 'JFK', 'LAX', '2024-12-15 08:00:00', '2024-12-15 11:30:00', 299.99, 150, 'Boeing 737'),
('Delta Airlines', 'DL456', 'LAX', 'JFK', '2024-12-16 14:00:00', '2024-12-16 22:30:00', 349.99, 200, 'Airbus A320'),
('United Airlines', 'UA789', 'ORD', 'MIA', '2024-12-17 10:30:00', '2024-12-17 14:45:00', 199.99, 180, 'Boeing 757');

INSERT INTO pricing_plans (plan_name, description, price, features, is_popular) VALUES
('Basic Plan', 'Perfect for small businesses', 29.99, 'Hotel Booking,Basic Support,Email Support', FALSE),
('Professional Plan', 'Most popular choice for growing businesses', 59.99, 'Hotel & Flight Booking,Priority Support,API Access,Multi-currency', TRUE),
('Enterprise Plan', 'Complete solution for large organizations', 99.99, 'All Features,24/7 Support,White Label,Custom Integration', FALSE);

INSERT INTO offers_vouchers (title, description, discount_type, discount_value, min_amount, valid_from, valid_until, usage_limit) VALUES
('New User Discount', 'Welcome discount for new customers', 'percentage', 10.00, 100.00, '2024-01-01', '2024-12-31', 1000),
('Summer Special', 'Summer vacation special offer', 'fixed', 50.00, 200.00, '2024-06-01', '2024-08-31', 500),
('Early Bird', 'Book early and save more', 'percentage', 15.00, 300.00, '2024-01-01', '2024-12-31', 200);

